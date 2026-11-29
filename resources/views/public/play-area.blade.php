@extends('layouts.public', ['nav_theme' => 'dark'])
@section('title', 'Your Play Area | Amter Spoken English')
@section('meta_description', 'Jump into your Amter Spoken English Play Area: Classes, Review, Plans, Points, and Storybook practice.')

@section('content')
@php
    $heroSession = $heroSession ?? null;
    $resumeUrl = $heroSession?->target_url ?? route('public.library');
    $storySession = ($sessions ?? collect())->first(fn($s) => str_contains(strtolower($s->title ?? ''), 'water') || str_contains(strtolower($s->title ?? ''), 'story'));
    $storyUrl = $storySession?->target_url ?? route('public.library');
@endphp

<div style="min-height: 100vh; background: radial-gradient(circle at 20% 0%, rgba(0,194,232,0.16) 0%, transparent 45%), radial-gradient(circle at 80% 10%, rgba(99,102,241,0.16) 0%, transparent 45%), linear-gradient(180deg, #0f172a 0%, #090d16 100%); padding: 6rem 1rem 4rem 1rem; color: #f8fafc;">
    <div style="max-width: 720px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.25rem;">

        {{-- Play Area Header --}}
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <div>
                <span style="display: inline-block; font-size: 0.72rem; font-weight: 900; letter-spacing: 0.12em; text-transform: uppercase; color: #38bdf8;">
                    AMTER PLAY AREA
                </span>
                <h1 style="margin: 0.2rem 0 0 0; font-size: 1.75rem; font-weight: 900; color: #ffffff;">
                    Ready to Speak English?
                </h1>
            </div>
            <a href="{{ route('login') }}" style="padding: 0.55rem 1.1rem; border-radius: 9999px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18); color: #ffffff; font-size: 0.8rem; font-weight: 800; text-decoration: none;">
                Sign In / Save XP
            </a>
        </div>

        {{-- Top 1-Tap Continue Banner --}}
        <a href="{{ $resumeUrl }}" style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.2rem 1.35rem; border-radius: 1.5rem; background: linear-gradient(135deg, #0891b2 0%, #4f46e5 100%); color: #ffffff; text-decoration: none; box-shadow: 0 18px 40px -12px rgba(8, 145, 178, 0.45); border: 1px solid rgba(255,255,255,0.2);">
            <div style="min-width: 0;">
                <div style="font-size: 0.7rem; font-weight: 900; letter-spacing: 0.1em; text-transform: uppercase; opacity: 0.9;">
                    ▶ Start Playing Now
                </div>
                <div style="font-size: 1.15rem; font-weight: 900; margin-top: 0.2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $heroSession?->title ?? 'Start Your First Free Lesson' }}
                </div>
            </div>
            <div style="flex-shrink: 0; width: 44px; height: 44px; border-radius: 9999px; background: rgba(255,255,255,0.22); display: flex; align-items: center; justify-content: center; font-size: 1.15rem; font-weight: 900;">
                →
            </div>
        </a>

        {{-- App-Like Widget Grid (2 columns mobile, 3 desktop) --}}
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.9rem;">
            {{-- 1. Classes --}}
            <a href="{{ route('public.library') }}" style="background: #131c2e; border: 1px solid rgba(56,189,248,0.28); border-radius: 1.4rem; padding: 1.25rem; text-decoration: none; color: #ffffff; display: flex; flex-direction: column; gap: 0.65rem; transition: transform 0.2s;">
                <div style="width: 48px; height: 48px; border-radius: 1rem; background: rgba(56,189,248,0.16); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    📚
                </div>
                <div>
                    <div style="font-size: 1.05rem; font-weight: 900;">Classes</div>
                    <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 0.15rem;">{{ ($sessions ?? collect())->count() }} bite-sized sessions</div>
                </div>
            </a>

            {{-- 2. Reviews --}}
            <a href="{{ url('/?review=1#reviews') }}" style="background: #131c2e; border: 1px solid rgba(16,185,129,0.28); border-radius: 1.4rem; padding: 1.25rem; text-decoration: none; color: #ffffff; display: flex; flex-direction: column; gap: 0.65rem;">
                <div style="width: 48px; height: 48px; border-radius: 1rem; background: rgba(16,185,129,0.16); color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    💬
                </div>
                <div>
                    <div style="font-size: 1.05rem; font-weight: 900;">Reviews</div>
                    <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 0.15rem;">Read &amp; write reviews</div>
                </div>
            </a>

            {{-- 3. Plans --}}
            <a href="{{ route('pricing') }}" style="background: #131c2e; border: 1px solid rgba(251,191,36,0.28); border-radius: 1.4rem; padding: 1.25rem; text-decoration: none; color: #ffffff; display: flex; flex-direction: column; gap: 0.65rem;">
                <div style="width: 48px; height: 48px; border-radius: 1rem; background: rgba(251,191,36,0.16); color: #fbbf24; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    👑
                </div>
                <div>
                    <div style="font-size: 1.05rem; font-weight: 900;">Plans</div>
                    <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 0.15rem;">Unlock full access</div>
                </div>
            </a>

            {{-- 4. Points --}}
            <a href="{{ route('login') }}" style="background: #131c2e; border: 1px solid rgba(168,85,247,0.28); border-radius: 1.4rem; padding: 1.25rem; text-decoration: none; color: #ffffff; display: flex; flex-direction: column; gap: 0.65rem;">
                <div style="width: 48px; height: 48px; border-radius: 1rem; background: rgba(168,85,247,0.16); color: #c084fc; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    ⭐
                </div>
                <div>
                    <div style="font-size: 1.05rem; font-weight: 900;">Points &amp; XP</div>
                    <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 0.15rem;">Sign in to track streaks</div>
                </div>
            </a>

            {{-- 5. Storybook --}}
            <a href="{{ $storyUrl }}" style="background: #131c2e; border: 1px solid rgba(245,158,11,0.28); border-radius: 1.4rem; padding: 1.25rem; text-decoration: none; color: #ffffff; display: flex; flex-direction: column; gap: 0.65rem;">
                <div style="width: 48px; height: 48px; border-radius: 1rem; background: rgba(245,158,11,0.16); color: #fbbf24; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    📖
                </div>
                <div>
                    <div style="font-size: 1.05rem; font-weight: 900;">Storybook</div>
                    <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 0.15rem;">Read &amp; speak stories</div>
                </div>
            </a>

            {{-- 6. Register Free --}}
            <a href="{{ route('register') }}" style="background: #131c2e; border: 1px solid rgba(255,255,255,0.14); border-radius: 1.4rem; padding: 1.25rem; text-decoration: none; color: #ffffff; display: flex; flex-direction: column; gap: 0.65rem;">
                <div style="width: 48px; height: 48px; border-radius: 1rem; background: rgba(255,255,255,0.1); color: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    🚀
                </div>
                <div>
                    <div style="font-size: 1.05rem; font-weight: 900;">Free Account</div>
                    <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 0.15rem;">Save progress &amp; XP</div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
