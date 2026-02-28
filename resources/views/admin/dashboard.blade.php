<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="flex items-center gap-3">
                <x-brand-icon class="h-8 w-8" />
                <div>
                    <h2 class="font-semibold text-xl">Admin Dashboard</h2>
                    <p class="text-sm text-gray-500">Read-only access · Insights and oversight.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-slate-700">
            <div class="text-sm font-semibold">Admin Role</div>
            <div class="text-sm">
                Admins monitor activity and compliance. Capital allocation is handled by capital providers, not admins.
            </div>
        </div>
        <div class="bg-white shadow rounded-xl p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="text-sm text-gray-500">Welcome back</div>
                <div class="text-2xl font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                <div class="text-sm text-gray-500 mt-1">You can monitor activity and review accounts.</div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a class="px-4 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800" href="{{ route('admin.challenges.index') }}">Challenges</a>
                <a class="px-4 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800" href="{{ route('admin.accounts.index') }}">Accounts</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded-xl p-5">
                <div class="text-xs uppercase text-gray-500">Monitor</div>
                <div class="text-lg font-semibold text-gray-800 mt-1">Challenge Health</div>
                <div class="mt-3 text-sm text-gray-600">Track active challenges, breaches, and pass rates.</div>
            </div>
            <div class="bg-white shadow rounded-xl p-5">
                <div class="text-xs uppercase text-gray-500">Risk</div>
                <div class="text-lg font-semibold text-gray-800 mt-1">Account Status</div>
                <div class="mt-3 text-sm text-gray-600">Review drawdown activity and enforcement events.</div>
            </div>
            <div class="bg-white shadow rounded-xl p-5">
                <div class="text-xs uppercase text-gray-500">Tools</div>
                <div class="text-lg font-semibold text-gray-800 mt-1">Quick Actions</div>
                <div class="mt-3 text-sm text-gray-600">Browse accounts and inspect recent trades.</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded-xl p-6" x-data="{ open: false }">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Operational Tools</h3>
                    <div class="relative">
                        <button class="text-xs px-3 py-1 border rounded" type="button" @click="open = !open">
                            Tools
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white border rounded shadow text-sm z-10" x-show="open" x-transition @click.outside="open = false" style="display: none;">
                            <a class="block px-3 py-2 hover:bg-gray-50" href="{{ route('admin.challenges.index') }}">Challenge List</a>
                            <a class="block px-3 py-2 hover:bg-gray-50" href="{{ route('admin.accounts.index') }}">Account Overview</a>
                        </div>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a class="px-4 py-3 rounded-lg border border-gray-200 hover:border-gray-300" href="{{ route('admin.challenges.index') }}">
                        <div class="text-sm font-semibold text-gray-800">Challenge List</div>
                        <div class="text-xs text-gray-500 mt-1">View phases and rules.</div>
                    </a>
                    <a class="px-4 py-3 rounded-lg border border-gray-200 hover:border-gray-300" href="{{ route('admin.accounts.index') }}">
                        <div class="text-sm font-semibold text-gray-800">Account Overview</div>
                        <div class="text-xs text-gray-500 mt-1">Balances, equity, status.</div>
                    </a>
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-semibold text-gray-800">Activity Feed</h3>
                <div class="mt-4 space-y-3 text-sm text-gray-600">
                    <div class="flex items-center justify-between">
                        <span>Recent enforcement events</span>
                        <span class="text-xs text-gray-400">Coming soon</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Latest challenge outcomes</span>
                        <span class="text-xs text-gray-400">Coming soon</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Trade room usage</span>
                        <span class="text-xs text-gray-400">Coming soon</span>
                    </div>
                </div>
            </div>
        </div>

        @if (Auth::user()->isSuperAdmin())
            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-semibold text-gray-800">SuperAdmin Tools</h3>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-400" href="{{ route('admin.users.index') }}">Manage Admin Users</a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
