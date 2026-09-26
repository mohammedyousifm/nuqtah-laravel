<div>
    @if ($sent)
        <div class="py-8 text-center" role="status" x-data x-init="$el.focus()" tabindex="-1">
            <span class="mx-auto grid size-16 place-items-center rounded-full bg-emerald-50 text-emerald-600 ring-8 ring-emerald-50/50"><x-icon name="check" class="size-8" /></span>
            <h3 class="mt-5 text-xl font-bold">{{ __('site.form.success_title') }}</h3>
            <p class="mx-auto mt-2 max-w-sm">{{ __('site.form.success_text') }}</p>
            <button type="button" class="btn btn-outline mt-6" wire:click="again">{{ __('site.form.again') }}</button>
        </div>
    @else
        <form wire:submit="submit" novalidate>
            <h3 class="text-xl font-bold">{{ __('site.form.title') }}</h3>
            <p class="mt-1 text-sm">{{ __('site.form.note') }}</p>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="f-name" class="field-label">{{ __('site.form.name') }} <span class="text-red-600" aria-hidden="true">*</span></label>
                    <input id="f-name" type="text" class="field" wire:model.blur="name" autocomplete="name" required maxlength="80"
                           placeholder="{{ __('site.form.name_ph') }}" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" aria-describedby="f-name-err">
                    @error('name') <p id="f-name-err" class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-phone" class="field-label">{{ __('site.form.phone') }} <span class="text-red-600" aria-hidden="true">*</span></label>
                    <input id="f-phone" type="tel" class="field rtl:text-right" dir="ltr" wire:model.blur="phone" inputmode="tel" autocomplete="tel" required maxlength="20"
                           placeholder="05X XXX XXXX" aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}" aria-describedby="f-phone-err">
                    @error('phone') <p id="f-phone-err" class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-email" class="field-label">{{ __('site.form.email') }}</label>
                    <input id="f-email" type="email" class="field rtl:text-right" dir="ltr" wire:model.blur="email" autocomplete="email" maxlength="120"
                           placeholder="name@company.com" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" aria-describedby="f-email-err">
                    @error('email') <p id="f-email-err" class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-service" class="field-label">{{ __('site.form.service') }} <span class="text-red-600" aria-hidden="true">*</span></label>
                    <select id="f-service" class="field" wire:model.live="service" required aria-invalid="{{ $errors->has('service') ? 'true' : 'false' }}" aria-describedby="f-service-err">
                        <option value="">{{ __('site.form.choose') }}</option>
                        @foreach ($this->services as $option)
                            <option value="{{ $option->slug }}">{{ $option->tr('title') }}</option>
                        @endforeach
                        <option value="consultation">{{ __('site.form.consultation') }}</option>
                        <option value="other">{{ __('site.form.other') }}</option>
                    </select>
                    @error('service') <p id="f-service-err" class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="f-message" class="field-label">{{ __('site.form.message') }} <span class="text-red-600" aria-hidden="true">*</span></label>
                    <textarea id="f-message" rows="5" class="field resize-y" wire:model.blur="message" required maxlength="2000"
                              placeholder="{{ __('site.form.message_ph') }}" aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}" aria-describedby="f-message-err"></textarea>
                    @error('message') <p id="f-message-err" class="field-error">{{ $message }}</p> @enderror
                </div>
                {{-- Honeypot --}}
                <div class="hidden" aria-hidden="true">
                    <label for="f-website">Website</label>
                    <input id="f-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <button type="submit" class="btn btn-primary btn-lg w-full sm:w-auto" wire:loading.class="is-loading" wire:loading.attr="disabled" wire:target="submit">
                    <x-icon name="send" class="flip-rtl" />
                    <span>{{ __('site.form.submit') }}</span>
                </button>
                <p class="flex items-center gap-2 text-sm"><x-icon name="shield" class="size-5 text-brand-600" /><span>{{ __('site.form.privacy') }}</span></p>
            </div>

            <div class="mt-5" role="status" aria-live="polite">
                <p class="sr-only" wire:loading wire:target="submit">{{ __('site.form.sending') }}</p>
                @error('form')
                    <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">{{ $message }}</p>
                @enderror
                @if ($errors->any() && ! $errors->has('form'))
                    <p class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ __('site.form.fix_errors') }}</p>
                @endif
            </div>
        </form>
    @endif
</div>
