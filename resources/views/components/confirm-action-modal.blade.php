<x-modal name="confirm-action-modal" :title="__('messages.actions.confirm')" maxWidth="md">
    <div class="space-y-5" data-confirm-modal>
        <div>
            <h3 class="text-lg font-semibold text-slate-900" data-confirm-title></h3>
            <p class="mt-2 text-sm leading-6 text-slate-600" data-confirm-message></p>
        </div>

        <form method="POST" action="/" class="flex flex-wrap justify-end gap-3" data-confirm-form>
            @csrf
            @method('POST')
            <button type="button" class="secondary-button" data-modal-close="confirm-action-modal">
                {{ __('messages.actions.close') }}
            </button>
            <button type="submit" class="danger-button" data-confirm-submit>
                {{ __('messages.actions.confirm') }}
            </button>
        </form>
    </div>
</x-modal>
