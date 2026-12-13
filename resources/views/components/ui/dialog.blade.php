<dialog {{ $attributes->class('modal') }} @click.self="$el.close()">
    <div>
        <button type="button" class="dismiss icon-btn" aria-label="{{ __('Закрыть') }}" @click="$el.closest('dialog').close()"><x-ui.icon name="x"/></button>
        {{ $slot }}
    </div>
</dialog>
