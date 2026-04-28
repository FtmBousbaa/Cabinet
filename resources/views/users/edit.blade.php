<x-layouts.app :title="__('messages.users.edit_title')">
    <div class="space-y-6">
        <section class="glass-panel px-6 py-6 sm:px-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="section-kicker">{{ __('messages.nav.users') }}</p>
                    <h2 class="page-title">{{ __('messages.users.edit_title') }}</h2>
                    <p class="page-subtitle">{{ __('messages.users.edit_subtitle') }}</p>
                </div>

                <a href="{{ route('users.index') }}" class="secondary-button">
                    <x-icon name="back" />
                    {{ __('messages.actions.back') }}
                </a>
            </div>
        </section>

        <x-flash />

        <section class="glass-panel px-6 py-6">
            <form method="POST" action="{{ route('users.update', $editedUser) }}" class="space-y-6">
                @csrf
                @method('PUT')

                @include('users.partials.form-fields', ['editingUser' => $editedUser])

                <div class="flex justify-end">
                    <button type="submit" class="primary-button">
                        <x-icon name="edit" />
                        {{ __('messages.users.update_action') }}
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-layouts.app>
