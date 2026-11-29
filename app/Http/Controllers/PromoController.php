<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function englishTrial(Request $request)
    {
        $trialDays = max(1, (int) config('services.promo.trial_days', 7));

        if (auth()->check()) {
            $user = auth()->user();

            if (!$user->isPaid()) {
                $user->grantEnglishTrial($trialDays);

                return redirect()
                    ->route('filament.student.pages.dashboard')
                    ->with('success', "You've unlocked a {$trialDays}-Day Free Full Access Trial to the English Course!");
            }

            return redirect()
                ->route('filament.student.pages.dashboard')
                ->with('info', 'You already have active access to the English Course.');
        }

        session(['grant_english_trial' => true]);

        return redirect()->route('register');
    }

    public function trialExpired()
    {
        $user = auth()->user();

        if ($user && $user->isPaid()) {
            return redirect()->route('filament.student.pages.dashboard');
        }

        return view('student.trial-expired');
    }
}
