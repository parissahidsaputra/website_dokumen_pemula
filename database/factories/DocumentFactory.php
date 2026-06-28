<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    private static array $docTitles = [
        'Project Proposal Q3 2026',
        'Meeting Notes — June Sprint',
        'API Documentation v2.0',
        'Research Paper Draft',
        'Product Roadmap 2026',
        'Marketing Strategy Brief',
        'Team Onboarding Guide',
        'Database Schema Review',
        'Sprint 1 Retrospective',
        'Client Presentation Outline',
        'Technical Architecture Doc',
        'Weekly Status Report',
        'Feature Specification',
        'Design System Guidelines',
        'Budget Planning FY2026',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ulid'             => (string) Str::ulid(),
            'owner_id'         => User::factory(),
            'title'            => fake()->randomElement(self::$docTitles) . ' ' . fake()->numberBetween(1, 9),
            'content'          => $this->generateContent(),
            'last_activity_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * Generate realistic document content for demo purposes.
     */
    private function generateContent(): string
    {
        $paragraphs = fake()->paragraphs(fake()->numberBetween(2, 5));
        return implode("\n\n", $paragraphs);
    }
}
