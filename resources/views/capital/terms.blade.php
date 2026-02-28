<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Capital Provider Terms</h2>
            <p class="text-sm text-gray-500">
                Version {{ $terms?->version ?? 'Not Published' }}
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-2xl p-6 space-y-4 text-sm text-gray-700">
                @if (!$terms)
                    <div class="text-sm text-gray-600">
                        Terms have not been published yet. Please contact ETPS Capital.
                    </div>
                    <a class="text-sm text-gray-500 hover:text-gray-700" href="{{ route('capital.dashboard') }}">
                        Back to dashboard
                    </a>
                @else
                    <div class="text-lg font-semibold text-gray-800">Agreement Summary</div>
                    <div class="prose prose-slate max-w-none text-sm">
                        {!! nl2br(e($terms->body)) !!}
                    </div>

                    <form method="POST" action="{{ route('capital.terms.accept') }}" class="pt-2">
                        @csrf
                        <button class="px-5 py-2 bg-slate-900 text-white rounded-lg" type="submit">
                            Accept Terms
                        </button>
                        <a class="ml-3 text-sm text-gray-500 hover:text-gray-700" href="{{ route('capital.dashboard') }}">
                            Cancel
                        </a>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
