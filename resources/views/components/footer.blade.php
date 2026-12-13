<footer class="foot">
    <div class="wrap">
        <x-brand/>
        <nav aria-label="{{ __('Документы') }}">
            @foreach(config('documents') as $slug => $document)
                <a href="{{ route('documents.'.$slug) }}">{{ __($document['title']) }}</a>
            @endforeach
        </nav>
        <small>© {{ now()->year }} {{ config('brand.name') }}</small>
    </div>
</footer>
