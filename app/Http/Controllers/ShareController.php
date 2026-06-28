<?php

namespace App\Http\Controllers;

use App\Events\DocumentShared;
use App\Events\MemberAccessRevoked;
use App\Http\Requests\Document\ShareDocumentRequest;
use App\Models\Activity;
use App\Models\Document;
use App\Models\DocumentMember;
use App\Models\User;
use App\Services\ActivityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShareController extends Controller
{
    public function __construct(
        private readonly ActivityService $activityService
    ) {}

    // ─────────────────────────────────────────────────────────────────────────
    // GET /documents/{document}/share
    // Returns the current member list as JSON for the Share Modal.
    // ─────────────────────────────────────────────────────────────────────────
    public function index(Request $request, Document $document): JsonResponse
    {
        $this->authorize('view', $document);

        $members = $document->members()
            ->with('user:id,name,email,avatar')
            ->get()
            ->map(fn(DocumentMember $m) => [
                'id'         => $m->id,
                'user_id'    => $m->user_id,
                'name'       => $m->user->name,
                'email'      => $m->user->email,
                'avatar_url' => $m->user->avatar_url,
                'initials'   => $m->user->initials,
                'role'       => $m->role,
                'is_owner'   => $m->role === 'owner',
                'joined_at'  => $m->joined_at?->diffForHumans(),
            ]);

        return response()->json([
            'members'    => $members,
            'is_owner'   => $document->owner_id === $request->user()->id,
            'share_url'  => route('documents.show', $document),
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // POST /documents/{document}/share
    // Invite a user by email with a given role.
    // ─────────────────────────────────────────────────────────────────────────
    public function store(ShareDocumentRequest $request, Document $document): JsonResponse
    {
        $this->authorize('manageMembers', $document);

        $invitee = User::where('email', $request->email)->first();

        // User not found
        if (! $invitee) {
            return response()->json([
                'success' => false,
                'message' => 'No user found with that email address.',
            ], 404);
        }

        // Cannot invite yourself
        if ($invitee->id === $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot invite yourself.',
            ], 422);
        }

        // Already a member?
        $existing = DocumentMember::where('document_id', $document->id)
            ->where('user_id', $invitee->id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => "{$invitee->name} already has access to this document.",
            ], 422);
        }

        // Add as member
        DocumentMember::create([
            'document_id' => $document->id,
            'user_id'     => $invitee->id,
            'role'        => $request->role,
            'invited_by'  => $request->user()->id,
            'joined_at'   => now(),
        ]);

        // Log activity
        $this->activityService->log(
            type: Activity::TYPE_SHARE,
            description: "{$request->user()->name} invited {$invitee->name} as " . ucfirst($request->role),
            user: $request->user(),
            document: $document,
            metadata: ['invited_user_id' => $invitee->id, 'role' => $request->role]
        );

        // Broadcast real-time notification to invited user's dashboard
        broadcast(new DocumentShared($document, $invitee, $request->user(), $request->role));

        return response()->json([
            'success' => true,
            'message' => "{$invitee->name} has been added as " . ucfirst($request->role) . ".",
            'member'  => [
                'id'         => DocumentMember::where('document_id', $document->id)->where('user_id', $invitee->id)->value('id'),
                'user_id'    => $invitee->id,
                'name'       => $invitee->name,
                'email'      => $invitee->email,
                'avatar_url' => $invitee->avatar_url,
                'initials'   => $invitee->initials,
                'role'       => $request->role,
                'is_owner'   => false,
                'joined_at'  => 'Just now',
            ],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PATCH /documents/{document}/share/{member}
    // Change a member's role (editor <-> viewer). Owner role is immutable.
    // ─────────────────────────────────────────────────────────────────────────
    public function updateRole(Request $request, Document $document, DocumentMember $member): JsonResponse
    {
        $this->authorize('manageMembers', $document);

        $request->validate([
            'role' => ['required', 'in:editor,viewer'],
        ]);

        // Protect the owner record
        if ($member->role === 'owner') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot change the role of the document owner.',
            ], 422);
        }

        // Make sure the member belongs to this document
        if ($member->document_id !== $document->id) {
            return response()->json(['success' => false, 'message' => 'Member not found.'], 404);
        }

        $oldRole = $member->role;
        $member->update(['role' => $request->role]);

        $this->activityService->log(
            type: Activity::TYPE_SHARE,
            description: "{$request->user()->name} changed {$member->user->name}'s role from " . ucfirst($oldRole) . " to " . ucfirst($request->role),
            user: $request->user(),
            document: $document,
        );

        return response()->json([
            'success' => true,
            'message' => "Role updated to " . ucfirst($request->role) . ".",
            'role'    => $request->role,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // DELETE /documents/{document}/share/{member}
    // Remove a member's access. Owner cannot be removed.
    // ─────────────────────────────────────────────────────────────────────────
    public function destroy(Request $request, Document $document, DocumentMember $member): JsonResponse
    {
        $this->authorize('manageMembers', $document);

        // Protect the owner record
        if ($member->role === 'owner') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot remove the document owner.',
            ], 422);
        }

        // Make sure the member belongs to this document
        if ($member->document_id !== $document->id) {
            return response()->json(['success' => false, 'message' => 'Member not found.'], 404);
        }

        $memberName = $member->user->name;
        $member->delete();

        $this->activityService->log(
            type: Activity::TYPE_SHARE,
            description: "{$request->user()->name} removed {$memberName}'s access",
            user: $request->user(),
            document: $document,
        );

        event(new MemberAccessRevoked($document->ulid, $member->user_id));

        return response()->json([
            'success' => true,
            'message' => "{$memberName}'s access has been removed.",
        ]);
    }
}
