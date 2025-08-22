@php
    // Helper function to generate sort links
    function getSortLink($column, $currentSortBy, $currentSortDirection) {
        $newDirection = ($currentSortBy === $column && $currentSortDirection === 'asc') ? 'desc' : 'asc';
        $query = request()->query();
        $query['sortBy'] = $column;
        $query['sortDirection'] = $newDirection;
        return request()->url() . '?' . http_build_query($query);
    }

    function getSortIcon($column, $currentSortBy, $currentSortDirection) {
        if ($currentSortBy !== $column) {
            return '<svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>';
        }

        if ($currentSortDirection === 'asc') {
            return '<svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>';
        } else {
            return '<svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>';
        }
    }

    $currentSortBy = request('sortBy', 'created_at');
    $currentSortDirection = request('sortDirection', 'desc');
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('API Tokens') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-row mb-6 justify-between">
                        <h2 class="text-xl font-bold">API tokens</h2>
                        <x-secondary-button x-data=""  x-on:click.prevent="$dispatch('open-modal', 'create-token')">
                            <x-icons.plus class="w-5 h-5" />
                            <span>Create token</span>
                        </x-secondary-button>
                    </div>

                    <table class="table table-auto w-full">
                        <thead>
                            <tr class="border-t">
                                <th class="text-left uppercase text-xs font-semibold">
                                    <a href="{{ getSortLink('id', $currentSortBy, $currentSortDirection) }}" class="flex items-center gap-1 hover:text-gray-600 transition-colors">
                                        ID
                                        {!! getSortIcon('id', $currentSortBy, $currentSortDirection) !!}
                                    </a>
                                </th>
                                <th class="text-left uppercase text-xs font-semibold">
                                    <a href="{{ getSortLink('name', $currentSortBy, $currentSortDirection) }}" class="flex items-center gap-1 hover:text-gray-600 transition-colors">
                                        Name
                                        {!! getSortIcon('name', $currentSortBy, $currentSortDirection) !!}
                                    </a>
                                </th>
                                <th class="text-right uppercase text-xs font-semibold">
                                    <a href="{{ getSortLink('last_used_at', $currentSortBy, $currentSortDirection) }}" class="flex items-center justify-end gap-1 hover:text-gray-600 transition-colors">
                                        Last Used
                                        {!! getSortIcon('last_used_at', $currentSortBy, $currentSortDirection) !!}
                                    </a>
                                </th>
                                <th class="text-right uppercase text-xs font-semibold">
                                    <a href="{{ getSortLink('created_at', $currentSortBy, $currentSortDirection) }}" class="flex items-center justify-end gap-1 hover:text-gray-600 transition-colors">
                                        Created At
                                        {!! getSortIcon('created_at', $currentSortBy, $currentSortDirection) !!}
                                    </a>
                                </th>
                                <th class="text-right uppercase text-xs font-semibold">Owner</th>
                                <th class="text-right uppercase text-xs font-semibold"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tokens as $token)
                                <tr class="">
                                    <td>{{ $token->id }}</td>
                                    <td>{{ $token->name }}</td>
                                    <td class="text-right tabular-nums">{{ $token->last_used_at ?? '-' }}</td>
                                    <td class="text-right tabular-nums">{{ $token->created_at }}</td>
                                    <td class="text-right"><x-ui.badge>{{ $token->tokenable->owner->label }}</x-ui.badge></td>
                                    <td class="text-right">
                                        {{-- Dropdown --}}
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <x-secondary-button class="border-0 !shadow-none">
                                                    <x-icons.ellipsis class="w-4 h-4" />
                                                </x-secondary-button>
                                            </x-slot>

                                            <x-slot name="content">
                                                <x-dropdown-link
                                                    x-data=""
                                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-token-deletion');$dispatch('deletable', {{$token->id}})"
                                                    class="hover:cursor-pointer"
                                                >
                                                    <span class="text-red-600 font-medium">Delete token...</span>
                                                </x-dropdown-link>
                                            </x-slot>
                                        </x-dropdown>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No entries.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $tokens->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="create-token" :show="$errors->isNotEmpty()" focusable>
        <form method="post" action="{{ route('tokens.store') }}" class="p-6">
            @csrf

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Create API token') }}
            </h2>

            <div class="mt-6">
                <x-input-label for="name" :value="__('Token name')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="off" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-primary-button class="ms-3">
                    {{ __('Create') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    @if(session('access_token_created'))
        <x-modal name="show-token" :show="true" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('New API token') }}
                </h2>

                <div class="py-6">
                    <div class="flex flex-row gap-3 rounded-lg">
                        <div class="w-10 h-10 shrink-0 flex flex-col items-center mt-1 justify-center rounded-full bg-yellow-100 text-yellow-700">
                            <x-icons.exclamation-triangle class="w-6 h-6" />
                        </div>

                        <div><p>Here is your new API access token.</p><p class="mt-2">This is the only time it will be shown so don't lose it! You may now use this token to make API requests.</p></div>
                    </div>
                </div>


                <div>
                    <x-text-input class="block mt-1 w-full bg-gray-100 cursor-text" type="text" :value="session('access_token_created')" disabled autofocus autocomplete="off" />
                </div>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Close') }}
                    </x-secondary-button>
                </div>
            </div>
        </x-modal>
    @endif

    <x-modal name="confirm-token-deletion" maxWidth="sm" focusable>
        <form
            method="post"
            x-data = "{action: ''}"
            x-bind:action="action"
            @deletable.window="action = '/tokens/' + $event.detail"
            class="p-6"
        >
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Delete API token') }}
            </h2>

            <p class="my-6 text-sm text-gray-600 dark:text-gray-400">
                {{ __('You will be unable to perform any more actions with this token.') }}
            </p>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Delete token') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
