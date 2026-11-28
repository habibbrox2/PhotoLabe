{{--
    Before/After comparison slider.

    <x-before-after
        before="{{ asset('storage/path/to/before.jpg') }}"
        after="{{ asset('storage/path/to/after.jpg') }}"
        title="Portrait Retouching"
    />

    Optional: pass aspect="aspect-[4/3]" (or any aspect utility) to override the 5:4 frame.
--}}
@props([
    'before',
    'after',
    'title' => '',
    'aspect' => 'aspect-[5/4]',
])

<div class="group">
    <div
        class="relative rounded-3xl overflow-hidden bg-gray-100 {{ $aspect }} select-none shadow-xl hover:shadow-2xl transition-shadow duration-500 cursor-ew-resize"
        x-data="beforeAfterSlider()"
        x-on:keydown.left.prevent="pos = Math.max(0, pos - 2)"
        x-on:keydown.right.prevent="pos = Math.min(100, pos + 2)"
        x-on:keydown.home.prevent="pos = 0"
        x-on:keydown.end.prevent="pos = 100"
        x-on:pointerdown="startDrag($event)"
        x-on:click="onClick($event)"
        x-on:dblclick="onDoubleClick()"
        tabindex="0"
        role="slider"
        aria-label="Before and after comparison{{ $title ? ': ' . $title : '' }}. Drag, click, or use arrow keys to compare."
        aria-valuemin="0"
        aria-valuemax="100"
        x-bind:aria-valuenow="Math.round(pos)"
        x-bind:aria-valuetext="Math.round(pos) + '% before image revealed'"
    >
        {{-- After image — the full frame --}}
        <img
            src="{{ $after }}"
            alt="{{ $title ? $title . ' - After' : 'After' }}"
            class="absolute inset-0 w-full h-full object-cover pointer-events-none"
            loading="lazy"
            decoding="async"
        >

        {{-- Before image — clipped to the slider position --}}
        <div class="absolute inset-0 overflow-hidden" x-bind:style="'width: ' + pos + '%'">
            <img
                src="{{ $before }}"
                alt="{{ $title ? $title . ' - Before' : 'Before' }}"
                class="absolute inset-0 w-full h-full object-cover pointer-events-none"
                x-bind:style="'min-width: 100%; width: ' + containerWidth + 'px'"
                loading="lazy"
                decoding="async"
            >
        </div>

        {{-- Divider line --}}
        <div
            class="absolute top-0 bottom-0 w-0.5 bg-white shadow-[0_0_12px_rgba(0,0,0,0.4)] z-10 pointer-events-none"
            x-bind:style="'left: ' + pos + '%'"
            aria-hidden="true"
        ></div>

        {{-- Handle --}}
        <div
            class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-9 h-9 bg-white rounded-full shadow-2xl flex items-center justify-center ring-4 ring-white/50 transition-all duration-300 group-hover:scale-110 group-hover:ring-white/80"
            x-bind:style="'left: ' + pos + '%'"
            x-bind:class="isDragging ? 'scale-110 ring-white/80' : ''"
            aria-hidden="true"
        >
            <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7l-5 5 5 5m6-10l5 5-5 5"/>
            </svg>
        </div>

        {{-- Corner tags, as in the design --}}
        <div
            class="absolute bottom-3 left-3 px-2.5 py-1 rounded-md bg-gray-900/70 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-[0.14em] z-10 pointer-events-none"
            aria-hidden="true"
        >
            Before
        </div>
        <div
            class="absolute bottom-3 right-3 px-2.5 py-1 rounded-md bg-gray-900/70 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-[0.14em] z-10 pointer-events-none"
            aria-hidden="true"
        >
            After
        </div>
    </div>

    {{-- Title under the slider, so it never sits on top of the corner tags --}}
    @if($title)
        <h3 class="mt-5 text-lg font-bold tracking-tight text-gray-900">{{ $title }}</h3>
        <span class="block w-14 h-1 mt-2.5 rounded-full bg-accent-500" aria-hidden="true"></span>
    @endif
</div>
