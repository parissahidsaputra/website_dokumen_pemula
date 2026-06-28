<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Activities table — audit trail for all document actions.
     * Uses flexible JSON metadata for extensibility.
     */
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 50); // 'create', 'edit', 'checkpoint', 'restore', 'share', 'comment', 'delete'
            $table->text('description'); // Human-readable activity text
            $table->json('metadata')->nullable(); // Additional context data
            $table->timestamps();

            // Index for fast querying per document
            $table->index(['document_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
