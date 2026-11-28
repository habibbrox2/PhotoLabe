<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [Page::SYSTEM_HOME, 'Home', 'home'],
            [Page::SYSTEM_FAQ, 'FAQ', 'faq'],
            [Page::SYSTEM_PRICING, 'Pricing', 'pricing'],
            [Page::SYSTEM_CONTACT, 'Contact', 'contact'],
        ] as [$key, $title, $slug]) {
            Page::firstOrCreate(['system_key' => $key], [
                'title' => $title, 'slug' => $slug, 'status' => 'published',
                'template' => 'default', 'blocks' => [],
            ]);
        }

        // firstOrCreate, never updateOrCreate: re-running the seeder must not wipe
        // copy an editor has since changed in the admin.
        Page::firstOrCreate(
            ['system_key' => Page::SYSTEM_ABOUT],
            [
                'title' => 'About PhotoLabe',
                'slug' => 'about',
                'eyebrow' => 'Our Studio',
                'subtitle' => 'A professional photo editing and creative design studio helping businesses look their best.',
                'content' => <<<'HTML'
                <p>Our main goal is to provide top-quality retouching services and ensure client satisfaction by delivering the work within the agreed-upon timeframe.</p>
                <h2>Welcome to PhotoLabe</h2>
                <p>Welcome to PhotoLabe, your trusted partner for all your image editing and manipulation needs. We have been providing professional photo retouching services for 12 years, and our team of skilled editors and designers specializes in transforming ordinary images into extraordinary ones that attract customers. PhotoLabe is here to exceed your expectations.</p>
                HTML,
                'template' => 'default',
                'status' => 'published',
                'seo_title' => 'About Us - PhotoLabe',
                'seo_description' => 'PhotoLabe is a professional photo editing and creative design studio helping businesses transform their visual content into market-ready assets.',
            ]
        );
    }
}
