<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class UssdController extends Controller
{
    public function handle(Request $request)
    {
        $sessionId = $request->input('sessionId');
        $phoneNumber = $request->input('phoneNumber');
        $text = trim($request->input('text'));

        $cacheKey = "ussd_session_{$sessionId}";
        $session = Cache::get($cacheKey, ['level' => 0, 'data' => []]);

        $response = "";

        $user = User::where('phone', $phoneNumber)->first();

        switch ($session['level']) {
            case 0:
                if (!$user) {
                    $response = "CON Welcome to Terra USSD\nPlease enter your full name to register:";
                    $session['level'] = 1;
                } else {
                    $response = "CON Welcome, {$user->name}!\n";
                    $response .= "1. Check Balance\n";
                    $response .= "2. Send Feedback\n";
                    $response .= "3. Exit";
                    $session['level'] = 10;
                }
                break;

            case 1:
                $name = $text;
                $user = User::create([
                    'phone' => $phoneNumber,
                    'name' => $name,
                    'balance' => 0,
                ]);

                $response = "CON Hi {$name}, registration successful!\n";
                $response .= "1. Check Balance\n";
                $response .= "2. Send Feedback\n";
                $response .= "3. Exit";

                $session['level'] = 10;
                break;

            case 10:
                if ($text == "1") {
                    $response = "END Your balance is KES {$user->balance}";
                    Cache::forget($cacheKey);
                } elseif ($text == "2") {
                    $response = "CON Enter your feedback:";
                    $session['level'] = 11;
                } else {
                    $response = "END Goodbye!";
                    Cache::forget($cacheKey);
                }
                break;

            case 11:
                Feedback::create([
                    'user_id' => $user->id,
                    'message' => $text,
                ]);

                $response = "END Thank you for your feedback!";
                Cache::forget($cacheKey);
                break;
        }

        Cache::put($cacheKey, $session, 300);
        return response($response);
    }
}
