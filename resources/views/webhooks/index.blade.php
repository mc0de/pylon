<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Webhooks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-row mb-6 justify-between">
                        <h2 class="text-xl font-bold">Hosted endpoints</h2>
                        <x-secondary-button tag='a' href="{{ route('webhooks.create') }}" >
                            <x-icons.plus class="w-5 h-5" />
                            <span>Add endpoint</span>
                        </x-secondary-button>
                    </div>

                    <table class="table table-auto w-full">
                        <thead>
                            <tr class="border-t">
                                <th class="text-left uppercase text-xs font-semibold">url</th>
                                <th class="text-right uppercase text-xs font-semibold">error rate</th>
                                <th class="text-right uppercase text-xs font-semibold">status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($webhooks as $webhook)
                                <tr class="hover:bg-blue-50">
                                    <td>
                                        <a class="unstyled-table-link" href="{{ route('webhooks.show', $webhook) }}">
                                        <div @class([
                                            'inline-flex gap-2 items-center',
                                            'text-sail-blue-cyan' => !$webhook->is_active
                                            ])>
                                            <div class="">
                                                <x-icons.globe class="w-4 h-4" />
                                            </div>
                                            <span class="text-sm font-medium">{{ $webhook->url }}</span>
                                        </div>
                                        </a>
                                    </td>
                                    <td class="text-right">
                                        <a class="unstyled-table-link justify-end" href="{{ route('webhooks.show', $webhook) }}">
                                            @if($webhook->total_conversations)
                                            {{ round(($webhook->failed_conversations / $webhook->total_conversations) * 100) }}%
                                            @endif
                                        </a>
                                    </td>
                                    <td class="text-right">
                                        <a class="unstyled-table-link justify-end" href="{{ route('webhooks.show', $webhook) }}">
                                        <div class="flex align-middle">
                                            @if($webhook->is_active)
                                                <x-ui.badge color="green">Active</x-ui.badge>
                                            @else
                                                <x-ui.badge>Disabled</x-ui.badge>
                                            @endif
                                        </div>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">No entries.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $webhooks->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
