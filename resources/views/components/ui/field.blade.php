@props(['label', 'type' => 'text', 'icon' => null, 'error' => null])
<div x-data="{ visible: false }" @reset.window="if ($el.closest('form') === $event.target) visible = false" x-id="['field','error']" class="field">
    <label :for="$id('field')">{{ __($label) }}</label>
    <div class="input-shell">
        @if($icon)<x-ui.icon :name="$icon" :size="18"/>@endif
        <input :id="$id('field')" type="{{ $type }}" {{ $attributes }}
            @if($error) :aria-invalid="!!({{ $error }})" :aria-describedby="$id('error')" @endif
            @if($type === 'password') :type="visible ? 'text' : 'password'" @endif>
        @if($type === 'password')
            <button type="button" class="icon-btn" @click="visible = !visible"
                    :aria-label="visible ? @js(__('Скрыть пароль')) : @js(__('Показать пароль'))">
                <span x-show="!visible"><x-ui.icon name="eye" :size="18"/></span>
                <span x-show="visible"><x-ui.icon name="eye-off" :size="18"/></span>
            </button>
        @endif
    </div>
    @if($error)<small role="alert" :id="$id('error')" x-show="{{ $error }}" x-text="{{ $error }}"></small>@endif
</div>
