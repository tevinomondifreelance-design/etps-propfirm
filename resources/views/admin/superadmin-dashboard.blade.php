<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="flex items-center gap-3">
                <x-brand-icon class="h-8 w-8" />
                <div>
                    <h2 class="font-semibold text-xl">SuperAdmin Dashboard</h2>
                    <p class="text-sm text-gray-500">Full access · Control center.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        <div class="bg-slate-900 text-slate-100 border border-slate-800 rounded-2xl p-4">
            <div class="text-sm font-semibold">ETPS Capital Role</div>
            <div class="text-sm text-slate-200">
                ETPS evaluates traders, certifies performance, enforces rules, and provides infrastructure.
                ETPS does not pool capital, promise returns, or trade on behalf of anyone.
            </div>
        </div>
        <div class="bg-gradient-to-r from-slate-900 to-slate-700 text-white rounded-2xl p-6 shadow">
            <div class="text-sm text-slate-200">Full access enabled</div>
            <div class="text-2xl font-semibold mt-1">Operate the platform with complete control.</div>
            <div class="mt-4 flex flex-wrap gap-3">
                <a class="px-4 py-2 bg-white text-slate-900 rounded-lg font-semibold" href="{{ route('admin.users.index') }}">Admin Users</a>
                <a class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg" href="{{ route('admin.accounts.index') }}">Accounts</a>
                <a class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg" href="{{ route('admin.challenges.index') }}">Challenges</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white shadow rounded-xl p-5">
                <div class="text-xs uppercase text-gray-500">Total Users</div>
                <div class="text-2xl font-semibold text-gray-800 mt-2">{{ $stats['users'] ?? 0 }}</div>
            </div>
            <div class="bg-white shadow rounded-xl p-5">
                <div class="text-xs uppercase text-gray-500">Active Challenges</div>
                <div class="text-2xl font-semibold text-gray-800 mt-2">{{ $stats['active_challenges'] ?? 0 }}</div>
            </div>
            <div class="bg-white shadow rounded-xl p-5">
                <div class="text-xs uppercase text-gray-500">Breached Accounts</div>
                <div class="text-2xl font-semibold text-gray-800 mt-2">{{ $stats['breached_accounts'] ?? 0 }}</div>
            </div>
            <div class="bg-white shadow rounded-xl p-5">
                <div class="text-xs uppercase text-gray-500">Total Trades</div>
                <div class="text-2xl font-semibold text-gray-800 mt-2">{{ $stats['total_trades'] ?? 0 }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-semibold text-gray-800">Admin Tools</h3>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a class="px-4 py-3 rounded-lg border border-gray-200 hover:border-gray-300" href="{{ route('admin.users.index') }}">
                        <div class="text-sm font-semibold text-gray-800">Admin Users</div>
                        <div class="text-xs text-gray-500 mt-1">Create and manage roles.</div>
                    </a>
                    <a class="px-4 py-3 rounded-lg border border-gray-200 hover:border-gray-300" href="{{ route('admin.accounts.index') }}">
                        <div class="text-sm font-semibold text-gray-800">Account Controls</div>
                        <div class="text-xs text-gray-500 mt-1">Enforcement actions.</div>
                    </a>
                    <a class="px-4 py-3 rounded-lg border border-gray-200 hover:border-gray-300" href="{{ route('admin.challenges.index') }}">
                        <div class="text-sm font-semibold text-gray-800">Challenge Rules</div>
                        <div class="text-xs text-gray-500 mt-1">Targets and limits.</div>
                    </a>
                    <a class="px-4 py-3 rounded-lg border border-gray-200 hover:border-gray-300" href="{{ route('admin.stats.edit') }}">
                        <div class="text-sm font-semibold text-gray-800">Public Stats</div>
                        <div class="text-xs text-gray-500 mt-1">Override public metrics.</div>
                    </a>
                </div>
            </div>

            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-semibold text-gray-800">Add User</h3>
                <form class="mt-4 space-y-3" method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    <div>
                        <label class="text-sm text-gray-600" for="name">Name</label>
                        <input id="name" name="name" class="mt-1 w-full rounded border-gray-300" required />
                    </div>
                    <div>
                        <label class="text-sm text-gray-600" for="email">Email</label>
                        <input id="email" name="email" type="email" class="mt-1 w-full rounded border-gray-300" required />
                    </div>
                    <div>
                        <label class="text-sm text-gray-600" for="password">Password</label>
                        <input id="password" name="password" type="password" class="mt-1 w-full rounded border-gray-300" required />
                    </div>
                    <div>
                        <label class="text-sm text-gray-600" for="password_confirmation">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 w-full rounded border-gray-300" required />
                    </div>
                    <div>
                        <label class="text-sm text-gray-600" for="role">Role</label>
                        <select id="role" name="role" class="mt-1 w-full rounded border-gray-300">
                            <option value="admin">Admin (Read-only)</option>
                            <option value="superadmin">SuperAdmin</option>
                            <option value="trader">Trader</option>
                        </select>
                    </div>
                    <button class="px-4 py-2 bg-slate-900 text-white rounded-lg" type="submit">Create User</button>
                </form>
            </div>

            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="font-semibold text-gray-800">System Health</h3>
                <div class="mt-4 space-y-3 text-sm text-gray-600">
                    <div class="flex items-center justify-between">
                        <span>Risk engine status</span>
                        <span class="text-xs text-emerald-600 font-semibold">Online</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Simulator load</span>
                        <span class="text-xs text-gray-500">Normal</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Audit logs</span>
                        <span class="text-xs text-gray-500">Recording</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>



