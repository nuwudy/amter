@extends('layouts.public', ['nav_theme' => 'dark'])
@section('title', 'Your Play Area | Amter Spoken English')
@section('meta_description', 'Jump into your Amter Spoken English Play Area: Classes, Reviews, Plans, Points, Login, and Register Free.')

@section('content')
@php
    $heroSession = $heroSession ?? null;
    $resumeUrl = $heroSession?->target_url ?? route('public.library');
@endphp

<style>
    html, body {
        overflow-x: hidden !important;
        max-width: 100% !important;
    }
</style>

<div style="width: 100%; max-width: 100vw; min-height: 100dvh; overflow-x: hidden; box-sizing: border-box; touch-action: pan-y; background: radial-gradient(circle at 20% 0%, rgba(0,194,232,0.16) 0%, transparent 45%), radial-gradient(circle at 80% 10%, rgba(99,102,241,0.16) 0%, transparent 45%), linear-gradient(180deg, #0f172a 0%, #090d16 100%); padding: 4.5rem 0.85rem 5.25rem 0.85rem; color: #f8fafc;">
    <div style="width: 100%; max-width: 720px; margin: 0 auto; display: flex; flex-direction: column; gap: 0.7rem; box-sizing: border-box;">

        {{-- Compact Play Area Header --}}
        <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 0.5rem; min-width: 0;">
            <h1 style="margin: 0; font-size: 1.25rem; font-weight: 900; color: #ffffff; letter-spacing: -0.01em; min-width: 0;">
                Ready to Speak English?
            </h1>
            <span style="font-size: 0.66rem; font-weight: 900; letter-spacing: 0.1em; text-transform: uppercase; color: #38bdf8; white-space: nowrap; flex-shrink: 0;">
                PLAY AREA
            </span>
        </div>

        {{-- Compact 1-Tap Continue Banner --}}
        <a href="{{ $resumeUrl }}" style="width: 100%; min-width: 0; box-sizing: border-box; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.75rem 0.95rem; border-radius: 1.15rem; background: linear-gradient(135deg, #0891b2 0%, #4f46e5 100%); color: #ffffff; text-decoration: none; box-shadow: 0 14px 32px -12px rgba(8, 145, 178, 0.45); border: 1px solid rgba(255,255,255,0.2);">
            <div style="min-width: 0; flex: 1;">
                <div style="font-size: 0.64rem; font-weight: 900; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.9;">
                    ▶ Start Playing Now
                </div>
                <div style="font-size: 0.98rem; font-weight: 900; margin-top: 0.1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $heroSession?->title ?? 'Start Your First Free Lesson' }}
                </div>
            </div>
            <div style="flex-shrink: 0; width: 36px; height: 36px; border-radius: 9999px; background: rgba(255,255,255,0.22); display: flex; align-items: center; justify-content: center; font-size: 1rem; font-weight: 900;">
                →
            </div>
        </a>

        {{-- Compact App-Like Widget Grid (All 6 visible without scrolling) --}}
        <div style="width: 100%; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.55rem; box-sizing: border-box;">
            {{-- 1. Classes --}}
            <a href="{{ route('public.library') }}" style="min-width: 0; overflow: hidden; box-sizing: border-box; background: #131c2e; border: 1px solid rgba(56,189,248,0.28); border-radius: 1.05rem; padding: 0.7rem 0.75rem; text-decoration: none; color: #ffffff; display: flex; align-items: center; gap: 0.55rem;">
                <div style="width: 34px; height: 34px; flex-shrink: 0; border-radius: 0.75rem; background: rgba(56,189,248,0.16); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                    📚
                </div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 0.86rem; font-weight: 900; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Classes</div>
                    <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 0.12rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ ($sessions ?? collect())->count() }} sessions</div>
                </div>
            </a>

            {{-- 2. Reviews --}}
            <a href="{{ url('/?review=1#reviews') }}" style="min-width: 0; overflow: hidden; box-sizing: border-box; background: #131c2e; border: 1px solid rgba(16,185,129,0.28); border-radius: 1.05rem; padding: 0.7rem 0.75rem; text-decoration: none; color: #ffffff; display: flex; align-items: center; gap: 0.55rem;">
                <div style="width: 34px; height: 34px; flex-shrink: 0; border-radius: 0.75rem; background: rgba(16,185,129,0.16); color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                    💬
                </div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 0.86rem; font-weight: 900; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Reviews</div>
                    <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 0.12rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Student stories</div>
                </div>
            </a>

            {{-- 3. Plans --}}
            <a href="{{ route('pricing') }}" style="min-width: 0; overflow: hidden; box-sizing: border-box; background: #131c2e; border: 1px solid rgba(251,191,36,0.28); border-radius: 1.05rem; padding: 0.7rem 0.75rem; text-decoration: none; color: #ffffff; display: flex; align-items: center; gap: 0.55rem;">
                <div style="width: 34px; height: 34px; flex-shrink: 0; border-radius: 0.75rem; background: rgba(251,191,36,0.16); color: #fbbf24; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                    👑
                </div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 0.86rem; font-weight: 900; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Plans</div>
                    <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 0.12rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Full access</div>
                </div>
            </a>

            {{-- 4. Points --}}
            <a href="{{ route('login') }}" style="min-width: 0; overflow: hidden; box-sizing: border-box; background: #131c2e; border: 1px solid rgba(168,85,247,0.28); border-radius: 1.05rem; padding: 0.7rem 0.75rem; text-decoration: none; color: #ffffff; display: flex; align-items: center; gap: 0.55rem;">
                <div style="width: 34px; height: 34px; flex-shrink: 0; border-radius: 0.75rem; background: rgba(168,85,247,0.16); color: #c084fc; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                    ⭐
                </div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 0.86rem; font-weight: 900; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Points &amp; XP</div>
                    <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 0.12rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Track streaks</div>
                </div>
            </a>

            {{-- 5. Login --}}
            <a href="{{ route('login') }}" style="min-width: 0; overflow: hidden; box-sizing: border-box; background: #131c2e; border: 1px solid rgba(56,189,248,0.35); border-radius: 1.05rem; padding: 0.7rem 0.75rem; text-decoration: none; color: #ffffff; display: flex; align-items: center; gap: 0.55rem;">
                <div style="width: 34px; height: 34px; flex-shrink: 0; border-radius: 0.75rem; background: rgba(56,189,248,0.16); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                    🔑
                </div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 0.86rem; font-weight: 900; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Login</div>
                    <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 0.12rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Sign in</div>
                </div>
            </a>

            {{-- 6. Register Free --}}
            <a href="{{ route('register') }}" style="min-width: 0; overflow: hidden; box-sizing: border-box; background: linear-gradient(135deg, rgba(249,115,22,0.18), rgba(236,72,153,0.18)); border: 1px solid rgba(249,115,22,0.45); border-radius: 1.05rem; padding: 0.7rem 0.75rem; text-decoration: none; color: #ffffff; display: flex; align-items: center; gap: 0.55rem;">
                <div style="width: 34px; height: 34px; flex-shrink: 0; border-radius: 0.75rem; background: rgba(249,115,22,0.22); color: #fb923c; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                    🚀
                </div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 0.86rem; font-weight: 900; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Register Free</div>
                    <div style="font-size: 0.68rem; color: #fdba74; margin-top: 0.12rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Save progress</div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
