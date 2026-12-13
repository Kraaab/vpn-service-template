<footer class="foot">
    <div class="wrap">
        <x-brand/>
        <nav aria-label="Документы">
            @foreach(config('documents') as $slug => $document)
                <a href="{{ route('documents.'.$slug) }}">{{ $document['title'] }}</a>
            @endforeach
        </nav>
        <small>© {{ now()->year }} {{ config('brand.name') }}</small>
    </div>
</footer>
