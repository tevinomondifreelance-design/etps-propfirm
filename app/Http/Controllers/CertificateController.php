<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $certificates = Certificate::query()
            ->where('user_id', $request->user()->id)
            ->with('challenge')
            ->orderByDesc('issued_at')
            ->get();

        return view('certificates.index', compact('certificates'));
    }

    public function show(Request $request, Certificate $certificate)
    {
        if ($certificate->user_id !== $request->user()->id) {
            abort(403);
        }

        $certificate->load('challenge', 'user');

        return view('certificates.show', compact('certificate'));
    }
}
