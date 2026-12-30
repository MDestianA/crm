<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger class="dropdown-toggle flex items-center text-gray-700">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
       <span class=" me-3 border border-black rounded-full h-11 w-11 overflow-hidden flex items-center justify-center">
    <i class="fa-solid fa-user text-2xl "></i>
</span>

        <span class="me-1 block text-sm font-medium">{{ Auth::user()->name }}</span>

        <x-svg.chevron-down class="size-5 text-gray-500 duration-200" x-bind:class="open ? 'rotate-180' : 'rotate-0'" />
    </x-ui.dropdown-menu.trigger>

    <x-ui.dropdown-menu.content align="end" :side-offset="12" class="w-65 p-3">
        <div class="px-3 py-2">
            <span class="block text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
            <span class="mt-0.5 block text-xs text-gray-500">{{ Auth::user()->email }}</span>
        </div>

        <x-ui.dropdown-menu.separator />

      
        <x-ui.dropdown-menu.item :to="Auth::user()->role === 'Staff' ? route('karyawan.profile.edit') : route('profile.edit')">
            <x-svg.gear class="size-6" />
            {{ __('userDropdown.accountSettings') }}
        </x-ui.dropdown-menu.item>


      


        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
        <x-ui.dropdown-menu.item variant="destructive" x-on:click.capture="document.getElementById('logout-form').submit()">
            <x-svg.log-out />
            {{ __('userDropdown.signOut') }}
        </x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
