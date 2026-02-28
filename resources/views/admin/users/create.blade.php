<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create Admin User</h2>
    </x-slot>

    <div class="p-6 max-w-xl">
        <form class="bg-white shadow rounded p-4 space-y-4" method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700" for="name">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="mt-1 block w-full rounded border-gray-300"
                    value="{{ old('name') }}"
                    required
                />
                @error('name')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="mt-1 block w-full rounded border-gray-300"
                    value="{{ old('email') }}"
                    required
                />
                @error('email')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full rounded border-gray-300"
                    required
                />
                @error('password')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="password_confirmation">Confirm Password</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="mt-1 block w-full rounded border-gray-300"
                    required
                />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="role">Role</label>
                <select id="role" name="role" class="mt-1 block w-full rounded border-gray-300">
                    <option value="admin" @selected(old('role') === 'admin')>Admin (Read-only)</option>
                    <option value="superadmin" @selected(old('role') === 'superadmin')>SuperAdmin</option>
                    <option value="capital_provider" @selected(old('role') === 'capital_provider')>Capital Provider</option>
                    <option value="trader" @selected(old('role') === 'trader')>Trader</option>
                </select>
                @error('role')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded" type="submit">Create Admin</button>
                <a class="text-gray-600 hover:underline" href="{{ route('admin.users.index') }}">Back</a>
            </div>
        </form>
    </div>
</x-app-layout>
