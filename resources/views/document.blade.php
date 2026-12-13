<x-site :title="$document['title']" :description="__($document['description'])">
    <article class="wrap reading">
        <a class="learn" href="{{ route('home') }}"><x-ui.icon name="arrow-left" :size="17"/> {{ __('На главную') }}</a>
        <h1>{{ __($document['title']) }}</h1>
        <p>{{ __('Обновлено') }} {{ __($document['updated']) }}</p>
        <aside>{{ __('Пример документа для шаблона. Текст требует доработки перед публикацией.') }}</aside>
        @foreach($document['sections'] as $heading => $paragraphs)
            <h2>{{ __($heading) }}</h2>
            @foreach($paragraphs as $paragraph)
                @if(is_array($paragraph))
                    <ul>@foreach($paragraph as $item)<li>{{ __($item) }}</li>@endforeach</ul>
                @else
                    <p>{{ __($paragraph) }}</p>
                @endif
            @endforeach
        @endforeach
    </article>
</x-site>
