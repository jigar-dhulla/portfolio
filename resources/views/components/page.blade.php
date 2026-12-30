{{-- A public page: the header, footer and pizza around whatever the page holds. --}}
<x-layout {{ $attributes }}>
    <a class="skip-link" href="#main">Skip to content</a>

    <div class="shell shell--page">
        @include('partials.header')

        <main id="main">
            {{ $slot }}
        </main>

        @include('partials.footer')
    </div>

    {{-- Outside .shell on purpose: .shell keeps a filling transform animation,
         which would make it the containing block for a fixed-position child. --}}
    <canvas class="pizza-canvas" data-pizza-canvas aria-hidden="true"></canvas>
</x-layout>
