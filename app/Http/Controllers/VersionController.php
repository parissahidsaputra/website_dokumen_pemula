<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Document;
use App\Models\DocumentVersion;
use App\Services\ActivityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VersionController extends Controller
{
    public function __construct(
        private readonly ActivityService $activityService
    ) {}

    /**
     * GET /documents/{document}/versions
     * List all version checkpoints for this document.
     */
    public function index(Request $request, Document $document): JsonResponse
    {
        $this->authorize('view', $document);

        $versions = $document->versions()
            ->with('creator:id,name')
            ->get()
            ->map(fn(DocumentVersion $v) => [
                'id'          => $v->id,
                'name'        => $v->name,
                'description' => $v->description,
                'created_by'  => $v->creator->name,
                'created_at'  => $v->created_at->format('d M Y, H:i'),
                'time_ago'    => $v->created_at->diffForHumans(),
            ]);

        return response()->json(['versions' => $versions]);
    }

    /**
     * POST /documents/{document}/versions
     * Create a new version checkpoint (snapshot current content).
     */
    public function store(Request $request, Document $document): JsonResponse
    {
        $this->authorize('createCheckpoint', $document);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $version = DocumentVersion::create([
            'document_id' => $document->id,
            'created_by'  => $request->user()->id,
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'content'     => $document->content ?? '',
        ]);

        $this->activityService->log(
            type: Activity::TYPE_CHECKPOINT,
            description: "{$request->user()->name} menyimpan versi \"{$data['name']}\"",
            user: $request->user(),
            document: $document,
        );

        return response()->json([
            'success' => true,
            'message' => "Versi \"{$data['name']}\" berhasil disimpan.",
            'version' => [
                'id'          => $version->id,
                'name'        => $version->name,
                'description' => $version->description,
                'created_by'  => $request->user()->name,
                'created_at'  => $version->created_at->format('d M Y, H:i'),
                'time_ago'    => $version->created_at->diffForHumans(),
            ],
        ], 201);
    }

    /**
     * POST /documents/{document}/versions/{version}/restore
     * Restore document content from a specific version.
     */
    public function restore(Request $request, Document $document, DocumentVersion $version): JsonResponse
    {
        $this->authorize('edit', $document);

        if ($version->document_id !== $document->id) {
            return response()->json(['success' => false, 'message' => 'Versi tidak ditemukan.'], 404);
        }

        $document->update([
            'content'          => $version->content,
            'last_activity_at' => now(),
        ]);

        $this->activityService->log(
            type: Activity::TYPE_RESTORE,
            description: "{$request->user()->name} memulihkan ke versi \"{$version->name}\"",
            user: $request->user(),
            document: $document,
        );

        return response()->json([
            'success' => true,
            'message' => "Dokumen berhasil dipulihkan ke versi \"{$version->name}\".",
            'content' => $version->content,
        ]);
    }

    /**
     * DELETE /documents/{document}/versions/{version}
     * Delete a version checkpoint.
     */
    public function destroy(Request $request, Document $document, DocumentVersion $version): JsonResponse
    {
        $this->authorize('deleteCheckpoint', $document);

        if ($version->document_id !== $document->id) {
            return response()->json(['success' => false, 'message' => 'Versi tidak ditemukan.'], 404);
        }

        $version->delete();

        return response()->json([
            'success' => true,
            'message' => 'Versi berhasil dihapus.',
        ]);
    }
}
