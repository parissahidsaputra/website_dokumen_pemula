<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Document;
use App\Models\DocumentMember;
use App\Models\DocumentVersion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic demo data.
     */
    public function run(): void
    {
        // ── Create known demo users ───────────────────────────────────────────
        $demo = User::factory()->create([
            'name'  => 'Demo User',
            'email' => 'demo@rizzdocs.app',
            'password' => Hash::make('password'),
        ]);

        $jane = User::factory()->create([
            'name'  => 'Jane Smith',
            'email' => 'jane@rizzdocs.app',
            'password' => Hash::make('password'),
        ]);

        $bob = User::factory()->create([
            'name'  => 'Bob Johnson',
            'email' => 'bob@rizzdocs.app',
            'password' => Hash::make('password'),
        ]);

        // Create 5 more random users
        $extraUsers = User::factory(5)->create();
        $allUsers   = collect([$jane, $bob])->merge($extraUsers);

        // ── Create documents owned by demo user ───────────────────────────────
        $titles = [
            'Project Proposal Q3 2026',
            'Meeting Notes — June Sprint',
            'API Documentation v2.0',
            'Research Paper Draft',
            'Product Roadmap 2026',
            'Marketing Strategy Brief',
        ];

        foreach ($titles as $index => $title) {
            $doc = Document::create([
                'ulid'             => (string) Str::ulid(),
                'owner_id'         => $demo->id,
                'title'            => $title,
                'content'          => $this->generateContent($title),
                'last_activity_at' => now()->subHours($index * 3 + 1),
            ]);

            // Register demo as owner in document_members
            DocumentMember::create([
                'document_id' => $doc->id,
                'user_id'     => $demo->id,
                'role'        => 'owner',
                'joined_at'   => $doc->created_at,
            ]);

            // Add 1-2 collaborators to some documents
            if ($index < 4) {
                $collaborators = $allUsers->random(2);
                $roles = ['editor', 'viewer'];

                foreach ($collaborators as $i => $collaborator) {
                    DocumentMember::firstOrCreate(
                        ['document_id' => $doc->id, 'user_id' => $collaborator->id],
                        [
                            'role'        => $roles[$i % 2],
                            'invited_by'  => $demo->id,
                            'joined_at'   => now()->subHours(rand(1, 24)),
                        ]
                    );
                }
            }

            // Add checkpoint to first 3 docs
            if ($index < 3) {
                DocumentVersion::create([
                    'document_id' => $doc->id,
                    'created_by'  => $demo->id,
                    'name'        => 'Initial Draft',
                    'description' => 'First complete version of the document.',
                    'content'     => $doc->content,
                ]);
            }

            // Log create activity
            Activity::create([
                'document_id' => $doc->id,
                'user_id'     => $demo->id,
                'type'        => Activity::TYPE_CREATE,
                'description' => "{$demo->name} created this document",
            ]);

            // Log some edit activity
            Activity::create([
                'document_id' => $doc->id,
                'user_id'     => $demo->id,
                'type'        => Activity::TYPE_EDIT,
                'description' => "{$demo->name} edited the document",
                'created_at'  => now()->subHours($index * 2),
                'updated_at'  => now()->subHours($index * 2),
            ]);
        }

        // ── Create docs owned by Jane (shared with Demo) ──────────────────────
        $janeDocs = ['Design System Guidelines', 'Team Onboarding Guide', 'Budget Planning FY2026'];

        foreach ($janeDocs as $index => $title) {
            $doc = Document::create([
                'ulid'             => (string) Str::ulid(),
                'owner_id'         => $jane->id,
                'title'            => $title,
                'content'          => $this->generateContent($title),
                'last_activity_at' => now()->subHours($index * 5 + 2),
            ]);

            // Jane is owner
            DocumentMember::create([
                'document_id' => $doc->id,
                'user_id'     => $jane->id,
                'role'        => 'owner',
                'joined_at'   => $doc->created_at,
            ]);

            // Share with demo user (editor)
            DocumentMember::create([
                'document_id' => $doc->id,
                'user_id'     => $demo->id,
                'role'        => $index === 0 ? 'editor' : 'viewer',
                'invited_by'  => $jane->id,
                'joined_at'   => now()->subHours(rand(1, 12)),
            ]);

            Activity::create([
                'document_id' => $doc->id,
                'user_id'     => $jane->id,
                'type'        => Activity::TYPE_CREATE,
                'description' => "{$jane->name} created this document",
            ]);

            Activity::create([
                'document_id' => $doc->id,
                'user_id'     => $jane->id,
                'type'        => Activity::TYPE_SHARE,
                'description' => "{$jane->name} shared this document with {$demo->name}",
            ]);
        }

        // ── Add favorites for demo user ───────────────────────────────────────
        $favDocs = Document::where('owner_id', $demo->id)->take(2)->get();
        foreach ($favDocs as $doc) {
            $demo->favorites()->syncWithoutDetaching([$doc->id]);
        }

        // ── User activities on dashboard ──────────────────────────────────────
        Activity::create([
            'document_id' => null,
            'user_id'     => $demo->id,
            'type'        => Activity::TYPE_JOIN,
            'description' => 'You joined RizzDocs. Welcome! 🎉',
        ]);

        $this->command->info('✅ RizzDocs demo data seeded successfully!');
        $this->command->line('   Demo account: demo@rizzdocs.app / password');
        $this->command->line('   Jane account: jane@rizzdocs.app / password');
        $this->command->line('   Bob  account: bob@rizzdocs.app  / password');
    }

    /**
     * Generate realistic placeholder content for documents.
     */
    private function generateContent(string $title): string
    {
        return "# {$title}\n\nThis document was created as part of the RizzDocs demo data.\n\n"
            . "## Overview\n\nLorem ipsum dolor sit amet, consectetur adipiscing elit. "
            . "Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.\n\n"
            . "## Details\n\nUt enim ad minim veniam, quis nostrud exercitation ullamco "
            . "laboris nisi ut aliquip ex ea commodo consequat.\n\n"
            . "## Conclusion\n\nDuis aute irure dolor in reprehenderit in voluptate velit "
            . "esse cillum dolore eu fugiat nulla pariatur.";
    }
}
