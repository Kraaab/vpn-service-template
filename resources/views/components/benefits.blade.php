<section class="stories" id="benefits" aria-label="{{ __('Преимущества') }}" x-data="{ active: 0 }">
    <div class="scenes">
        @foreach(config('product.benefits') as [$scene])
            <img src="{{ asset('scene-'.$scene.'.webp') }}" alt="" @if(!$loop->first) loading="lazy" @endif
                 :data-current="active === {{ $loop->index }}" @if($loop->first) data-current="true" @endif>
        @endforeach
    </div>
    <div class="story-controls">
        @foreach(config('product.benefits') as [$scene, $label])
            <button type="button" @click="active = {{ $loop->index }}"
                    :aria-pressed="active === {{ $loop->index }}">{{ __($label) }}</button>
        @endforeach
    </div>
    <div class="story-text" aria-live="polite">
        @foreach(config('product.benefits') as [$scene, $label, $title, $description])
            <div :aria-hidden="active !== {{ $loop->index }}" @if(!$loop->first) aria-hidden="true" @endif>
                <h2>{{ __($title) }}</h2>
                <p>{{ __($description) }}</p>
            </div>
        @endforeach
    </div>
</section>
