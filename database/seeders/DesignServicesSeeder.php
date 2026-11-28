<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceFeature;
use App\Models\ServicePricing;
use Illuminate\Database\Seeder;

/**
 * Fills in the services drawn in design-layout/Services that were missing from
 * the first seed: real estate, food & beverage, high-end, e-commerce, shadow
 * making, image masking and ghost mannequin.
 *
 * Safe to re-run: services are matched by slug, and features/pricing are only
 * written when a service is created for the first time.
 */
class DesignServicesSeeder extends Seeder
{
    public function run(): void
    {
        $retouching = ServiceCategory::where('slug', 'photo-retouching')->value('id');
        $background = ServiceCategory::where('slug', 'background-removal')->value('id');

        // Menu order: the five the design puts in the navigation come first.
        $order = [
            'professional-photo-retouching' => 1,
            'background-removal' => 2,
            'clipping-path' => 3,
            'color-correction' => 4,
            'jewelry-retouching' => 5,
            'image-masking-services' => 6,
            'shadow-making' => 7,
            'ghost-mannequin' => 8,
            'e-commerce-photo-editing' => 9,
            'high-end-photo-retouching' => 10,
            'real-estate-photo-editing' => 11,
            'food-beverage-retouching' => 12,
            'graphic-design' => 13,
        ];

        foreach ($order as $slug => $position) {
            Service::where('slug', $slug)
                ->where(fn ($query) => $query->whereNull('sort_order')->orWhere('sort_order', 0))
                ->update(['sort_order' => $position]);
        }

        foreach ($this->services($retouching, $background) as $data) {
            $features = $data['features'];
            $pricing = $data['pricing'] ?? [];
            unset($data['features'], $data['pricing']);

            $service = Service::firstOrCreate(['slug' => $data['slug']], $data);

            if (! $service->wasRecentlyCreated) {
                // Existing stub (e.g. Image Masking): keep the row, correct the copy.
                $service->update([
                    'title' => $data['title'],
                    'category_id' => $data['category_id'],
                    'short_description' => $data['short_description'],
                    'description' => $data['description'],
                    'starting_price' => $data['starting_price'],
                    'delivery_time' => $data['delivery_time'],
                    'seo_title' => $data['seo_title'],
                    'seo_description' => $data['seo_description'],
                ]);
                $service->features()->delete();
                $service->pricing()->delete();
            }

            foreach ($features as $i => $feature) {
                ServiceFeature::create([
                    'service_id' => $service->id,
                    'title' => $feature[0],
                    'description' => $feature[1],
                    'sort_order' => $i + 1,
                ]);
            }

            foreach ($pricing as $i => $plan) {
                ServicePricing::create([
                    'service_id' => $service->id,
                    'plan_name' => $plan[0],
                    'price' => $plan[1],
                    'description' => $plan[2],
                    'features' => $plan[3],
                    'is_popular' => $i === 1,
                    'sort_order' => $i + 1,
                ]);
            }
        }
    }

    private function services(?int $retouching, ?int $background): array
    {
        return [
            [
                'category_id' => $retouching,
                'title' => 'Real Estate Photo Editing',
                'slug' => 'real-estate-photo-editing',
                'short_description' => 'HDR blending, window pulls and true-to-life colour for property listings that get clicked.',
                'description' => '<p>Advance your property listings with professional real estate photo editing. Our team blends bracketed exposures into a single HDR frame, pulls windows back to show the view outside, and balances colour so every room reads bright, clean and true to life.</p><p>We correct white balance per room, remove tripod and reflection artefacts, straighten verticals and can swap a grey sky for the one that was actually there on the day. Deliveries are sized for MLS, portal and print use.</p><p>Send RAW or bracketed JPGs and receive ready-to-publish files — usually within 24 hours.</p>',
                'starting_price' => null,
                'delivery_time' => '24 hours',
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 11,
                'seo_title' => 'Real Estate Photo Editing — HDR & Window Pulls | PhotoLabe',
                'seo_description' => 'Professional real estate photo editing: HDR blending, window pulls, colour balance and MLS-ready exports for property listings.',
                'features' => [
                    ['HDR Blending', 'Bracketed exposures merged into one natural, well-lit frame.'],
                    ['Window Pulls', 'Interior exposure kept while the view outside stays visible.'],
                    ['Colour & White Balance', 'Per-room correction so walls and finishes read true.'],
                    ['Sky & Vertical Fixes', 'Sky replacement and straightened verticals for a clean listing.'],
                ],
            ],
            [
                'category_id' => $retouching,
                'title' => 'Food & Beverage Retouching',
                'slug' => 'food-beverage-retouching',
                'short_description' => 'Appetite-first retouching for food and drink photography — accurate, never artificial.',
                'description' => '<p>Food retouching demands a different sensibility from product retouching. The goal is not just accuracy — it is appetite.</p><p>A retoucher working on food needs to understand how colour temperature affects perceived freshness, how much enhancement is persuasive versus how much tips into artificial, and how to preserve the texture detail that makes a dish read as real.</p><p>We clean plates and surfaces, rebuild highlights on glass and sauce, tame colour casts and keep every crumb, char mark and droplet where it belongs.</p>',
                'starting_price' => null,
                'delivery_time' => '24 hours',
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 12,
                'seo_title' => 'Food & Beverage Retouching | PhotoLabe',
                'seo_description' => 'Food and beverage photo retouching that keeps texture and freshness intact — appetite appeal without the artificial look.',
                'features' => [
                    ['Appetite Appeal', 'Colour and contrast tuned for how food should feel, not just look.'],
                    ['Texture Preservation', 'Crumbs, char and droplets kept — no plastic smoothing.'],
                    ['Colour Temperature Control', 'Casts removed so freshness reads correctly on any screen.'],
                    ['Prop & Surface Cleanup', 'Plates, glass and backgrounds cleaned without losing realism.'],
                ],
            ],
            [
                'category_id' => $retouching,
                'title' => 'High-End Photo Retouching',
                'slug' => 'high-end-photo-retouching',
                'short_description' => 'Editorial-grade retouching for campaigns, portraits and luxury products.',
                'description' => '<p>High-end retouching is the most advanced tier of image work: frequency separation for skin and fabric, dodge and burn for shape and light, and hand-built masks for edges that ordinary retouching leaves ragged.</p><p>We work on campaigns, lookbooks and luxury product shots where every highlight, reflection and seam is deliberate. Nothing is left to an automatic filter — each detail is crafted with a tablet and pen.</p><p>Ideal for brands that need images to survive print, billboard and full-bleed web use.</p>',
                'starting_price' => null,
                'delivery_time' => '48 hours',
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 10,
                'seo_title' => 'High-End Photo Retouching | PhotoLabe',
                'seo_description' => 'Editorial-grade high-end retouching: frequency separation, dodge and burn, advanced masking and colour grading.',
                'features' => [
                    ['Frequency Separation', 'Skin and fabric texture preserved while blemishes and seams go.'],
                    ['Dodge & Burn', 'Shape and light sculpted by hand for a campaign finish.'],
                    ['Advanced Masking', 'Hair, glass and reflective edges cut cleanly.'],
                    ['Colour Grading', 'A consistent look across an entire set, print-ready.'],
                ],
            ],
            [
                'category_id' => $retouching,
                'title' => 'E-commerce Photo Editing',
                'slug' => 'e-commerce-photo-editing',
                'short_description' => 'High-volume catalogue editing — consistent, marketplace-ready images at speed.',
                'description' => '<p>High-volume e-commerce retouching for stores, marketplaces and stock libraries. Every image is finished to the same standard so a category page looks like one photographer shot it.</p><p>We remove and replace backgrounds to pure white or your brand colour, clean dust and scratches, correct colour across a batch, and export to each marketplace\'s size and naming rules.</p><p>Built for volume: hundreds of SKUs per week, with a named editor and a QC pass before delivery.</p>',
                'starting_price' => null,
                'delivery_time' => '12 hours',
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 9,
                'seo_title' => 'E-commerce Photo Editing | PhotoLabe',
                'seo_description' => 'High-volume e-commerce photo editing: pure white backgrounds, batch colour correction and marketplace-ready exports.',
                'features' => [
                    ['Batch Consistency', 'One look across every SKU in the category.'],
                    ['Marketplace Specs', 'Correct dimensions, margins and naming for each channel.'],
                    ['Background Cleanup', 'Pure white or brand colour, with clean edges.'],
                    ['Fast Turnaround', 'Volume workflows with a QC pass before delivery.'],
                ],
            ],
            [
                'category_id' => $background,
                'title' => 'Shadow Making',
                'slug' => 'shadow-making',
                'short_description' => 'Natural drop and reflection shadows that ground a product on its surface.',
                'description' => '<p>Shadow creation rebuilds the shadow a product would cast if it were really sitting on the surface behind it — after the original background has been removed.</p><p>Without it, a cut-out product floats. We build soft drop shadows, contact shadows and mirror reflections that match the light direction, perspective and surface in the shot, then blend the edges so nothing looks pasted in.</p><p>Shadow making is one of the most important finishing steps for product display, and it is included in every product retouching order we deliver.</p>',
                'starting_price' => 0.45,
                'delivery_time' => '12 hours',
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 7,
                'seo_title' => 'Shadow Making Service — Drop & Reflection Shadows | PhotoLabe',
                'seo_description' => 'Natural drop and reflection shadow creation for product photos, matched to the light and surface of the original shot.',
                'features' => [
                    ['Natural Drop Shadow', 'Soft shadow built from the product\'s own silhouette.'],
                    ['Reflection Shadow', 'Mirror reflections for glass, metal and glossy surfaces.'],
                    ['Perspective Match', 'Light direction and surface angle matched to the shot.'],
                    ['Seamless Blending', 'Edges feathered so the product sits, not floats.'],
                ],
                'pricing' => [
                    ['Basic', 0.45, 'Simple drop shadow', ['1 shadow style', '12h delivery', '1 revision']],
                    ['Standard', 0.99, 'Drop + contact shadow', ['2 shadow styles', '12h delivery', 'Unlimited revisions']],
                    ['Complex', 1.49, 'Reflection & perspective match', ['Custom light match', 'Priority queue', 'Unlimited revisions']],
                ],
            ],
            [
                'category_id' => $background,
                'title' => 'Image Masking',
                'slug' => 'image-masking-services',
                'short_description' => 'Advanced masking for hair, glass and transparent edges — control what stays visible.',
                'description' => '<p>Image masking is how we hide the parts of a picture that should not show, and keep the parts that matter — soft hair, fur, glass, mesh and semi-transparent fabric.</p><p>Where a clipping path gives a hard edge, masking works with channels, layer masks and alpha channels to hold detail that a path would cut away. We use it for hair masking, transparent objects and anything with a soft or complex boundary.</p><p>The result is a clean composite that survives a background change, a colour change or a full layout.</p>',
                'starting_price' => 1.49,
                'delivery_time' => '12 hours',
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 6,
                'seo_title' => 'Image Masking Service — Hair, Glass & Alpha Channel | PhotoLabe',
                'seo_description' => 'Advanced image masking for hair, fur, glass and transparent objects using layer masks and alpha channels.',
                'features' => [
                    ['Hair & Fur Masking', 'Individual strands preserved instead of cut away.'],
                    ['Layer Masking', 'Non-destructive masks you can re-use in your own file.'],
                    ['Alpha Channel Masking', 'Clean transparency for compositing and web use.'],
                    ['Transparent Objects', 'Glass, mesh and semi-sheer fabric held together.'],
                ],
                'pricing' => [
                    ['Basic', 1.49, 'Simple object masking', ['1 subject', '12h delivery', '1 revision']],
                    ['Standard', 2.49, 'Hair and soft edges', ['Complex edges', '12h delivery', 'Unlimited revisions']],
                    ['Complex', 2.99, 'Glass and transparency', ['Alpha channel', 'Priority queue', 'Unlimited revisions']],
                ],
            ],
            [
                'category_id' => $retouching,
                'title' => 'Ghost Mannequin',
                'slug' => 'ghost-mannequin',
                'short_description' => 'Invisible-mannequin edits that make apparel look worn — without a model.',
                'description' => '<p>Ghost mannequin (also called hollow mannequin) is the apparel technique that makes a garment look like it is being worn, while the mannequin itself disappears.</p><p>We composite the front and back shots, rebuild the neck joint and inner collar, restore inner labels and linings, and keep the natural 3D shape of the garment — shoulders, cuffs and drape — so it reads as a body, not a flat lay.</p><p>Wrinkles are controlled rather than erased, and colour is matched across the set so a collection page looks consistent.</p>',
                'starting_price' => 0.99,
                'delivery_time' => '24 hours',
                'is_featured' => false,
                'status' => 'published',
                'sort_order' => 8,
                'seo_title' => 'Ghost Mannequin Photo Editing Service | PhotoLabe',
                'seo_description' => 'Ghost mannequin editing for apparel: neck joint rebuild, inner label restoration and natural 3D shape without a model.',
                'features' => [
                    ['Neck Joint Rebuild', 'Inner collar and join reconstructed so the mannequin disappears.'],
                    ['Inner Label Restoration', 'Labels, linings and tags rebuilt from the back shot.'],
                    ['3D Shape Retention', 'Shoulders, cuffs and drape kept natural.'],
                    ['Wrinkle Control', 'Creases softened without flattening the fabric.'],
                ],
                'pricing' => [
                    ['Basic', 0.99, 'Single garment, front + back', ['Neck joint', '24h delivery', '1 revision']],
                    ['Standard', 1.49, 'Complex garments', ['Labels rebuilt', '24h delivery', 'Unlimited revisions']],
                    ['Complex', 3.99, 'Full collection set', ['Batch consistency', 'Priority queue', 'Unlimited revisions']],
                ],
            ],
        ];
    }
}
