{{--
    Brand wordmark. Rendered as text, not an image, so the spelling is always
    exactly "PhotoLabe" and it stays crisp at any size.

    <x-brand-logo />                  → dark text, for light backgrounds
    <x-brand-logo variant="light" />  → light text, for the dark footer
--}}
@props([
    'variant' => 'dark',
])

<span {{ $attributes->merge(['class' => 'inline-flex items-baseline font-extrabold tracking-[-0.02em] leading-none select-none']) }}>
    <span class="{{ $variant === 'light' ? 'text-white' : 'text-gray-900' }}">Photo</span><span class="{{ $variant === 'light' ? 'text-accent-400' : 'text-accent-600' }}">Labe</span>
</span>
