<aside
    class="bg-slate-900 text-white min-h-screen flex flex-col fixed md:static inset-y-0 left-0 z-40 transform -translate-x-full md:translate-x-0 transition-all duration-200"
    :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full', sidebarCollapsed ? 'md:w-20' : 'md:w-64', 'w-64']"
    x-cloak
>
    <div class="px-6 py-5 border-b border-slate-800">
        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 flex-1">
                <x-brand-icon class="h-10 w-10" />
                <div :class="sidebarCollapsed ? 'hidden' : 'block'">
                    <div class="text-lg font-semibold tracking-wide text-white">ETPS Capital</div>
                    <div class="text-xs text-slate-400">Elite Trading Performance Systems</div>
                </div>
            </a>
            <button
                type="button"
                class="hidden md:inline-flex shrink-0 p-1 rounded text-slate-300 hover:text-white hover:bg-slate-800"
                @click="sidebarCollapsed = !sidebarCollapsed"
                :aria-label="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            >
                <svg class="h-5 w-5 transition-transform" :class="sidebarCollapsed ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
        </div>
        <div class="text-xs text-slate-400 mt-3 flex items-center gap-2" :class="sidebarCollapsed ? 'hidden' : 'flex'">
            @php
                $role = Auth::user()->role;
                $roleLabel = $role === 'superadmin'
                    ? 'SuperAdmin'
                    : ($role === 'admin' ? 'Admin' : ($role === 'capital_provider' ? 'Capital Provider' : 'Trader'));
                $roleClass = $role === 'superadmin'
                    ? 'bg-amber-400/20 text-amber-200'
                    : ($role === 'admin'
                        ? 'bg-blue-400/20 text-blue-200'
                        : ($role === 'capital_provider' ? 'bg-cyan-400/20 text-cyan-200' : 'bg-emerald-400/20 text-emerald-200'));
            @endphp
            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $roleClass }}">{{ $roleLabel }}</span>
            panel
        </div>
        <button class="md:hidden mt-3 text-xs text-slate-300 hover:text-white" @click="sidebarOpen = false" type="button">
            Close Menu
        </button>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-1">
        <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-slate-800' : '' }}" href="{{ route('dashboard') }}">
            <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10" />
            </svg>
            <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Dashboard</span>
            <span class="md:hidden">Dashboard</span>
        </a>
        <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('traderoom') ? 'bg-slate-800' : '' }}" href="{{ route('traderoom') }}">
            <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h16M4 12h10M4 19h7" />
            </svg>
            <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Trade Room</span>
            <span class="md:hidden">Trade Room</span>
        </a>
        <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('certificates.*') ? 'bg-slate-800' : '' }}" href="{{ route('certificates.index') }}">
            <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10v16l-5-3-5 3V4z" />
            </svg>
            <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Certificates</span>
            <span class="md:hidden">Certificates</span>
        </a>
        @if (Auth::user()->isCapitalProvider())
            <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('capital.dashboard') ? 'bg-slate-800' : '' }}" href="{{ route('capital.dashboard') }}">
                <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M6 7h12M6 17h12" />
                </svg>
                <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Capital Dashboard</span>
                <span class="md:hidden">Capital Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('capital.templates*') ? 'bg-slate-800' : '' }}" href="{{ route('capital.templates') }}">
                <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6h8M8 12h8M8 18h8" />
                </svg>
                <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Allocation Templates</span>
                <span class="md:hidden">Allocation Templates</span>
            </a>
        @endif

        @if (Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
            <div class="pt-3 text-xs uppercase text-slate-400 px-3" :class="sidebarCollapsed ? 'hidden' : 'block'">Admin</div>
            <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800' : '' }}" href="/admin/dashboard">
                <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z" />
                </svg>
                <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Admin Dashboard</span>
                <span class="md:hidden">Admin Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.challenges.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.challenges.index') }}">
                <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12M6 12h12" />
                </svg>
                <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Challenges</span>
                <span class="md:hidden">Challenges</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.accounts.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.accounts.index') }}">
                <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                </svg>
                <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Accounts</span>
                <span class="md:hidden">Accounts</span>
            </a>
            @if (Auth::user()->isSuperAdmin())
                <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.users.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.users.index') }}">
                    <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2" />
                        <circle cx="9" cy="7" r="4" stroke-width="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M23 20v-2a4 4 0 00-3-3.87" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 3.13a4 4 0 010 7.75" />
                    </svg>
                    <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Admin Users</span>
                    <span class="md:hidden">Admin Users</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.stats.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.stats.edit') }}">
                    <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19h16M7 16V8m5 8V5m5 11V11" />
                    </svg>
                    <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Public Stats</span>
                    <span class="md:hidden">Public Stats</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.capital-terms.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.capital-terms.edit') }}">
                    <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6h8M8 10h8M8 14h5M5 20h14V4H7l-2 2v14z" />
                    </svg>
                    <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Capital Terms</span>
                    <span class="md:hidden">Capital Terms</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.capital-applications.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.capital-applications.index') }}">
                    <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2M4 6h16M4 18h16" />
                    </svg>
                    <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Capital Applications</span>
                    <span class="md:hidden">Capital Applications</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.capital-reports.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.capital-reports.index') }}">
                    <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-4m3 4V7m3 10v-2M5 21h14a2 2 0 002-2V7l-5-5H5a2 2 0 00-2 2v15a2 2 0 002 2z" />
                    </svg>
                    <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Capital Reports</span>
                    <span class="md:hidden">Capital Reports</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.market-symbols.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.market-symbols.index') }}">
                    <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                    </svg>
                    <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Market Symbols</span>
                    <span class="md:hidden">Market Symbols</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.payouts.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.payouts.index') }}">
                    <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m0 0l-4-4m4 4l4-4" />
                    </svg>
                    <span :class="sidebarCollapsed ? 'hidden' : 'inline'">Payouts</span>
                    <span class="md:hidden">Payouts</span>
                </a>
            @endif
        @endif
    </nav>

    <div class="px-4 py-4 border-t border-slate-800" :class="sidebarCollapsed ? 'hidden' : 'block'">
        <div class="text-sm font-medium">{{ Auth::user()->name }}</div>
        <div class="text-xs text-slate-400">{{ Auth::user()->email }}</div>
        <div class="mt-3 space-y-2">
            <a class="block px-3 py-2 rounded hover:bg-slate-800" href="{{ route('profile.edit') }}">Profile</a>
            <a class="block px-3 py-2 rounded hover:bg-slate-800" href="{{ url('/') }}">Back to Site</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-3 py-2 rounded hover:bg-slate-800" type="submit">Log Out</button>
            </form>
        </div>
    </div>
</aside>
