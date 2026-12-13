<x-site landing>
    <section class="landscape">
        <div class="wrap launch">
            <h1>{{ config('product.headline.0') }}<br><span>{{ config('product.headline.1') }}</span></h1>
            <p>{{ config('product.intro') }}</p>
            <div class="launch-links">
                <x-cta/>
                <a class="learn" href="#how">Как это работает <x-ui.icon name="arrow-down" :size="18"/></a>
            </div>
        </div>
    </section>
    <div class="wrap">
        <section id="benefits" aria-label="Преимущества" class="benefits">
            @foreach(config('product.benefits') as [$icon, $title, $description])
                <article>
                    <div class="tile-icon"><x-ui.icon :name="$icon" :size="26"/></div>
                    <h2>{{ $title }}</h2>
                    <p>{{ $description }}</p>
                </article>
            @endforeach
        </section>

        <section class="site-section walkthrough" id="how">
            <div>
                <h2>Как это работает</h2>
                <ol class="steps">
                    @foreach(config('product.steps') as [$title, $description])
                        <li><span>0{{ $loop->iteration }}</span><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div></li>
                    @endforeach
                </ol>
            </div>
            <div class="device-scene" aria-hidden="true">
                <div class="phone">
                    <div class="flex items-center justify-center gap-2 font-bold">
                        <img src="{{ asset(config('brand.logo')) }}" width="24" height="24" alt="">{{ config('brand.name') }}
                    </div>
                    <div class="power"><x-ui.icon name="power" :size="42"/></div>
                    <strong>Подключено</strong>
                    <div class="location"><x-ui.icon name="globe" :size="17"/> Автовыбор <x-ui.icon name="chevron-down" :size="16" class="ml-auto"/></div>
                </div>
            </div>
        </section>

        <section class="platforms" id="devices">
            <h2>На ваших устройствах</h2>
            <ul>@foreach(config('product.platforms') as [$icon, $label])
                <li><x-ui.icon :name="$icon" :size="25"/>{{ $label }}</li>
            @endforeach</ul>
        </section>

        <section class="site-section questions" id="faq">
            <h2>Частые вопросы</h2>
            <div>@foreach(config('product.faq') as [$question, $answer])
                <x-ui.accordion :title="$question">{{ $answer }}</x-ui.accordion>
            @endforeach</div>
        </section>

        <section class="closing">
            <div><h2>Попробуйте {{ config('brand.name') }}</h2>
                <p>Создайте аккаунт и изучите демоверсию кабинета.</p>
            </div>
            <x-cta/>
        </section>
    </div>
</x-site>
