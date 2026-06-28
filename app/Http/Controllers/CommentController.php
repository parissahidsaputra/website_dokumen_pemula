<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentReply;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // ─────────────────────────────────────────────────────────────────────────
    // GET /documents/{document}/comments
    // ─────────────────────────────────────────────────────────────────────────
    public function index(Request $request, Document $document): JsonResponse
    {
        $this->authorize('view', $document);

        $comments = $document->comments()
            ->with(['user:id,name,avatar', 'replies.user:id,name,avatar'])
            ->latest()
            ->get()
            ->map(fn(Comment $c) => [
                'id'             => $c->id,
                'content'        => $c->content,
                'selection_text' => $c->selection_text,
                'is_resolved'    => $c->is_resolved,
                'created_at'     => $c->created_at->diffForHumans(),
                'user'           => [
                    'id'         => $c->user->id,
                    'name'       => $c->user->name,
                    'initials'   => $c->user->initials,
                    'avatar_url' => $c->user->avatar_url,
                ],
                'replies' => $c->replies->map(fn(CommentReply $r) => [
                    'id'         => $r->id,
                    'content'    => $r->content,
                    'created_at' => $r->created_at->diffForHumans(),
                    'user'       => [
                        'id'         => $r->user->id,
                        'name'       => $r->user->name,
                        'initials'   => $r->user->initials,
                        'avatar_url' => $r->user->avatar_url,
                    ],
                ]),
            ]);

        return response()->json(['comments' => $comments]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // POST /documents/{document}/comments
    // ─────────────────────────────────────────────────────────────────────────
    public function store(Request $request, Document $document): JsonResponse
    {
        $this->authorize('comment', $document);

        $data = $request->validate([
            'content'        => ['required', 'string', 'max:2000'],
            'selection_text' => ['nullable', 'string', 'max:500'],
        ]);

        $comment = Comment::create([
            'document_id'    => $document->id,
            'user_id'        => $request->user()->id,
            'content'        => $data['content'],
            'selection_text' => $data['selection_text'] ?? null,
        ]);

        $comment->load('user');

        return response()->json([
            'success' => true,
            'comment' => [
                'id'             => $comment->id,
                'content'        => $comment->content,
                'selection_text' => $comment->selection_text,
                'is_resolved'    => false,
                'created_at'     => $comment->created_at->diffForHumans(),
                'user'           => [
                    'id'         => $comment->user->id,
                    'name'       => $comment->user->name,
                    'initials'   => $comment->user->initials,
                    'avatar_url' => $comment->user->avatar_url,
                ],
                'replies' => [],
            ],
        ], 201);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PATCH /documents/{document}/comments/{comment}/resolve
    // ─────────────────────────────────────────────────────────────────────────
    public function resolve(Request $request, Document $document, Comment $comment): JsonResponse
    {
        $this->authorize('comment', $document);

        if ($comment->document_id !== $document->id) {
            return response()->json(['success' => false, 'message' => 'Comment not found.'], 404);
        }

        $comment->update([
            'is_resolved' => true,
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Comment resolved.']);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // DELETE /documents/{document}/comments/{comment}
    // ─────────────────────────────────────────────────────────────────────────
    public function destroy(Request $request, Document $document, Comment $comment): JsonResponse
    {
        $this->authorize('comment', $document);

        if ($comment->document_id !== $document->id) {
            return response()->json(['success' => false, 'message' => 'Comment not found.'], 404);
        }

        // Only the comment author or document owner can delete
        if ($comment->user_id !== $request->user()->id && $document->owner_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Not authorized.'], 403);
        }

        $comment->delete();

        return response()->json(['success' => true, 'message' => 'Comment deleted.']);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // POST /documents/{document}/comments/{comment}/replies
    // ─────────────────────────────────────────────────────────────────────────
    public function storeReply(Request $request, Document $document, Comment $comment): JsonResponse
    {
        $this->authorize('comment', $document);

        $data = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $reply = CommentReply::create([
            'comment_id' => $comment->id,
            'user_id'    => $request->user()->id,
            'content'    => $data['content'],
        ]);

        $reply->load('user');

        return response()->json([
            'success' => true,
            'reply'   => [
                'id'         => $reply->id,
                'content'    => $reply->content,
                'created_at' => $reply->created_at->diffForHumans(),
                'user'       => [
                    'id'         => $reply->user->id,
                    'name'       => $reply->user->name,
                    'initials'   => $reply->user->initials,
                    'avatar_url' => $reply->user->avatar_url,
                ],
            ],
        ], 201);
    }
}
