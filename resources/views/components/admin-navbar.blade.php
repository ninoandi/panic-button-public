<header class="lg:ml-64 h-20 bg-white border-b flex items-center justify-between px-6 lg:px-8">

    <div>

        <div class="text-sm text-gray-400">
            Life Media
        </div>

        <div class="font-semibold">
            Panic Button Management System
        </div>

    </div>


    <div class="flex items-center gap-5">


        {{-- Notification --}}
        <button class="relative">

            <span class="material-symbols-outlined text-gray-600">
                notifications
            </span>

            <span class="absolute -top-1 -right-1 w-4 h-4
                         bg-red-500 text-white text-[9px]
                         rounded-full flex items-center justify-center">

                1

            </span>

        </button>


        {{-- Online --}}
        <div class="hidden md:flex items-center gap-2">

            <span class="w-2 h-2 rounded-full bg-green-500"></span>

            <span class="text-xs text-gray-500">
                System Online
            </span>

        </div>


        {{-- User --}}
        <div class="flex items-center gap-2">

            <div class="w-9 h-9 rounded-full bg-gray-300"></div>

            <div class="hidden md:block">

                <div class="text-sm font-semibold">
                    Admin
                </div>

                <div class="text-[10px] text-gray-400">
                    Administrator
                </div>

            </div>

        </div>

    </div>

</header>