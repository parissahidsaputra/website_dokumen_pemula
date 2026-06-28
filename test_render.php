<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
auth()->login($user);

$recent = app(App\Services\DocumentService::class)->getOwnedDocuments($user);
$shared = app(App\Services\DocumentService::class)->getSharedDocuments($user);

$recentCol = $recent instanceof \Illuminate\Pagination\AbstractPaginator ? $recent->getCollection() : collect($recent);
$sharedCol = $shared instanceof \Illuminate\Pagination\AbstractPaginator ? $shared->getCollection() : collect($shared);
$allDocs = $recentCol->concat($sharedCol)->sortByDesc('last_activity_at');

echo "Docs count: " . $allDocs->count() . "\n";

// Render view
$html = view('dashboard', [
    'stats' => [],
    'recentDocuments' => $recent,
    'sharedDocuments' => $shared,
    'favorites' => [],
    'recentActivity' => []
])->render();

if (strpos($html, 'Belum ada dokumen') !== false) {
    echo "Found empty state!\n";
} else {
    echo "Empty state NOT found.\n";
}

$cardCount = substr_count($html, 'class="group bg-white rounded-2xl');
echo "Rendered cards count: $cardCount\n";
