<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function create()
    {
        return view('subscribe');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'email' => 'required|min:10|email',
            ],
            [
                'email.required' => 'Email is required',
                'email.min' => 'Email must be at least 10 characters',
                'email.email' => 'Email format is invalid',
            ]
        );

        Subscription::create([
            'email' => $validated['email'],
            'ip' => $request->ip(),
        ]);

        return back()->with('success', 'Subscription successful!');
    }
}
