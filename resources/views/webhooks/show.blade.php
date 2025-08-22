<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Webhooks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="text-right mb-3">
                        <span class="font-mono text-xs text-gray-600">{{ $webhook->unique_id }}</span>
                    </div>

                    <div class="flex flex-row justify-between pb-4 mb-4 border-b">
                        {{-- Heading --}}
                        <div class="">
                            <h2 class="text-3xl font-bold mb-2">{{ $webhook->url }}</h2>
                            <div class="text-gray-600">
                                {{ $webhook->description }}
                            </div>
                        </div>

                        {{-- Dropdown --}}
                        <x-dropdown>
                            <x-slot name="trigger">
                                <x-secondary-button>
                                    <x-icons.ellipsis class="w-4 h-4" />
                                </x-secondary-button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'update-webhook-details')"
                                    class="hover:cursor-pointer"
                                >
                                    <span class="text-primary-600 font-medium">Update details...</span>
                                </x-dropdown-link>

                                @if($webhook->is_active)
                                    <x-dropdown-link
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-webhook-deactivation')"
                                        class="hover:cursor-pointer"
                                    >
                                        <span class="text-primary-600 font-medium">Disable...</span>
                                    </x-dropdown-link>
                                @else
                                    <x-dropdown-link
                                        :href="route('webhooks.enable', $webhook)"
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-webhook-activation')"
                                        class="hover:cursor-pointer"
                                    >
                                        <span class="text-primary-600 font-medium">Enable...</span>
                                    </x-dropdown-link>
                                @endif

                                <x-dropdown-link
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-expire-secret')"
                                    class="hover:cursor-pointer"
                                >
                                    <span class="text-primary-600 font-medium">Expire secret...</span>
                                </x-dropdown-link>

                                <x-dropdown-link
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-webhook-deletion')"
                                    class="hover:cursor-pointer"
                                >
                                    <span class="text-red-600 font-medium">Delete...</span>
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <div class="flex flex-row flex-wrap divide-x">
                        {{-- Status --}}
                        <div class="flex flex-col first:pl-0 last:pr-0 px-4">
                            <div class="text-gray-600">Status</div>
                            @if($webhook->is_active)
                                <x-ui.badge color="green" class="mt-1">Enabled</x-ui.badge>
                            @else
                                <x-ui.badge color="yellow" class="mt-1">Disabled</x-ui.badge>
                            @endif
                        </div>

                        {{-- Signing secret --}}
                        <div class="flex flex-col first:pl-0 last:pr-0 px-4">
                            <div class="text-gray-600">Signing secret</div>
                            <div x-data="revealComponent">
                                <button x-show="! done" type="button" class="font-medium text-primary-600" @click="reveal">
                                    Reveal
                                </button>
                                <div x-show="done" x-text="text" class="font-mono text-xs text-gray-600"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Conversations --}}
                    <div class="mt-6" x-data="previewComponent">
                        <div class="grid sm:grid-cols-2 divide-x border-t">
                            <div class="flex flex-col">
                                @foreach($webhook->conversations as $conversation)
                                    <div class="pr-3 flex flex-row gap-2 border-b items-center h-9 hover:cursor-pointer hover:bg-blue-50" x-bind:class="{'bg-blue-50': conversation_id == {{ $conversation->id }} }"
                                    x-on:click="
                                    request_body = '{{ $conversation->getRawOriginal('request_body') }}';
                                    response_body = '{{ $conversation->getRawOriginal('response_body') }}';
                                    http_status = '{{ $conversation->http_status }}';
                                    type = '{{ $conversation->notification->type }}';
                                    http_phrase = '{{ $conversation->http_phrase }}';
                                    conversation_id = {{ $conversation->id }}
                                    ">
                                        @if(200 <= $conversation->http_status && $conversation->http_status < 300)
                                            <x-ui.badge color="green">
                                                {{ $conversation->http_status }}
                                            </x-ui.badge>
                                        @elseif($conversation->http_status)
                                            <x-ui.badge color="red">
                                                {{ $conversation->http_status }}
                                            </x-ui.badge>
                                        @else
                                            <x-ui.badge color="secondary">
                                                Failed
                                            </x-ui.badge>
                                        @endif

                                        <div class="grow">
                                            {{ $conversation->notification->type }}
                                        </div>

                                        <div class="tabular-nums text-sm">
                                            {{ $conversation->created_at }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex flex-col pl-6 pt-6">
                                {{-- Type --}}
                                <div class="text-2xl font-bold" x-show="type" x-html="type"></div>

                                <div x-show="conversation_id" class="flex flex-row gap-6 mt-6">
                                    <div>HTTP status code</div>
                                    <div>
                                        <span class="" x-html="http_status"></span>
                                        (<span x-html="http_phrase"></span>)
                                    </div>
                                </div>

                                <div class="text-lg font-semibold mt-6 mb-2" x-show="request_body">Request</div>

                                <div class="w-full overflow-x-auto bg-gray-50 p-3 rounded" x-show="request_body">
                                    <pre class="w-full text-xs"><code x-text="JSON.stringify(JSON.parse(request_body),null,2)"></code></pre>
                                </div>


                                <div class="text-lg font-semibold mt-6 mb-2" x-show="response_body">Response</div>
                                <div class="w-full overflow-x-auto bg-gray-50 p-3 rounded" x-show="response_body">
                                    <pre class="w-full text-xs"><code x-text="JSON.stringify(JSON.parse(response_body),null,2)"></code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="update-webhook-details" :show="$errors->updateDetails->isNotEmpty()" focusable>
        <form method="post" action="{{ route('webhooks.update', $webhook) }}" class="p-6">
            @csrf
            @method('patch')

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Edit webhook endpoint') }}
            </h2>

            <div class="mt-6">
                <x-input-label for="url" :value="__('Endpoint URL')" />
                <x-text-input id="url" class="block mt-1 w-full" type="text" name="url" :value="old('url', $webhook->url)" required autofocus placeholder="https://" />
                <x-input-error :messages="$errors->updateDetails->get('url')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="description" :value="__('Description')" />
                <x-textarea-input id="description" class="block mt-1 w-full" type="text" name="description" placeholder="An optional description of what this webhook endpoint is used for..." rows="3">{{ old('description', $webhook->description) }}</x-textarea-input>
                <x-input-error :messages="$errors->updateDetails->get('description')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-primary-button class="ms-3">
                    {{ __('Update endpoint') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    <x-modal name="confirm-webhook-activation" maxWidth="sm" focusable>
        <form method="post" action="{{ route('webhooks.enable', $webhook) }}" class="p-6">
            @csrf
            @method('patch')

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Enable a webhook endpoint') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('This webhook is disabled and no longer receives notifications.') }}
            </p>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-primary-button class="ms-3">
                    {{ __('Enable webhook endpoint') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>

        <x-modal name="confirm-webhook-deactivation" maxWidth="sm" focusable>
        <form method="post" action="{{ route('webhooks.disable', $webhook) }}" class="p-6">
            @csrf
            @method('patch')

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Disable a webhook endpoint') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                This webhook endpoint may be temporarily disabled so that it will not receive notifications until it is enabled again.
            </p>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ config('app.name') }} will not retry any notifications that are generated while the endpoint is disabled.
            </p>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-primary-button class="ms-3">
                    {{ __('Disable webhook endpoint') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    <x-modal name="confirm-webhook-deletion" maxWidth="sm" focusable>
        <form method="post" action="{{ route('webhooks.destroy', $webhook) }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Delete webhook') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('After deleting this endpoint no future webhook will be sent to its URL.') }}
            </p>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Delete webhook') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>

    <x-modal name="confirm-expire-secret" maxWidth="sm" focusable>
        <form method="post" action="{{ route('webhooks.expire', $webhook) }}" class="p-6">
            @csrf

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Expire signing secret') }}
            </h2>

            <div class="flex flex-row justify-between gap-4 items-center py-6">
                <span class="font-medium">Expire</span>
                <select class="border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 outline-none">
                <option selected disabled>Immediately</option>
            </select>
            </div>


            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('After it expires, signatures will no longer be generated with the old secret.') }}
            </p>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Expire secret') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>

    <script>
        function previewComponent() {
            return {
                conversation_id: null,
                http_status: null,
                http_phrase: null,
                response_body: null,
                request_body: null,
                type: null
            }
        }

        function revealComponent() {
            return {
                text: '',
                done: false,
                async reveal() {
                    try {
                        let response = await fetch('{{ route('webhooks.reveal', $webhook) }}');
                        let data = await response.json();
                        this.text = data.secret_key;
                        this.done = true;
                    } catch (error) {
                        console.error('Error fetching webhook:', error);
                    }
                }
            }
        }
    </script>
</x-app-layout>
