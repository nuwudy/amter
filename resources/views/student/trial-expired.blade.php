@extends('layouts.public', ['nav_theme' => 'dark'])
@section('title', 'Free Trial Ended - Continue Your English Journey')
@section('meta_description', 'Your 7-day free trial has ended. Upgrade with Razorpay to unlock full access and continue where you left off.')

@section('content')
<div class="py-24 sm:py-32 bg-slate-900 min-h-screen flex items-center justify-center relative overflow-hidden px-4">
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[-15%] left-[-10%] w-[45vw] h-[45vw] rounded-full bg-gradient-to-br from-amber-500/20 to-rose-600/10 blur-3xl"></div>
        <div class="absolute bottom-[-15%] right-[-10%] w-[45vw] h-[45vw] rounded-full bg-gradient-to-tl from-indigo-500/20 to-cyan-500/10 blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-xl w-full bg-slate-800/80 backdrop-blur-xl border border-slate-700/80 rounded-3xl p-8 sm:p-10 text-center shadow-2xl">
        <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-amber-500/15 border border-amber-400/30 flex items-center justify-center text-3xl">
            ⏳
        </div>

        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-400/30 text-amber-300 text-xs font-bold uppercase tracking-wider mb-4">
            Free Trial Ended
        </span>

        <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight mb-3">
            Ready to Keep Speaking English?
        </h1>

        <p class="text-slate-300 text-sm sm:text-base leading-relaxed mb-7">
            Your free full-access trial has ended, but all your completed lessons and progress are safely saved. Upgrade now to unlock every lesson, AI voice practice, and story unit.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('pricing') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 hover:brightness-110 text-white font-extrabold text-base shadow-lg shadow-indigo-500/30 transition-all no-underline">
                <span>Pay with Razorpay to Continue</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>

            <a href="{{ route('filament.student.pages.dashboard') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-4 rounded-2xl bg-slate-700/60 hover:bg-slate-700 text-slate-200 font-bold text-sm border border-slate-600 transition-all no-underline">
                Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
