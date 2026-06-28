<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Private channel for per-user notifications (e.g., document shared invitations)
Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Testing channel for Reverb (Sprint 3.0)
Broadcast::channel('document.test', function ($user) {
    return true; 
});

// Presence channel for real-time document collaboration (Sprint 3.1)
// Now properly validates that the user is actually a member of the document.
Broadcast::channel('document.{id}', function ($user, $id) {
    $document = \App\Models\Document::find($id);
    if (! $document || ! $document->hasMember($user)) {
        return false;
    }
    return ['id' => $user->id, 'name' => $user->name];
});
