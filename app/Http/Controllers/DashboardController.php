<?php

namespace App\Http\Controllers;

use App\Services\DocumentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DocumentService $documentService
    ) {}

    /**
     * Display the main dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats           = $this->documentService->getDashboardStats($user);
        $recentDocuments = $this->documentService->getOwnedDocuments($user, 6);
        $sharedDocuments = $this->documentService->getSharedDocuments($user, 4);
        $favorites       = $this->documentService->getFavoriteDocuments($user);
        $recentActivity  = $user->activities()
                                ->with(['document'])
                                ->latest()
                                ->take(8)
                                ->get();

        return view('dashboard', compact(
            'stats',
            'recentDocuments',
            'sharedDocuments',
            'favorites',
            'recentActivity'
        ));
    }

    /**
     * Handle AJAX document search from dashboard.
     */
    public function search(Request $request)
    {
        $request->validate(['q' => 'required|string|min:1|max:100']);

        $results = $this->documentService->search($request->user(), $request->q);

        return response()->json([
            'results' => $results->map(fn($doc) => [
                'ulid'              => $doc->ulid,
                'title'             => $doc->title,
                'owner_name'        => $doc->owner->name,
                'last_activity_at'  => $doc->last_activity_at?->diffForHumans(),
                'url'               => route('documents.show', $doc),
            ]),
        ]);
    }
}
