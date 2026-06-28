<?php

namespace App\Http\Controllers;

use App\Http\Requests\Document\StoreDocumentRequest;
use App\Http\Requests\Document\UpdateDocumentRequest;
use App\Models\Document;
use App\Services\DocumentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentService $documentService
    ) {}

    /**
     * Create a new document and redirect to editor.
     */
    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $document = $this->documentService->create($request->user(), $request->validated());

        return redirect()
            ->route('documents.show', $document)
            ->with('success', 'Document created successfully.');
    }

    /**
     * Display the document editor page.
     */
    public function show(Request $request, Document $document): View
    {
        $this->authorize('view', $document);

        $userRole = $document->getRoleFor($request->user());

        $document->load([
            'owner',
            'members.user',
            'versions' => fn($q) => $q->with('creator')->latest()->take(20),
            'activities' => fn($q) => $q->with('user')->latest()->take(30),
        ]);

        return view('documents.show', compact('document', 'userRole'));
    }

    /**
     * Update document title or content (autosave).
     * Returns JSON for AJAX requests.
     * Viewers are blocked from saving content (403).
     */
    public function update(UpdateDocumentRequest $request, Document $document): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['title'])) {
            // Only owner/editor may rename
            $this->authorize('updateTitle', $document);
            $this->documentService->updateTitle($document, $data['title'], $request->user());
        }

        if (array_key_exists('content', $data)) {
            // Block viewers from saving content
            $this->authorize('edit', $document);

            $this->documentService->updateContent($document, $data['content']);
            
            // Broadcast the change to other users in the document
            broadcast(new \App\Events\DocumentUpdated(
                $document->id, 
                $data['content'], 
                $request->user()->id
            ))->toOthers();
        }

        return response()->json([
            'success'    => true,
            'saved'      => true,
            'message'    => 'Saved',
            'saved_at'   => now()->toTimeString(),
        ]);
    }

    /**
     * Delete a document (owner only).
     */
    public function destroy(Request $request, Document $document): RedirectResponse
    {
        $this->authorize('delete', $document);
        $this->documentService->delete($document, $request->user());

        return redirect()
            ->route('dashboard')
            ->with('success', "Document \"{$document->title}\" has been deleted.");
    }

    /**
     * Toggle favorite status for current user.
     */
    public function toggleFavorite(Request $request, Document $document): JsonResponse
    {
        $isFavorited = $this->documentService->toggleFavorite($document, $request->user());

        return response()->json([
            'favorited' => $isFavorited,
            'message'   => $isFavorited ? 'Added to favorites' : 'Removed from favorites',
        ]);
    }

    /**
     * Export document as PDF.
     */
    public function exportPdf(Document $document)
    {
        $this->authorize('export', $document);

        $pdf = Pdf::loadHTML($document->content ?? '')
                  ->setPaper('a4', 'portrait');
                  
        return $pdf->download(\Illuminate\Support\Str::slug($document->title) . '.pdf');
    }

    /**
     * Export document as TXT.
     */
    public function exportTxt(Document $document)
    {
        $this->authorize('export', $document);

        $content = strip_tags(str_replace(['<p>', '<br>', '<h1>', '<h2>', '<h3>', '<li>'], "\n", $document->content ?? ''));
        $content = preg_replace("/\n+/", "\n\n", trim($content));
        
        return response($content)
                ->header('Content-Type', 'text/plain')
                ->header('Content-Disposition', 'attachment; filename="' . \Illuminate\Support\Str::slug($document->title) . '.txt"');
    }
}
