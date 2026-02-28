<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\CapitalProviderApprovedMail;
use App\Models\CapitalProviderApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;

class CapitalProviderApplicationController extends Controller
{
    public function index()
    {
        $status = request('status');
        $applications = CapitalProviderApplication::query()
            ->with('reviewedBy')
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->appends(['status' => $status]);

        return view('admin.capital-applications', compact('applications', 'status'));
    }

    public function approve(Request $request, CapitalProviderApplication $application)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'review_notes' => ['nullable', 'string'],
        ]);

        $user = User::query()->where('email', $application->email)->first();

        if ($user) {
            $user->update(['role' => 'capital_provider']);
        } else {
            $user = User::create([
                'name' => $application->name,
                'email' => $application->email,
                'password' => Hash::make($validated['password']),
                'role' => 'capital_provider',
            ]);
        }

        $application->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => Carbon::now(),
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        Mail::to($user->email)->send(new CapitalProviderApprovedMail(
            $user->name,
            $user->email,
            $validated['password']
        ));

        return redirect()
            ->route('admin.capital-applications.index')
            ->with('status', "Application approved. Capital Provider account created for {$user->email}.");
    }

    public function reject(Request $request, CapitalProviderApplication $application)
    {
        $validated = $request->validate([
            'review_notes' => ['nullable', 'string'],
        ]);

        $application->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => Carbon::now(),
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.capital-applications.index')
            ->with('status', 'Application rejected.');
    }
}
