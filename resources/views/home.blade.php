@php
    $platform = $platform ?? null;
    $download = $platform ? config('downloads.'.$platform) : null;
    $title = $download ? __('Версия для :platform', ['platform' => $download['name']]) : __('VPN для компьютера и телефона');
    $description = $download
        ? __('Демонстрационная загрузка для :platform. Проверьте выбор платформы, скачайте тестовый файл .txt и узнайте, где его найти на устройстве.', ['platform' => $download['name']])
        : __('Как работает VPN в публичных сетях Wi-Fi, какие устройства поддерживаются и что доступно в демоверсии. Загляните в личный кабинет и выберите платформу.');
    $questions = $download
        ? [[$download['question'], $download['answer']], ...config('product.download_faq')]
        : config('product.faq');
@endphp
<x-site :landing="!$download" :title="$title" :description="$description">
    @if($download)
        <x-download-intro :platform="$platform" :name="$download['name']"/>
    @else
        <x-product-intro/>
    @endif
    <div class="wrap">
        <x-platforms :selected="$platform"/>

        <section class="site-section questions" id="faq">
            <h2>{{ __('Частые вопросы') }}</h2>
            <div>@foreach($questions as [$question, $answer])
                <x-ui.accordion :title="__($question)">{{ __($answer) }}</x-ui.accordion>
            @endforeach</div>
        </section>

        <section class="closing">
            <div><h2>{{ __('Попробуйте') }} {{ config('brand.name') }}</h2>
                <p>{{ __('Создайте аккаунт и изучите демоверсию кабинета.') }}</p>
            </div>
            <x-cta/>
        </section>
    </div>
</x-site>
