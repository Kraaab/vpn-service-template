<x-site :title="$document['title']" :description="__($document['description'])">
    <article class="wrap legal">
        <header>
            <a class="learn" href="{{ route('home') }}"><x-ui.icon name="arrow-left" :size="17"/> {{ __('На главную') }}</a>
            <h1>{{ __($document['title']) }}</h1>
            <p>{{ __('Обновлено') }} {{ __($document['updated']) }}</p>
            <small>{{ __('Пример документа для демонстрационной версии') }}</small>
        </header>
        <div class="legal-body">
            <nav aria-label="{{ __('На этой странице') }}">
                <strong>{{ __('На этой странице') }}</strong>
                @foreach(array_keys($document['sections']) as $heading)
                    <a href="#section-{{ $loop->iteration }}"><span>0{{ $loop->iteration }}</span>{{ __($heading) }}</a>
                @endforeach
            </nav>
            <div class="reading">
                @foreach($document['sections'] as $heading => $paragraphs)
                    <section id="section-{{ $loop->iteration }}">
                        <h2>{{ __($heading) }}</h2>
                        @foreach($paragraphs as $paragraph)
                            @if(is_array($paragraph))
                                <ul>@foreach($paragraph as $item)<li>{{ __($item) }}</li>@endforeach</ul>
                            @else
                                <p>{{ __($paragraph, ['minutes' => config('session.lifetime')]) }}</p>
                            @endif
                        @endforeach
                    </section>
                @endforeach
            </div>
        </div>
    </article>
</x-site>
