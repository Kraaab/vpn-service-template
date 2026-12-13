<x-site landing title="VPN для компьютера и телефона" :description="__('Как работает VPN в публичных сетях Wi-Fi, какие устройства поддерживаются и что доступно в демоверсии. Загляните в личный кабинет и выберите платформу.')">
    <section class="landscape">
        <div class="wrap launch">
            <h1>{{ __(config('product.headline.0')) }}<br><span>{{ __(config('product.headline.1')) }}</span></h1>
            <p>{{ __(config('product.intro')) }}</p>
            <div class="launch-links">
                <x-cta/>
                <a class="learn" href="#how">{{ __('Как это работает') }} <x-ui.icon name="arrow-down" :size="18"/></a>
            </div>
        </div>
    </section>
    <div class="wrap">
        <x-benefits/>

        <section class="site-section walkthrough" id="how">
            <div>
                <h2>{{ __('Как это работает') }}</h2>
                <ol class="steps">
                    @foreach(config('product.steps') as [$title, $description])
                        <li><span>0{{ $loop->iteration }}</span><div><h3>{{ __($title) }}</h3><p>{{ __($description) }}</p></div></li>
                    @endforeach
                </ol>
            </div>
            <div class="device-scene" aria-hidden="true">
                <div class="phone">
                    <div class="flex items-center justify-center gap-2 font-bold">
                        <img src="{{ asset(config('brand.logo')) }}" width="24" height="24" alt="">{{ config('brand.name') }}
                    </div>
                    <div class="power"><x-ui.icon name="power" :size="42"/></div>
                    <strong>{{ __('Подключено') }}</strong>
                    <div class="location"><x-ui.icon name="globe" :size="17"/> {{ __('Автовыбор') }} <x-ui.icon name="chevron-down" :size="16" class="ml-auto"/></div>
                </div>
            </div>
        </section>

        <x-platforms/>

        <section class="site-section questions" id="faq">
            <h2>{{ __('Частые вопросы') }}</h2>
            <div>@foreach(config('product.faq') as [$question, $answer])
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
