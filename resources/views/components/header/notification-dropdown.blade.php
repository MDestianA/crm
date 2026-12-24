<div class="contents" x-data="{ notifying: true }">
    <x-ui.dropdown-menu>
        <x-ui.dropdown-menu.trigger as-child>
            <x-ui.button variant="outline" size="icon-lg" class="relative" aria-label="Toggle notifications" x-on:click.capture="notifying = false">
                <span x-bind:class="notifying ? 'flex' : 'hidden'" class="absolute end-0 -top-0.5 z-10 h-2 w-2 translate-x-1/2 rounded-full bg-orange-400 rtl:-translate-x-1/2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-orange-400 opacity-75"></span>
                </span>
                <x-svg.bell class="size-auto!" />
            </x-ui.button>
        </x-ui.dropdown-menu.trigger>

        <x-ui.dropdown-menu.content align="end" :side-offset="12" class="w-87.5 overflow-hidden p-3 sm:w-90.25">
            <div class="flex items-center justify-between pb-3">
                <h5 class="text-lg font-semibold text-gray-800">{{ __('header.notifications.title') }}</h5>
                <x-ui.button variant="ghost" size="icon-xs" aria-label="Close notifications" x-on:click="close()">
                    <x-svg.x class="size-5" />
                </x-ui.button>
            </div>

            <x-ui.dropdown-menu.separator class="my-0" />

            <div class="h-96 overflow-y-auto overflow-x-hidden custom-scrollbar">
                <div class="flex flex-col pe-2">
                    @foreach ($recentTasks as $task)
                        <x-ui.dropdown-menu.item :to="route('tasks.show', $task)" class="items-start rounded-lg p-3 hover:bg-gray-100">
                            <span class="block flex-1 text-start">
                                <span class="block text-xs font-medium uppercase text-brand-600">{{ __('Task') }}</span>
                                <span class="mt-1 block text-sm font-medium text-gray-800">{{ $task->title }}</span>
                                <span class="mt-1 block text-xs text-gray-500">{{ $task->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</span>
                            </span>
                        </x-ui.dropdown-menu.item>
                        <x-ui.dropdown-menu.separator class="my-0.5 bg-gray-100 last-of-type:hidden" />
                    @endforeach
                    @foreach ($recentNotes as $note)
                        <x-ui.dropdown-menu.item :to="route('notes.show', $note)" class="items-start rounded-lg p-3 hover:bg-gray-100">
                            <span class="block flex-1 text-start">
                                <span class="block text-xs font-medium uppercase text-success-600">{{ __('Note') }}</span>
                                <span class="mt-1 block text-sm font-medium text-gray-800">{{ $note->title }}</span>
                                <span class="mt-1 block text-xs text-gray-500">{{ $note->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</span>
                            </span>
                        </x-ui.dropdown-menu.item>
                        <x-ui.dropdown-menu.separator class="my-0.5 bg-gray-100 last-of-type:hidden" />
                    @endforeach
                    @if ($recentTasks->isEmpty() && $recentNotes->isEmpty())
                        <p class="p-3 text-sm text-gray-500">{{ __('No recent tasks or notes.') }}</p>
                    @endif
                </div>
            </div>

            <x-ui.button as="a" href="{{ route('tasks.index') }}" variant="outline" size="default" class="mt-3 w-full" x-on:click="close()">
                {{ __('header.notifications.viewAll') }}
            </x-ui.button>
        </x-ui.dropdown-menu.content>
    </x-ui.dropdown-menu>
</div>
