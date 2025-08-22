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
                    <div class="flex flex-col mb-6">
                        <h2 class="text-3xl font-bold mb-4">Listen to {{ config('app.name') }} events</h2>
                        <div class="text-gray-600">
                            Set up your webhook endpoint to receive live events from {{ config('app.name') }}.
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 grid-cols-1">
                        <form method="POST" action="{{ route('webhooks.store') }}">
                            @csrf
                            {{-- URL --}}
                            <div>
                                <x-input-label for="url" :value="__('URL')" />
                                <x-text-input id="url" class="block mt-1 w-full" type="text" name="url" :value="old('url')" required autofocus placeholder="https://" />
                                <x-input-error :messages="$errors->get('url')" class="mt-2" />
                            </div>

                            {{-- Description --}}
                            <div class="mt-4">
                                <x-input-label for="description" :value="__('Description')" />
                                <x-textarea-input id="description" class="block mt-1 w-full" type="text" name="description" placeholder="An optional description of what this webhook endpoint is used for..." rows="3">{{ old('description') }}</x-textarea-input>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            <div class="flex flex-row justify-start mt-6 gap-2">
                                <x-primary-button>
                                    <span>Add endpoint</span>
                                </x-primary-button>
                                <x-secondary-button tag='a' href="{{ route('webhooks.index') }}" >
                                    <span>Cancel</span>
                                </x-secondary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
