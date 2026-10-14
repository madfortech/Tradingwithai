<x-app-layout>

    @include('sidebar.side')

    {{-- Mobile Header --}}
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle
            class="lg:hidden"
            icon="bars-2"
            inset="left"
        />

        <flux:spacer />

        <flux:dropdown position="top" alignt="start">
            <flux:profile name="{{ Auth::user()->name }}" />

            <flux:menu>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <flux:menu.item
                        icon="arrow-right-start-on-rectangle"
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>


    <flux:main>

        {{-- Page Header --}}
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">

            <div>
                <flux:heading size="xl" level="1">
                    Scalping Analysis
                </flux:heading>

                <flux:text class="mt-1">
                    Support, resistance and SL movement history
                </flux:text>
            </div>

            <flux:text>
                {{ $scalpings->total() }} records
            </flux:text>

        </div>

        <flux:separator variant="subtle" class="my-6" />


        {{-- =========================================================
            FILTERS
        ========================================================= --}}

        <div class="mb-6 rounded-xl border border-zinc-200 bg-white p-4 shadow-sm">

            <div class="mb-3 flex items-center justify-between gap-3">

                <div>
                    <div class="text-sm font-extrabold text-zinc-900">
                        Filters
                    </div>

                    <div class="mt-0.5 text-xs font-medium text-zinc-500">
                        Filter scalping records by market and option type
                    </div>
                </div>

            </div>


            <form
                method="GET"
                action="{{ route('scalping.index') }}"
                class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto_auto]"
            >

                {{-- MARKET --}}

                <div>

                    <label
                        class="mb-1.5 block text-xs font-bold text-zinc-600"
                    >
                        Market
                    </label>

                    <flux:select name="market">

                        <flux:select.option value="">
                            All Markets
                        </flux:select.option>

                        <flux:select.option
                            value="NIFTY"
                            :selected="request('market') === 'NIFTY'"
                        >
                            NIFTY
                        </flux:select.option>

                        <flux:select.option
                            value="SENSEX"
                            :selected="request('market') === 'SENSEX'"
                        >
                            SENSEX
                        </flux:select.option>

                    </flux:select>

                </div>


                {{-- OPTION TYPE --}}

                <div>

                    <label
                        class="mb-1.5 block text-xs font-bold text-zinc-600"
                    >
                        Option
                    </label>

                    <flux:select name="option_type">

                        <flux:select.option value="">
                            All CE / PE
                        </flux:select.option>

                        <flux:select.option
                            value="CE"
                            :selected="request('option_type') === 'CE'"
                        >
                            CE
                        </flux:select.option>

                        <flux:select.option
                            value="PE"
                            :selected="request('option_type') === 'PE'"
                        >
                            PE
                        </flux:select.option>

                    </flux:select>

                </div>


                {{-- FILTER --}}

                <div class="flex items-end">

                    <flux:button
                        type="submit"
                        variant="primary"
                        class="w-full"
                    >
                        Filter
                    </flux:button>

                </div>


                {{-- RESET --}}

                <div class="flex items-end">

                    <flux:button
                        type="button"
                        variant="ghost"
                        :href="route('scalping.index')"
                        class="w-full"
                    >
                        Reset
                    </flux:button>

                </div>

            </form>

        </div>




        {{-- Compact Stats --}}
        <div class="mb-5 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">

            <div>
                <span class="text-zinc-500">Total:&nbsp;</span>
                <span class="font-semibold">
                    {{ $scalpings->total() }}
                </span>
            </div>

            <div>
                <span class="text-zinc-500">SL Hit:&nbsp;</span>
                <span class="font-semibold text-red-500">
                    {{ $slHitCount ?? 0 }}
                    ({{ number_format($slHitRatio ?? 0, 2) }}%)
                </span>
            </div>

            <div>
                <span class="text-zinc-500">Resistance Break:&nbsp;</span>
                <span class="font-semibold text-green-500">
                    {{ $resistanceBreakCount ?? 0 }}
                </span>
            </div>

        </div>


        {{-- Table --}}
        <div class="overflow-x-auto">

            <flux:table>

                <flux:table.columns>

                    <flux:table.column>
                        Market
                    </flux:table.column>

                    <flux:table.column>
                        Strike
                    </flux:table.column>

                    <flux:table.column>
                        Type
                    </flux:table.column>

                    <flux:table.column>
                        Timeframe
                    </flux:table.column>

                    <flux:table.column>
                        Support
                    </flux:table.column>

                    <flux:table.column>
                        SL
                    </flux:table.column>

                    <flux:table.column>
                        Resistance
                    </flux:table.column>

                    <flux:table.column>
                        SL Status
                    </flux:table.column>

                    <flux:table.column>
                        Resistance Break
                    </flux:table.column>

                    <flux:table.column>
                        Created At
                    </flux:table.column>

                </flux:table.columns>


                <flux:table.rows>

                    @forelse($scalpings as $scalping)

                        <flux:table.row>

                            {{-- Market --}}
                            <flux:table.cell>
                                <span class="font-semibold">
                                    {{ $scalping->market }}
                                </span>
                            </flux:table.cell>


                            {{-- Strike --}}
                            <flux:table.cell>
                                {{ number_format($scalping->strike) }}
                            </flux:table.cell>


                            {{-- Type --}}
                            <flux:table.cell>

                                @if($scalping->option_type === 'CE')

                                    <flux:badge color="green">
                                        CE
                                    </flux:badge>

                                @else

                                    <flux:badge color="red">
                                        PE
                                    </flux:badge>

                                @endif

                            </flux:table.cell>


                            {{-- Timeframe --}}
                            <flux:table.cell>
                                {{ $scalping->timeframe }}
                            </flux:table.cell>


                            {{-- Support --}}
                            <flux:table.cell>
                                @if($scalping->support !== null)
                                    {{ number_format((float) $scalping->support, 2) }}
                                @else
                                    <span class="text-zinc-500">--</span>
                                @endif
                            </flux:table.cell>


                            {{-- SL --}}
                            <flux:table.cell>

                                @if($scalping->sl !== null)
                                    <span class="font-semibold">
                                        {{ number_format((float) $scalping->sl, 2) }}
                                    </span>
                                @else
                                    <span class="text-zinc-500">--</span>
                                @endif

                            </flux:table.cell>


                            {{-- Resistance --}}
                            <flux:table.cell>

                                @if($scalping->resistance !== null)
                                    {{ number_format((float) $scalping->resistance, 2) }}
                                @else
                                    <span class="text-zinc-500">--</span>
                                @endif

                            </flux:table.cell>


                            {{-- SL Status --}}
                            <flux:table.cell>

                                @if($scalping->sl_hit)

                                    <span class="font-semibold text-red-500">
                                        SL HIT
                                        <span class="ml-1 text-xs font-medium text-red-400">
                                            ({{ number_format($slHitRatio ?? 0, 2) }}%)
                                        </span>
                                    </span>

                                @else

                                    <span class="text-zinc-500">
                                        Not Hit
                                    </span>

                                @endif

                            </flux:table.cell>


                            {{-- Resistance Break --}}
                            <flux:table.cell>

                                @if($scalping->resistance_break_pct !== null)

                                    <span class="font-semibold text-green-500">
                                        +{{ number_format((float) $scalping->resistance_break_pct, 2) }}%
                                    </span>

                                @else

                                    <span class="text-zinc-500">
                                        --
                                    </span>

                                @endif

                            </flux:table.cell>


                            {{-- Created At --}}
                            <flux:table.cell>

                                @if($scalping->created_at)

                                    <div class="whitespace-nowrap">
                                        {{ $scalping->created_at->format('d-m-Y') }}
                                    </div>

                                    <div class="text-xs text-zinc-500">
                                        {{ $scalping->created_at->format('H:i:s') }}
                                    </div>

                                @else

                                    <span class="text-zinc-500">--</span>

                                @endif

                            </flux:table.cell>

                        </flux:table.row>

                    @empty

                        <flux:table.row>

                            <flux:table.cell colspan="10">

                                <div class="py-12 text-center">

                                    <flux:heading size="lg">
                                        No scalping data
                                    </flux:heading>

                                    <flux:text class="mt-2">
                                        Support, resistance and SL records will appear here.
                                    </flux:text>

                                </div>

                            </flux:table.cell>

                        </flux:table.row>

                    @endforelse

                </flux:table.rows>

            </flux:table>

        </div>


        {{-- Pagination --}}
        @if(method_exists($scalpings, 'links'))

            <div class="mt-5">
                {{ $scalpings->withQueryString()->links() }}
            </div>

        @endif

    </flux:main>

</x-app-layout>
