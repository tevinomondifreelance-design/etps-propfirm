<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateSignatoryController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'signed_by_name' => ['nullable', 'string', 'max:120'],
            'signed_by_title' => ['nullable', 'string', 'max:120'],
        ]);

        $defaults = [
            'signed_by_name' => $validated['signed_by_name'] ?? null,
            'signed_by_title' => $validated['signed_by_title'] ?? null,
        ];

        Certificate::query()
            ->whereNull('signed_by_name')
            ->orWhereNull('signed_by_title')
            ->limit(200)
            ->update($defaults);

        return back()->with('status', 'Certificate signatory saved.');
    }
}
