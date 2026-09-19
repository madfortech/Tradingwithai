<x-app-layout>
    
   
    <flux:main>
        <flux:heading size="xl" level="1">Change Log</flux:heading>

        <flux:separator variant="subtle" />
        
        <div class="prose max-w-none py-6 mt-6">
            {!! $page->content !!}

            <flux:separator />
            <p class="text-sm text-gray-500 mt-4">Last updated: {!! $page->updated_at->format('F d, Y') !!}</p>

            @role('Admin')
            <flux:button
                class="mt-4"
                href="{{ route('legal.editor', ['slug' => 'change-log']) }}">
                Edit Change Log
            </flux:button>
            @endrole
        </div>
    </flux:main>

  
</x-app-layout>
