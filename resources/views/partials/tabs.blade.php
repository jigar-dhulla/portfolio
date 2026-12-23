@php
    $tabs = [
        'about' => 'About',
        'experience' => 'Experience',
        'projects' => 'Projects',
        'open-source' => 'Open source',
        'talks' => 'Talks',
    ];
@endphp

{{-- The wrapper is what the sticky tabs stick within, so they let go before the contact section. --}}
<div class="section-tabs">
    <div class="tabs" role="tablist" aria-label="Sections" data-tabs>
        @foreach ($tabs as $section => $label)
            <button class="tab" type="button" role="tab" id="tab-{{ $section }}" aria-controls="panel-{{ $section }}"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}" @if (! $loop->first) tabindex="-1" @endif>{{ $label }}</button>
        @endforeach
    </div>

    @foreach ($tabs as $section => $label)
        <div class="tab-panel" role="tabpanel" id="panel-{{ $section }}" aria-labelledby="tab-{{ $section }}"
             @if ($loop->first) data-tab-active @endif>
            @include('partials.'.$section)
        </div>
    @endforeach
</div>
