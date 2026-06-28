<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Documents table — core entity of RizzDocs.
     * Uses ULID for public-safe URL identifier (non-sequential).
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique(); // Public URL identifier
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('title')->default('Untitled Document');
            $table->longText('content')->nullable(); // TipTap JSON content
            $table->timestamp('last_activity_at')->nullable(); // For "recent" sorting
            $table->timestamps();
            $table->softDeletes(); // Trash feature
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
