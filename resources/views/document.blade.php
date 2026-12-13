<x-site :title="$document['title']">
    <article class="wrap reading">
        <a class="learn" href="{{ route('home') }}"><x-ui.icon name="arrow-left" :size="17"/> На главную</a>
        <h1>{{ $document['title'] }}</h1>
        <p>Обновлено {{ $document['updated'] }}</p>
        <aside>Пример документа для шаблона. Текст требует доработки перед публикацией.</aside>
        @foreach($document['sections'] as $heading => $paragraphs)
            <h2>{{ $heading }}</h2>
            @foreach($paragraphs as $paragraph)
                @if(is_array($paragraph))
                    <ul>@foreach($paragraph as $item)<li>{{ $item }}</li>@endforeach</ul>
                @else
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
        @endforeach
    </article>
</x-site>
