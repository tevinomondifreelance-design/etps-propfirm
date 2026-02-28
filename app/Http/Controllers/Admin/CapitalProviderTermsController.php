<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalProviderTerm;
use Illuminate\Http\Request;

class CapitalProviderTermsController extends Controller
{
    public function edit()
    {
        $current = CapitalProviderTerm::query()->latest()->first();
        $history = CapitalProviderTerm::query()
            ->with('updatedByUser')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.capital-terms', compact('current', 'history'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'version' => ['required', 'string', 'max:50'],
            'body' => ['required', 'string'],
        ]);

        CapitalProviderTerm::create([
            'version' => $validated['version'],
            'body' => $validated['body'],
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.capital-terms.edit')
            ->with('status', 'Capital Provider Terms updated.');
    }

    public function revert(Request $request, CapitalProviderTerm $term)
    {
        CapitalProviderTerm::create([
            'version' => $term->version,
            'body' => $term->body,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.capital-terms.edit')
            ->with('status', 'Capital Provider Terms reverted to selected version.');
    }
}
