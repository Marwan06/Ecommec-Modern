<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppearanceController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'theme' => 'required|in:Light,Dark,System',
            'compact_sidebar' => 'required|in:Off,On',
        ]);

        $user = Auth::user();
        if (!$user) {
            return back();
        }

        // Store in session if DB column doesn't exist (keeps it working without migration changes)
        session(['theme' => $data['theme'], 'compact_sidebar' => $data['compact_sidebar']]);

        // Try to persist on user if column exists
        try {
            if (\Schema::hasColumns('users', ['theme'])) {
                $user->theme = strtolower($data['theme']); // light/dark/system
            }
            if (\Schema::hasColumns('users', ['compact_sidebar'])) {
                $user->compact_sidebar = ($data['compact_sidebar'] === 'On') ? 'on' : 'off';
            }
            $user->save();
        } catch (\Throwable $e) {
            // ignore
        }

        return redirect()->back()->with('success', 'Appearance updated successfully');
    }
}

