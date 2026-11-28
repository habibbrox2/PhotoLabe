@extends('layouts.app')
@section('title', 'About Us')
@section('content')
{{--
    Fallback copy for /about, used only while no About page exists in the CMS
    (Pages → About in the admin), or before the seeder has run. Once that page is
    published it takes over, so edits belong there rather than here.
--}}
<x-page-hero
    eyebrow="Our Studio"
    title="About PhotoLabe"
    subtitle="A professional photo editing and creative design studio helping businesses look their best."
    :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'About']]"
/>
<section class="py-20">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 prose prose-lg">
        <p>Our main goal is to provide top-quality retouching services and ensure client satisfaction by delivering the work within the agreed-upon timeframe.</p>
        <h2>Welcome to PhotoLabe</h2>
        <p>Welcome to PhotoLabe, your trusted partner for all your image editing and manipulation needs. We have been providing professional photo retouching services for 12 years, and our team of skilled editors and designers specializes in transforming ordinary images into extraordinary ones that attract customers. PhotoLabe is here to exceed your expectations.</p>
    </div>
</section>

<x-what-makes-us-best />
@endsection
