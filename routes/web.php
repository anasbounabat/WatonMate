<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\TrafficController;

Route::view('/', 'welcome');

// DEV ROUTE: Quick Login
Route::get('/dev/login/{id}', function ($id) {
    if (!app()->environment('local')) abort(403);
    auth()->loginUsingId($id);
    return redirect('/snapmap');
});

Route::get('/dashboard', function () {
    return redirect()->route('snapmap');
})->middleware(['auth', 'verified'])->name('dashboard'); // Redirect legacy dashboard to snapmap


Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('snapmap', [TrafficController::class, 'snapmap'])
    ->middleware(['auth', 'verified'])
    ->name('snapmap');



Route::get('live-traffic', [TrafficController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('live-traffic');

Route::view('messages', 'messages')
    ->middleware(['auth', 'verified'])
    ->name('messages');

Route::view('social', 'social')
    ->middleware(['auth', 'verified'])
    ->name('social');

// INTERNAL API ROUTES (Moved from api.php to use Web Session)
Route::prefix('api')->middleware('auth')->group(function () {

    Route::get('/friends/locations', function (Request $request) {
        return $request->user()->friends()
            ->where('is_ghost', false)
            ->get()
            ->map(function ($friend) {
                return [
                    'id' => $friend->id,
                    'lat' => (float) $friend->latitude,
                    'lng' => (float) $friend->longitude,
                    'name' => $friend->name,
                    'avatar' => $friend->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($friend->name),
                    'destination' => $friend->current_destination,
                    'line' => $friend->current_line,
                    'wagon' => $friend->wagon_position,
                    'battery_level' => $friend->battery_level ?? 80,
                    'last_updated' => now()->toIso8601String(),
                ];
            });
    });

    Route::post('/user/wagon', function (Request $request) {
        try {
            $user = $request->user();
            $user->wagon_position = $request->input('wagon');
            $user->save();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error($e);
            return response()->json(['error' => 'Failed'], 500);
        }
    });

    // ALERTS API
    Route::get('/alerts', function (Request $request) {
        return \App\Models\Alert::with('user:id,name')
            ->where('created_at', '>=', now()->subMinutes(30))
            ->get();
    });

    Route::post('/alerts', function (Request $request) {
        $request->validate([
            'type' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        try {
            $alert = \App\Models\Alert::create([
                'user_id' => $request->user()->id,
                'type' => $request->type,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'description' => $request->description ?? null,
            ]);
            
            return response()->json(['success' => true, 'alert' => $alert]);
        } catch (\Exception $e) {
            \Log::error($e);
            return response()->json(['error' => 'Failed'], 500);
        }
    });

});

require __DIR__.'/auth.php';
