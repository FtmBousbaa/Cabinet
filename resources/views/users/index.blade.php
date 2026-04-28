<x-layouts.app :title="__('messages.users.title')">
    <div class="space-y-6">
        <section class="glass-panel px-6 py-6 sm:px-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <p class="section-kicker">{{ __('messages.nav.users') }}</p>
                    <h2 class="page-title">{{ __('messages.users.title') }}</h2>
                    <p class="page-subtitle">{{ __('messages.users.subtitle') }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="count-pill">
                        {{ trans_choice('messages.users.count', $users->count(), ['count' => $users->count()]) }}
                    </span>

                    <button type="button" class="primary-button" data-modal-open="create-user-modal">
                        <x-icon name="plus" />
                        {{ __('messages.users.create_title') }}
                    </button>
                </div>
            </div>
        </section>

        <x-flash />

        @error('user')
            <div class="rounded-[22px] border border-rose-200/80 bg-rose-50/90 px-4 py-3 text-sm text-rose-700">
                {{ $message }}
            </div>
        @enderror

        <section class="glass-panel px-6 py-6">
            <form method="GET" action="{{ route('users.index') }}" class="filter-toolbar">
                <div class="filter-toolbar__search">
                    <label for="search" class="form-label">{{ __('messages.users.search_label') }}</label>
                    <div class="input-with-icon">
                        <span class="input-with-icon__icon">
                            <x-icon name="search" />
                        </span>
                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="{{ __('messages.users.search_placeholder') }}"
                            class="input-shell input-shell--with-icon"
                        />
                    </div>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="secondary-button w-full justify-center">
                        <x-icon name="search" />
                        {{ __('messages.users.search_action') }}
                    </button>
                </div>
            </form>
        </section>

        <section class="glass-panel px-6 py-6">
            <div class="table-scroll">
                <table class="table-shell">
                    <thead>
                        <tr>
                            <th>{{ __('messages.auth.fields.name') }}</th>
                            <th>{{ __('messages.auth.fields.email') }}</th>
                            <th>{{ __('messages.users.fields.role') }}</th>
                            <th>{{ __('messages.actions.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="status-pill" data-status="confirmed">{{ __('messages.roles.'.$user->role) }}</span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a
                                            href="{{ route('users.edit', $user) }}"
                                            class="table-icon-button"
                                            title="{{ __('messages.actions.edit') }}"
                                            aria-label="{{ __('messages.actions.edit') }}"
                                        >
                                            <x-icon name="edit" />
                                        </a>

                                        @if (auth()->id() !== $user->id)
                                            <button
                                                type="button"
                                                class="table-icon-button table-icon-button--danger"
                                                data-confirm-action="{{ route('users.destroy', $user) }}"
                                                data-confirm-method="DELETE"
                                                data-confirm-title="{{ __('messages.users.confirm_delete_title') }}"
                                                data-confirm-message="{{ __('messages.users.confirm_delete_message', ['name' => $user->name]) }}"
                                                data-confirm-submit-label="{{ __('messages.actions.delete') }}"
                                                title="{{ __('messages.actions.delete') }}"
                                                aria-label="{{ __('messages.actions.delete') }}"
                                            >
                                                <x-icon name="trash" />
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        {{ __('messages.users.empty') }}
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <x-modal
        name="create-user-modal"
        :title="__('messages.users.create_title')"
        :show="$errors->any() && old('_form') === 'create-user'"
    >
        <div class="space-y-5">
            @if ($errors->any() && old('_form') === 'create-user')
                <div class="rounded-[22px] border border-rose-200/80 bg-rose-50/90 px-4 py-3 text-sm text-rose-700">
                    {{ __('messages.validation.fix_errors') }}
                </div>
            @endif

            <form method="POST" action="{{ route('users.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="_form" value="create-user" />

                @include('users.partials.form-fields', ['editingUser' => null])

                <div class="flex justify-end">
                    <button type="submit" class="primary-button">
                        <x-icon name="plus" />
                        {{ __('messages.users.create_action') }}
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-confirm-action-modal />
</x-layouts.app>
