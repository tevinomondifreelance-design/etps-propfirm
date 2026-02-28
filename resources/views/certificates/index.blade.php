<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Certificates</h2>
            <p class="text-sm text-gray-500">Your ETPS performance certifications.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-xl overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-4 py-2">Certificate</th>
                            <th class="text-left px-4 py-2">Phase</th>
                            <th class="text-left px-4 py-2">Issued</th>
                            <th class="text-left px-4 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($certificates as $certificate)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $certificate->certificate_number }}</td>
                                <td class="px-4 py-2">{{ $certificate->challenge?->phase ?? 'N/A' }}</td>
                                <td class="px-4 py-2">{{ $certificate->issued_at?->format('Y-m-d') }}</td>
                                <td class="px-4 py-2">
                                    <a class="px-3 py-1 bg-slate-900 text-white rounded text-xs" href="{{ route('certificates.show', $certificate) }}">
                                        View / Print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-4 text-gray-500" colspan="4">No certificates yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
