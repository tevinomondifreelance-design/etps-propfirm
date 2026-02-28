<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Users</h2>
    </x-slot>

    <div class="p-6 space-y-4" x-data="{
        confirmOpen: false,
        confirmMessage: '',
        pendingForm: null,
        openConfirm(event) {
            const form = event.target.closest('form');
            this.pendingForm = form;
            this.confirmMessage = form?.dataset.roleAction || 'Confirm this role change?';
            this.confirmOpen = true;
        },
        confirmSubmit() {
            if (this.pendingForm) {
                this.pendingForm.submit();
            }
            this.confirmOpen = false;
        }
    }">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
            x-show="confirmOpen"
            x-transition.opacity
            style="display: none;"
            @keydown.escape.window="confirmOpen = false"
        >
            <div class="bg-white rounded shadow-lg w-full max-w-md mx-4" @click.outside="confirmOpen = false">
                <div class="px-5 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Confirm Role Change</h3>
                </div>
                <div class="px-5 py-4 text-gray-700" x-text="confirmMessage"></div>
                <div class="px-5 py-4 border-t flex justify-end gap-3">
                    <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded" type="button" @click="confirmOpen = false">
                        Cancel
                    </button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded" type="button" @click="confirmSubmit()">
                        Confirm
                    </button>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">Manage platform users.</div>
            <a class="px-4 py-2 bg-blue-600 text-white rounded" href="{{ route('admin.users.create') }}">Create Admin</a>
        </div>

        <div class="bg-white shadow rounded">
            @php
                $toggleDir = $dir === 'asc' ? 'desc' : 'asc';
                $sortLink = function ($key) use ($toggleDir) {
                    return request()->fullUrlWithQuery(['sort' => $key, 'dir' => $toggleDir]);
                };
            @endphp
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="text-left px-4 py-2">
                            <a class="hover:underline" href="{{ $sortLink('id') }}">ID</a>
                        </th>
                        <th class="text-left px-4 py-2">
                            <a class="hover:underline" href="{{ $sortLink('name') }}">Name</a>
                        </th>
                        <th class="text-left px-4 py-2">
                            <a class="hover:underline" href="{{ $sortLink('email') }}">Email</a>
                        </th>
                        <th class="text-left px-4 py-2">
                            <a class="hover:underline" href="{{ $sortLink('role') }}">Role</a>
                        </th>
                        <th class="text-left px-4 py-2">
                            <a class="hover:underline" href="{{ $sortLink('created_at') }}">Created</a>
                        </th>
                        <th class="text-left px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $user->id }}</td>
                            <td class="px-4 py-2">{{ $user->name }}</td>
                            <td class="px-4 py-2">{{ $user->email }}</td>
                            <td class="px-4 py-2">
                                @php
                                    $roleClass = $user->role === 'superadmin'
                                        ? 'bg-amber-100 text-amber-800'
                                        : ($user->role === 'admin' ? 'bg-blue-100 text-blue-800'
                                            : ($user->role === 'capital_provider' ? 'bg-cyan-100 text-cyan-800' : 'bg-emerald-100 text-emerald-800'));
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $roleClass }}">{{ $user->role }}</span>
                            </td>
                            <td class="px-4 py-2">{{ $user->created_at?->format('Y-m-d') }}</td>
                            <td class="px-4 py-2">
                                @if ($user->role === 'trader')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Admin for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="admin" />
                                            <button class="px-2 py-1 bg-blue-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Admin</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Capital Provider for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="capital_provider" />
                                            <button class="px-2 py-1 bg-cyan-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Capital</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make SuperAdmin for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="superadmin" />
                                            <button class="px-2 py-1 bg-amber-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Super</button>
                                        </form>
                                    </div>
                                @elseif ($user->role === 'admin')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Trader for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="trader" />
                                            <button class="px-2 py-1 bg-emerald-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Trader</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Capital Provider for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="capital_provider" />
                                            <button class="px-2 py-1 bg-cyan-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Capital</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make SuperAdmin for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="superadmin" />
                                            <button class="px-2 py-1 bg-amber-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Super</button>
                                        </form>
                                    </div>
                                @elseif ($user->role === 'capital_provider')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Trader for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="trader" />
                                            <button class="px-2 py-1 bg-emerald-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Trader</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Admin for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="admin" />
                                            <button class="px-2 py-1 bg-blue-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Admin</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make SuperAdmin for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="superadmin" />
                                            <button class="px-2 py-1 bg-amber-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Super</button>
                                        </form>
                                    </div>
                                @else
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Admin for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="admin" />
                                            <button class="px-2 py-1 bg-blue-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Admin</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Trader for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="trader" />
                                            <button class="px-2 py-1 bg-emerald-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Trader</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" data-role-action="Make Capital Provider for {{ $user->email }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="capital_provider" />
                                            <button class="px-2 py-1 bg-cyan-600 text-white rounded text-xs" type="button" @click="openConfirm($event)">Make Capital</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="6">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
