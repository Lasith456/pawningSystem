<nav class="flex flex-1 flex-col w-full text-gray-400">
    <ul role="list" class="flex flex-1 flex-col gap-y-7 no-scrollbar overflow-y-auto">

        {{-- DASHBOARD --}}
        <li>
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}
                      group flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold transition">
                <i class="fa-solid fa-house h-5 w-5"></i>
                <span x-show="!sidebarCollapsed || sidebarHover" class="whitespace-nowrap">Dashboard</span>
            </a>
        </li>

        {{-- CUSTOMERS --}}
        <li x-data="{ open: {{ request()->routeIs('customers.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-left transition
                {{ request()->routeIs('customers.*') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">
                <i class="fa-solid fa-user-group h-5 w-5"></i>

                <span x-show="!sidebarCollapsed || sidebarHover" class="whitespace-nowrap flex-1">Customers</span>

                <i x-show="!sidebarCollapsed || sidebarHover" 
                   :class="{'rotate-90': open}"
                   class="fa-solid fa-chevron-right text-xs transition-transform duration-300"></i>
            </button>

            <ul x-show="open" x-collapse class="mt-1 px-2 space-y-1">
                <li><a href="{{ route('customers.create') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Add Customer</a></li>
                <li><a href="{{ route('customers.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">All Customers</a></li>
            </ul>
        </li>

        {{-- PACKAGES --}}
        <li x-data="{ open: {{ request()->routeIs('packages.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-left transition
                {{ request()->routeIs('packages.*') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">

                <i class="fa-solid fa-box-open h-5 w-5"></i>

                <span x-show="!sidebarCollapsed || sidebarHover" class="whitespace-nowrap flex-1">Packages</span>

                <i x-show="!sidebarCollapsed || sidebarHover"
                    :class="{'rotate-90': open}"
                    class="fa-solid fa-chevron-right text-xs transition-transform duration-300"></i>
            </button>

            <ul x-show="open" x-collapse class="mt-1 px-2 space-y-1">
                <li><a href="{{ route('packages.create') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Add Package</a></li>
                <li><a href="{{ route('packages.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">All Packages</a></li>
            </ul>
        </li>

        {{-- GOLD PAWNING --}}
        <li x-data="{ open: {{ request()->routeIs('pawn_tickets.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-left transition
                {{ request()->routeIs('pawn_tickets.*') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">
                <i class="fa-solid fa-ticket h-5 w-5"></i>
                <span x-show="!sidebarCollapsed || sidebarHover" class="whitespace-nowrap flex-1">Gold Pawn Tickets</span>

                <i x-show="!sidebarCollapsed || sidebarHover"
                   :class="{'rotate-90': open}"
                   class="fa-solid fa-chevron-right text-xs transition-transform duration-300"></i>
            </button>

            <ul x-show="open" x-collapse class="mt-1 px-2 space-y-1">
                <li><a href="{{ route('pawn_tickets.create') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Add Ticket</a></li>
                <li><a href="{{ route('pawn_tickets.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">All Tickets</a></li>
            </ul>
        </li>

        {{-- 🚗 VEHICLE PAWNING --}}
        <li x-data="{ open: {{ request()->routeIs('vehicles.*') || request()->routeIs('vehicle_pawn.*') || request()->routeIs('vehicle_pawn.payments.*') ? 'true' : 'false' }} }">

            <button @click="open = !open"
                class="w-full flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-left transition
                {{ request()->routeIs('vehicles.*') || request()->routeIs('vehicle_pawn.*') || request()->routeIs('vehicle_pawn.payments.*') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">
                
                <i class="fa-solid fa-car h-5 w-5"></i>
                <span x-show="!sidebarCollapsed || sidebarHover" class="whitespace-nowrap flex-1">Vehicle Pawning</span>

                <i x-show="!sidebarCollapsed || sidebarHover"
                   :class="{'rotate-90': open}"
                   class="fa-solid fa-chevron-right text-xs transition-transform duration-300"></i>

            </button>

            <ul x-show="open" x-collapse class="mt-1 px-2 space-y-1">

                <li><a href="{{ route('vehicles.create') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Add Vehicle</a></li>
                <li><a href="{{ route('vehicles.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">All Vehicles</a></li>

                <li><a href="{{ route('vehicle_pawn.create') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Add Vehicle Pawn Ticket</a></li>
                <li><a href="{{ route('vehicle_pawn.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Vehicle Pawn Tickets</a></li>

                {{-- ❌ REMOVED wrong uploads menu --}}
                {{-- <li><a href="{{ route('vehicle_uploads.index') }}">Uploads</a></li> --}}

                {{-- ✔ Payment List --}}
                <li><a href="{{ route('vehicle_pawn.payments.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Payments</a></li>

            </ul>
        </li>

        {{-- SETTINGS --}}
        <li x-data="{ open: {{ request()->routeIs('karats.*') || request()->routeIs('service_charges.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-left transition
                {{ request()->routeIs('karats.*') || request()->routeIs('service_charges.*') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">
                
                <i class="fa-solid fa-gear h-5 w-5"></i>

                <span x-show="!sidebarCollapsed || sidebarHover" class="whitespace-nowrap flex-1">Settings</span>

                <i x-show="!sidebarCollapsed || sidebarHover" 
                   :class="{'rotate-90': open}" 
                   class="fa-solid fa-chevron-right text-xs transition-transform duration-300"></i>
            </button>

            <ul x-show="open" x-collapse class="mt-1 px-2 space-y-1">
                <li><a href="{{ route('karats.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Gold Carats</a></li>
                <li><a href="{{ route('service_charges.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Service Charges</a></li>
            </ul>
        </li>

        {{-- USERS --}}
        <li x-data="{ open: {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold text-left transition
                {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">
                <i class="fa-solid fa-users-gear h-5 w-5"></i>
                <span x-show="!sidebarCollapsed || sidebarHover" class="whitespace-nowrap flex-1">Users</span>
                <i x-show="!sidebarCollapsed || sidebarHover" :class="{'rotate-90': open}" class="fa-solid fa-chevron-right text-xs transition-transform duration-300"></i>
            </button>

            <ul x-show="open" x-collapse class="mt-1 px-2 space-y-1">
                <li><a href="{{ route('users.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Manage Users</a></li>
                <li><a href="{{ route('roles.index') }}" class="block rounded-md py-2 pl-9 pr-2 text-sm hover:bg-gray-800 hover:text-white">Manage Roles</a></li>
            </ul>
        </li>

        {{-- LOGOUT --}}
        <li class="mt-auto border-t border-gray-700 pt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-x-3 rounded-md p-2 text-sm font-semibold hover:bg-gray-800 hover:text-white transition">
                    <i class="fa-solid fa-right-from-bracket h-5 w-5"></i>
                    <span x-show="!sidebarCollapsed || sidebarHover" class="whitespace-nowrap">Logout</span>
                </button>
            </form>
        </li>

    </ul>
</nav>
