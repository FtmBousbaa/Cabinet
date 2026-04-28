@props([
    'name',
    'title',
    'show' => false,
    'maxWidth' => '2xl',
])

@php
    $maxWidthClass = [
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
    ][$maxWidth] ?? 'max-w-2xl';
@endphp

<div
    data-modal="{{ $name }}"
    data-auto-open="{{ $show ? 'true' : 'false' }}"
    class="{{ $show ? 'flex' : 'hidden' }} modal-shell"
>
    <div class="modal-backdrop" data-modal-close="{{ $name }}"></div>

    <div class="modal-container {{ $maxWidthClass }}">
        <div class="modal-panel">
            <div class="flex items-center justify-between border-b border-slate-200/70 px-6 py-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $title }}</h2>
                </div>

                <button type="button" class="icon-button" data-modal-close="{{ $name }}" aria-label="{{ __('messages.actions.close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="px-6 py-6">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
