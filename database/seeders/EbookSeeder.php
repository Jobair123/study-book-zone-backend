<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ebook;

class EbookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ebook::create([
            'title' => 'The Ultimate Study Guide',
            'slug' => 'ultimate-study-guide',
            'short_description' => 'Master any subject with proven techniques.',
            'description' => 'A complete 200-page guide covering active recall, spaced repetition, and exam strategy.',
            'price' => 19.99,
            'discount_price' => 9.99,
            'cover_image' => 'covers/ultimate-study-guide.jpg',
            'features' => ['12 Chapters', 'Bonus worksheets', 'Lifetime access', 'PDF + EPUB'],
        ]);

    }
}
