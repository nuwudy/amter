<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            $resumeUrl = Auth::user()->getNextIncompleteTrackUnitUrl();
            return redirect($resumeUrl ?: route('filament.student.pages.dashboard'));
        }

        return response()
            ->view('auth.register')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function register(Request $request)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'promo_code' => ['nullable', 'string', 'max:50'],
        ];

        if ($request->filled('password_confirmation')) {
            $rules['password'][] = 'confirmed';
        }

        $validated = $request->validate($rules, [
            'name.required' => 'ദയവായി നിങ്ങളുടെ പേര് നൽകുക (Please enter your name).',
            'email.required' => 'ദയവായി സാധുവായ ഇമെയിൽ നൽകുക (Please enter your email).',
            'email.unique' => 'ഈ ഇമെയിൽ ഇതിനകം രജിസ്റ്റർ ചെയ്തിട്ടുണ്ട് (This email is already registered).',
            'password.required' => 'ദയവായി പാസ്‌വേഡ് നൽകുക (Please enter a password).',
            'password.min' => 'പാസ്‌വേഡിന് കുറഞ്ഞത് 6 അക്ഷരങ്ങൾ ഉണ്ടായിരിക്കണം (Password must be at least 6 characters).',
            'password.confirmed' => 'പാസ്‌വേഡ് സ്ഥിരീകരണം പൊരുത്തപ്പെടുന്നില്ല (Passwords do not match).',
        ]);

        $promoCode = null;
        if (filled($validated['promo_code'] ?? null)) {
            $promoCode = PromoCode::findValidByCode($validated['promo_code']);
            if (!$promoCode) {
                return back()->withInput()->withErrors([
                    'promo_code' => 'ഈ പ്രൊമോ കോഡ് സാധുവല്ല അല്ലെങ്കിൽ കാലാവധി കഴിഞ്ഞു (Invalid or expired promo code).',
                ]);
            }
        }

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => strtolower(trim($validated['email'])),
                'password' => $validated['password'], // User model casts to hashed automatically
                'role' => 'student',
            ]);

            Log::info('Custom Auth: Registration successful', ['email' => $user->email]);

            Auth::login($user);
            $request->session()->regenerate();
            session()->flash('just_logged_in', true);
            \App\Http\Middleware\SingleDeviceLockdown::registerDevice($user, $request);

            if ($promoCode) {
                $promoCode->redeemForUser($user);
                session()->forget('grant_english_trial');

                return redirect()->route('filament.student.pages.dashboard')
                    ->with('success', "Promo code {$promoCode->code} applied! Your {$promoCode->trial_days}-Day Free Full Access Trial is now active.");
            }

            if (session()->pull('grant_english_trial')) {
                $trialDays = max(1, (int) config('services.promo.trial_days', 7));
                $user->grantEnglishTrial($trialDays);

                return redirect()->route('filament.student.pages.dashboard')
                    ->with('success', "You've unlocked a {$trialDays}-Day Free Full Access Trial to the English Course! Start learning now.");
            }

            // Redirect back to intended page or Movie-Platform Student Dashboard
            return redirect()->intended(route('filament.student.pages.dashboard'))
                ->with('success', 'സ്വാഗതം! നിങ്ങളുടെ ഫ്രീ അക്കൗണ്ട് വിജയകരമായി തയ്യാറായി. ഇപ്പോൾ കൂടുതൽ ക്ലാസ്സുകൾ ആസ്വദിക്കാം!');
        } catch (\Exception $e) {
            Log::error('Registration Error', ['error' => $e->getMessage()]);
            return back()->withInput()->withErrors(['email' => 'റജിസ്ട്രേഷൻ പരാജയപ്പെട്ടു. ദയവായി വീണ്ടും ശ്രമിക്കുക.']);
        }
    }
}
