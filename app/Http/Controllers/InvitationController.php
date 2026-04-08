<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'names' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_time' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'message' => 'nullable|string',
            'image_path' => 'nullable|string',
        ]);

        $invitation = Invitation::create([
            'names' => $validated['names'],
            'event_date' => $validated['event_date'],
            'event_time' => $validated['event_time'],
            'location' => $validated['location'],
            'message' => $validated['message'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'slug' => Str::random(8),
        ]);

        return redirect('/invite/' . $invitation->slug);
    }

    public function show($slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        return view('invite', compact('invitation'));
    }
}