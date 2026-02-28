<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl">Capital Provider Applications</h2>
            <p class="text-sm text-gray-500">Review applicants and create capital provider accounts.</p>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.capital-applications.index') }}" class="bg-white shadow rounded-xl p-4 flex flex-wrap items-center gap-3 text-sm">
            <div class="text-gray-600">Filter</div>
            <select name="status" class="rounded border-gray-300">
                <option value="" @selected(!$status)>All</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="approved" @selected($status === 'approved')>Approved</option>
                <option value="rejected" @selected($status === 'rejected')>Rejected</option>
            </select>
            <button class="px-3 py-1 bg-slate-900 text-white rounded text-xs" type="submit">Apply</button>
        </form>

        <div class="bg-white shadow rounded-xl overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left px-4 py-2">Applicant</th>
                        <th class="text-left px-4 py-2">Contact</th>
                        <th class="text-left px-4 py-2">Allocation</th>
                        <th class="text-left px-4 py-2">Status</th>
                        <th class="text-left px-4 py-2">Reviewed</th>
                        <th class="text-left px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-800">{{ $application->name }}</div>
                                <div class="text-xs text-gray-500">{{ $application->organization ?? 'Individual' }}</div>
                                <div class="text-xs text-gray-500">{{ $application->location ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div>{{ $application->email }}</div>
                                <div class="text-xs text-gray-500">{{ $application->phone ?? '—' }}</div>
                                <div class="text-xs text-gray-500">{{ $application->website ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $application->allocation_range ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    {{ $application->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($application->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $application->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500">
                                {{ $application->reviewedBy?->email ?? '—' }}<br />
                                {{ $application->reviewed_at?->format('Y-m-d') ?? '' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($application->status === 'pending')
                                    <div class="space-y-2">
                                        <form method="POST" action="{{ route('admin.capital-applications.approve', $application) }}" class="space-y-2">
                                            @csrf
                                            <input
                                                class="w-full border rounded px-2 py-1 text-xs"
                                                type="password"
                                                name="password"
                                                placeholder="Temp password"
                                                required
                                            />
                                            <input
                                                class="w-full border rounded px-2 py-1 text-xs"
                                                type="password"
                                                name="password_confirmation"
                                                placeholder="Confirm password"
                                                required
                                            />
                                            <textarea
                                                class="w-full border rounded px-2 py-1 text-xs"
                                                name="review_notes"
                                                rows="2"
                                                placeholder="Review notes (optional)"
                                            ></textarea>
                                            <button class="w-full px-3 py-1 bg-emerald-600 text-white rounded text-xs" type="submit">
                                                Approve & Create
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.capital-applications.reject', $application) }}" class="space-y-2">
                                            @csrf
                                            <textarea
                                                class="w-full border rounded px-2 py-1 text-xs"
                                                name="review_notes"
                                                rows="2"
                                                placeholder="Rejection notes (optional)"
                                            ></textarea>
                                            <button class="w-full px-3 py-1 bg-rose-600 text-white rounded text-xs" type="submit">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-500">No actions</span>
                                @endif
                            </td>
                        </tr>
                        @if ($application->experience || $application->notes)
                            <tr class="border-t bg-slate-50">
                                <td class="px-4 py-3 text-xs text-gray-600" colspan="6">
                                    @if ($application->experience)
                                        <div><span class="font-semibold">Experience:</span> {{ $application->experience }}</div>
                                    @endif
                                    @if ($application->notes)
                                        <div><span class="font-semibold">Notes:</span> {{ $application->notes }}</div>
                                    @endif
                                </td>
                            </tr>
                        @endif
                        @if ($application->review_notes)
                            <tr class="border-t bg-amber-50">
                                <td class="px-4 py-3 text-xs text-amber-800" colspan="6">
                                    <span class="font-semibold">Review Notes:</span> {{ $application->review_notes }}
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="6">No applications yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $applications->links() }}
        </div>
    </div>
</x-app-layout>
