@php
    $pages = [
        'about' => 'About',
        'experience' => 'Experience',
        'projects' => 'Projects',
        'open-source' => 'Open source',
        'talks' => 'Talks',
        'contact' => 'Contact',
    ];
@endphp

<header class="site-header" data-nav>
    <a href="{{ route('home') }}" class="site-header__brand">Jigar Dhulla<span>.</span></a>

    <button class="site-header__toggle" type="button" data-nav-toggle
            aria-expanded="false" aria-controls="site-nav">
        <span class="site-header__bars" aria-hidden="true"></span>
        Menu
    </button>

    <nav class="site-nav" id="site-nav" aria-label="Pages" data-nav-panel>
        @foreach ($pages as $page => $label)
            <a href="{{ route($page) }}" @class(['is-accent' => $page === 'contact']) @if (request()->routeIs($page)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
</header>
