<x-page>
    @include('partials.hero')

    @if (config('portfolio.show_stats'))
        @include('partials.stats')
    @endif
</x-page>
