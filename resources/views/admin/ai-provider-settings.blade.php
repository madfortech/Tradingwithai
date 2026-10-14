<x-app-layout>
    
    @include('sidebar.side')

    <flux:main>
        <flux:heading size="xl" level="1">
            AI Provider Settings
        </flux:heading>

        <flux:separator variant="subtle" class="my-6" />

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Form -->
        <div>
            <flux:heading size="lg">
                Provider Configuration
            </flux:heading>

            <flux:text class="mt-1">
                Configure the AI provider used by TradeWithAI.
            </flux:text>

            <form
                method="POST"
                action="{{ route('admin.ai-provider-settings.update') }}"
                class="mt-6 space-y-6"
            >
                @csrf
                @method('PUT')

                <!-- Api -->
                <flux:field>
                    <flux:label>Provider API Key</flux:label>

                    <flux:input
                        type="password"
                        name="api_key"
                        value="{{ old('api_key') }}"
                        placeholder="Enter Provider API Key"
                    />

                    <flux:error name="api_key" />
                </flux:field>

                <!-- Provider  -->
                <flux:field>
                    <flux:label>Provider</flux:label>

                    <select name="provider" class="w-full rounded-lg border px-3 py-2">
                        @foreach([
                            'openai' => 'OpenAI',
                            'anthropic' => 'Anthropic',
                            'groq' => 'Groq',
                            'openrouter' => 'OpenRouter',
                            'nvidia' => 'NVIDIA',
                        ] as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(old('provider', strtolower($setting?->provider ?? 'provider')) === $value)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <flux:error name="provider" />
                </flux:field>

                <!-- Model -->
                <flux:field>
                    <flux:label>Model</flux:label>

                    <flux:input
                        name="model"
                        value="{{ old('model', $setting?->model ?? 'inclusionai/ling-3.0-flash-vl:free') }}"
                    />

                    <flux:error name="model" />
                </flux:field>

                <!-- Temperature -->
                <flux:field>
                    <flux:label>Temperature</flux:label>

                    <flux:input
                        type="number"
                        name="temperature"
                        min="0"
                        max="2"
                        step="0.01"
                        value="{{ old('temperature', $setting?->temperature ?? '0.20') }}"
                    />

                    <flux:error name="temperature" />
                </flux:field>

                <!-- Max Tokens -->
                <flux:field>
                    <flux:label>Max Tokens</flux:label>

                    <flux:input
                        type="number"
                        name="max_tokens"
                        min="1"
                        value="{{ old('max_tokens', $setting?->max_tokens ?? 2000) }}"
                    />

                    <flux:error name="max_tokens" />
                </flux:field>

                <!-- Status -->
                <flux:field>
                    <flux:label>AI Provider Status</flux:label>

                    <flux:checkbox
                        name="is_active"
                        value="1"
                        :checked="old('is_active', $setting?->is_active ?? true)"
                        label="Enable AI Provider"
                    />

                    <flux:error name="is_active" />
                </flux:field>

                <!-- Success -->
                @if (session('success'))
                    <flux:text class="text-green-600">
                        {{ session('success') }}
                    </flux:text>
                @endif

                <!-- Save -->
                <div>
                    <flux:button type="submit" variant="primary">
                        Save Settings
                    </flux:button>
                </div>
            </form>
        </div>


        <!--  RIGHT: Current Saved Model Details -->
        <div>
            <flux:heading size="lg">
                Current AI Model
            </flux:heading>

            <flux:text class="mt-1">
                Currently saved configuration used by the system.
            </flux:text>

            <div class="mt-6 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6 space-y-5">

                <!-- Provider -->
                <div>
                    <flux:text class="text-sm">
                        Provider
                    </flux:text>

                    <flux:heading size="sm" class="mt-1">
                        {{ $setting?->provider ?? 'Not configured' }}
                    </flux:heading>
                </div>

                <!-- Model -->
                <div>
                    <flux:text class="text-sm">
                        Model
                    </flux:text>

                    <flux:text class="mt-1 font-mono break-all">
                        {{ $setting?->model ?? 'Not configured' }}
                    </flux:text>
                </div>

                <!-- Temperature -->
                <div>
                    <flux:text class="text-sm">
                        Temperature
                    </flux:text>

                    <flux:text class="mt-1">
                        {{ $setting?->temperature ?? 'Not configured' }}
                    </flux:text>
                </div>

                <!-- Max Tokens  -->
                <div>
                    <flux:text class="text-sm">
                        Max Tokens
                    </flux:text>

                    <flux:text class="mt-1">
                        {{ $setting?->max_tokens ?? 'Not configured' }}
                    </flux:text>
                </div>

                <!-- Status -->
                <div>
                    <flux:text class="text-sm">
                        Status
                    </flux:text>

                    @if ($setting?->is_active)
                        <flux:badge color="green" class="mt-1">
                            Active
                        </flux:badge>
                    @else
                        <flux:badge color="red" class="mt-1">
                            Inactive
                        </flux:badge>
                    @endif
                </div>

                <!-- Last Updated -->
                <div>
                    <flux:text class="text-sm">
                        Last Updated
                    </flux:text>

                    <flux:text class="mt-1">
                        {{ $setting?->updated_at?->format('d M Y, h:i A') ?? 'Not configured' }}
                    </flux:text>
                </div>

            </div>
       

        </div>
    </flux:main>
  
</x-app-layout>
