<x-site :title="__('Скачать для :platform', ['platform' => $name])">
    <div class="wrap downloads">
        <a class="learn" href="{{ route('home') }}#devices"><x-ui.icon name="arrow-left" :size="17"/> {{ __('На главную') }}</a>
        <section class="download-hero">
            <x-platform-icon :platform="$platform"/>
            <h1>{{ __(':brand для :platform', ['brand' => config('brand.name'), 'platform' => $name]) }}</h1>
            <p>{{ __('Это демоверсия. Кнопка скачает текстовый файл с названием платформы. Установщик пока недоступен.') }}</p>
            <a class="btn btn-primary" href="{{ route('download.file', $platform) }}" download>
                <x-ui.icon name="download" :size="20"/>{{ __('Скачать для :platform', ['platform' => $name]) }} · .txt
            </a>
        </section>
        <x-platforms :selected="$platform"/>
    </div>
</x-site>
