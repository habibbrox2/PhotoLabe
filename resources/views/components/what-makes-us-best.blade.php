{{--
    "What Makes Us The Best?" — four diamond-icon value props.
    Shared by the About page and the service templates.

    <x-what-makes-us-best />

    Override any piece when a section needs its own wording:
    <x-what-makes-us-best
        title="Why pick us for image masking"
        :items="$maskingPoints" />
--}}
@props([
    'title' => 'What Makes Us The Best?',
    'subtitle' => "We understand that in the world of ecommerce, images speak louder than words. That's why we're here to take your product photography to the next level — professional ecommerce photo editing with a touch that lifts conversion.",
    'items' => null,
])

@php
$items = $items ?? [
    [
        'icon' => 'refresh',
        'title' => 'Adaptability',
        'text' => 'As a dedicated photo editing service provider we have no barrier to serving your needs — we share our experience with your online organization, whether it is a small or a large business.',
    ],
    [
        'icon' => 'settings',
        'title' => 'Modern Technology',
        'text' => 'For every image we edit, our team of seasoned experts uses tablets and pens to carefully craft each detail, keeping the look and quality intact — without relying on AI tools.',
    ],
    [
        'icon' => 'shield',
        'title' => 'Data Security',
        'text' => 'Your image data is safe with us. We run a dedicated server with high-end encryption, only our team can access the data, and every edit is completed by in-house editors — never external hands.',
    ],
    [
        'icon' => 'chat',
        'title' => '24/7 Support',
        'text' => 'We are here round the clock. Our dedicated customer support team is at your service whenever you need assistance, ready to help with anything about our services.',
    ],
];
@endphp

<section class="py-20 lg:py-28 bg-surface-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">{{ $title }}</h2>
            <span class="block w-16 h-1 mt-5 mx-auto rounded-full bg-accent-500" aria-hidden="true"></span>
            @if($subtitle)
            <p class="mt-6 text-lg text-gray-500 leading-relaxed">{{ $subtitle }}</p>
            @endif
        </div>

        <ul class="mt-16 grid sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-14">
            @foreach($items as $item)
            <li class="text-center">
                <span class="w-16 h-16 mx-auto rotate-45 rounded-md border border-gray-300 bg-white flex items-center justify-center" aria-hidden="true">
                    <x-icon :name="$item['icon']" class="w-6 h-6 -rotate-45 text-gray-700" />
                </span>
                <h3 class="mt-9 text-lg font-bold text-gray-900">{{ $item['title'] }}</h3>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">{{ $item['text'] }}</p>
            </li>
            @endforeach
        </ul>
    </div>
</section>
