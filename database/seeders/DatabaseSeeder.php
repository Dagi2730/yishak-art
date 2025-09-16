<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Artwork;
use App\Models\Faq;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Create a test user (idempotent)
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        // Seed admin
        $this->call([
            AdminSeeder::class,
        ]);

        // Sample Artworks
        Artwork::create([
            'title' => 'Featured Artwork 1',
            'description' => 'Beautiful artwork from the prints collection',
            'category' => 'prints-for-fans',
            'base_price' => 134384,
            'min_price' => 50000,
            'status' => 'available',
            'images' => ['/images/art1.jpg'],
            'sizes' => [
                'S' => ['multiplier' => 0.4],
                'M' => ['multiplier' => 0.7],
                'L' => ['multiplier' => 1]
            ],
            'is_featured' => true
        ]);

        Artwork::create([
            'title' => 'Featured Artwork 2',
            'description' => 'Exclusive limited edition piece',
            'category' => 'limited-editions',
            'base_price' => 200000,
            'min_price' => 150000,
            'status' => 'available',
            'images' => ['/images/art2.jpg'],
            'sizes' => [
                'S' => ['multiplier' => 0.4],
                'M' => ['multiplier' => 0.7],
                'L' => ['multiplier' => 1]
            ],
            'is_featured' => true
        ]);

        Artwork::create([
            'title' => 'Featured Artwork 3',
            'description' => 'One-of-a-kind original artwork',
            'category' => 'originals',
            'base_price' => 300000,
            'min_price' => 250000,
            'status' => 'available',
            'images' => ['/images/art3.jpg'],
            'sizes' => [
                'S' => ['multiplier' => 0.4],
                'M' => ['multiplier' => 0.7],
                'L' => ['multiplier' => 1]
            ],
            'is_featured' => true
        ]);

        // Sample FAQs
        Faq::create([
            'question' => 'Do you ship your works globally?',
            'answer' => 'Yes I do, via DHL or other options. And depending on your location you will cover the shipping cost.',
            'order' => 1
        ]);

        Faq::create([
            'question' => 'What is the policy on returns?',
            'answer' => 'We cannot accept returns. However if your artwork/print is damaged in transit, or in the very unlikely event that it arrives with a defect, we will replace it.',
            'order' => 2
        ]);

        Faq::create([
            'question' => 'Are the prints archival?',
            'answer' => 'My fine art prints are designed to last, and are only printed on archival fine art papers using processes that maintain the details of my work.',
            'order' => 3
        ]);

        Faq::create([
            'question' => 'How can I contact you about a specific artwork?',
            'answer' => 'You can contact us directly through the contact form or email address listed on our website.',
            'order' => 4
        ]);
    }
}