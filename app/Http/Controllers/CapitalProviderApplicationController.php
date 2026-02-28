<?php

namespace App\Http\Controllers;

use App\Models\CapitalProviderApplication;
use Illuminate\Http\Request;

class CapitalProviderApplicationController extends Controller
{
    public function create()
    {
        return view('capital.apply');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'organization' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'allocation_range' => ['nullable', 'string', 'max:255'],
            'experience' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        CapitalProviderApplication::create($validated);

        return redirect()
            ->route('capital.apply')
            ->with('status', 'Application submitted. ETPS Capital will review and follow up.');
    }
}
