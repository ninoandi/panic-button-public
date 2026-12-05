<aside class="hidden lg:flex w-64 sidebar-gradient text-white flex-col fixed inset-y-0 left-0 z-40">

    {{-- LOGO --}}
    <div class="h-20 flex items-center px-6 border-b border-white/10">

        <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center overflow-hidden">

            <div class="w-8 h-8 rounded-full life-gradient"></div>

        </div>

        <div class="ml-3">

            <div class="font-bold text-lg">
                Life Media
            </div>

            <div class="text-[10px] text-gray-400">
                Panic Button System
            </div>

        </div>

    </div>


    {{-- MENU --}}
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto scrollbar">


        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10 transition">

            <span class="material-symbols-outlined">
                dashboard
            </span>

            Dashboard

        </a>


        <div class="pt-5 pb-2 px-4 text-[10px] uppercase text-gray-500 font-bold">

            Monitoring

        </div>


        <a href="{{ route('admin.panic') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10">

            <span class="material-symbols-outlined">
                emergency
            </span>

            Panic Monitoring

            <span class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full">
                1
            </span>

        </a>


        <a href="#"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10">

            <span class="material-symbols-outlined">
                map
            </span>

            Live Map

        </a>


        <a href="{{ route('admin.devices') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10">

            <span class="material-symbols-outlined">
                devices
            </span>

            Device Monitoring

        </a>


        <div class="pt-5 pb-2 px-4 text-[10px] uppercase text-gray-500 font-bold">

            Device Management

        </div>


        <a href="{{ route('admin.devices') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10">

            <span class="material-symbols-outlined">
                settings_input_component
            </span>

            Device Management

        </a>


        <a href="{{ route('admin.maintenance') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10">

            <span class="material-symbols-outlined">
                build
            </span>

            IoT Maintenance

        </a>


        <div class="pt-5 pb-2 px-4 text-[10px] uppercase text-gray-500 font-bold">

            System

        </div>


        <a href="#"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10">

            <span class="material-symbols-outlined">
                description
            </span>

            Logs & Reports

        </a>


        <a href="#"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10">

            <span class="material-symbols-outlined">
                group
            </span>

            User Management

        </a>


        <a href="#"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  hover:bg-white/10">

            <span class="material-symbols-outlined">
                settings
            </span>

            Settings

        </a>


    </nav>


    {{-- PROFILE --}}
    <div class="p-4 border-t border-white/10">

        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-full bg-gray-500"></div>

            <div>

                <div class="text-sm font-semibold">
                    Administrator
                </div>

                <div class="text-xs text-gray-400">
                    Super Admin
                </div>

            </div>

        </div>

    </div>

</aside>