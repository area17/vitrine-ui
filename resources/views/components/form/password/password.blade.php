<x-vui-form-field data-behavior="PasswordInput"
                  type="password"
                  :label="$label ?? ''"
                  :error="$error ?? null"
                  :hint="$hint ?? null"
                  :note="$note ?? null"
                  :id="$id ? $id : $name"
                  :name="$name ?? null"
                  :value="$value ?? null"
                  :placeholder="$placeholder ?? null"
                  :pattern="$pattern ?? null"
                  :autocomplete="$autocomplete ?? null"
                  :form="$form ?? null"
                  :list="$list ?? null"
                  :max="$max ?? null"
                  :maxlength="$maxlength ?? null"
                  :min="$min ?? null"
                  :minlength="$minlength ?? null"
                  :step="$step ?? null"
                  :autofocus="$autofocus ?? false"
                  :disabled="$disabled ?? false"
                  :multiple="$multiple ?? false"
                  :readonly="$readonly ?? false"
                  :required="$required ?? false"
                  :with-icon-right="true">
    <button class="{{ $ui('input-password', 'base') }}"
            data-PasswordInput-toggle
            type="button">
        <x-vui-icon class="{{ $ui('input-password', 'icon') }}"
                    name="{{ $ui('input-password', 'icon-hide') }}"
                    data-PasswordInput-iconhidden />
        <x-vui-icon class="{{ $ui('input-password', 'icon') }}"
                    name="{{ $ui('input-password', 'icon-show') }}"
                    data-PasswordInput-iconshown
                    style="display: none;" />
        <span class="sr-only">{{ __('vitrine-ui::fe.form.toggle_password_visibility') }}</span>
    </button>
</x-vui-form-field>
