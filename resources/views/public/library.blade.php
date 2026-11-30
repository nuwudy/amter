@extends('layouts.public', ['nav_theme' => 'dark'])
@section('title', 'Spoken English Course Library (Malayalam to Fluent English) | Amter')
@section('meta_description', 'Explore Amter Spoken English course sessions: Basic English, Great Speeches, Documentaries, and daily fluency lessons designed for Malayalam speakers to speak as fluently as native English speakers.')
@section('meta_keywords', 'amter, amter spoken english, amter course library, spoken english malayalam classes, free spoken english lessons malayalam, learn english speaking kerala')

@section('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ItemList",
  "name": "Amter Spoken English Course Sessions (Malayalam to Fluent English)",
  "description": "Interactive Spoken English sessions designed for Malayalis to achieve native-like English fluency.",
  "numberOfItems": {{ $sessions->count() }},
  "itemListElement": [
    @foreach($sessions as $idx => $s)
    {
      "@@type": "ListItem",
      "position": {{ $idx + 1 }},
      "item": {
        "@@type": "Course",
        "name": @json($s->title),
        "description": @json($s->description ?: "Interactive Spoken English session ({$s->units_count} lessons) on Amter Spoken English."),
        "provider": {
          "@@id": "{{ url('/') }}/#organization"
        }
      }
    }{{ !$loop->last ? ',' : '' }}
    @endforeach
  ]
}
</script>
@endsection

@section('content')
@php
    $moduleNames = $sessions
        ->map(fn($s) => $s->module->name ?? 'Course')
        ->filter()
        ->unique()
        ->values();
@endphp

<style>
    .amter-lib-page {
        background-color: #090d16;
        background-image:
            radial-gradient(circle at 20% 0%, rgba(0, 194, 232, 0.14) 0%, transparent 45%),
            radial-gradient(circle at 80% 5%, rgba(99, 102, 241, 0.14) 0%, transparent 45%),
            linear-gradient(180deg, #0f172a 0%, #090d16 100%);
        min-height: 100vh;
        padding-top: 5.75rem;
        padding-bottom: 5rem;
        color: #f8fafc;
    }
    .amter-lib-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 1rem;
    }
    @media (min-width: 640px) {
        .amter-lib-container { padding: 0 1.5rem; }
    }
    @media (min-width: 1024px) {
        .amter-lib-container { padding: 0 2rem; }
    }

    /* Hero Spotlight Card */
    .amter-lib-hero {
        position: relative;
        border-radius: 1.75rem;
        overflow: hidden;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 65%, #0f172a 100%);
        border: 1.5px solid rgba(56, 189, 248, 0.35);
        box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7), 0 0 40px -10px rgba(0, 194, 232, 0.2);
        margin-bottom: 2.25rem;
    }
    .amter-lib-hero-inner {
        position: relative;
        z-index: 2;
        padding: 1.35rem;
        display: flex;
        flex-direction: column;
        gap: 1.35rem;
    }
    @media (min-width: 768px) {
        .amter-lib-hero-inner {
            flex-direction: row;
            align-items: center;
            padding: 2rem 2.25rem;
            gap: 2.25rem;
        }
    }
    .amter-lib-hero-poster {
        display: block;
        position: relative;
        width: 100%;
        height: 190px;
        border-radius: 1.25rem;
        overflow: hidden;
        flex-shrink: 0;
        background: #090d16;
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.65);
        text-decoration: none;
    }
    @media (min-width: 768px) {
        .amter-lib-hero-poster {
            width: 320px;
            height: 185px;
        }
    }
    @media (min-width: 1024px) {
        .amter-lib-hero-poster {
            width: 350px;
            height: 200px;
        }
    }
    .amter-lib-hero-poster picture,
    .amter-lib-hero-poster img,
    .amter-lib-card-poster picture,
    .amter-lib-card-poster img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        display: block !important;
        transition: transform 0.5s ease;
    }
    .amter-lib-hero-poster:hover img,
    .amter-lib-card:hover .amter-lib-card-poster img {
        transform: scale(1.06);
    }
    .amter-lib-play-circle {
        width: 54px;
        height: 54px;
        border-radius: 9999px;
        background: linear-gradient(135deg, #00c2e8 0%, #38bdf8 100%);
        color: #090d16;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(0, 194, 232, 0.55);
        transition: transform 0.25s ease;
    }
    .amter-lib-hero-poster:hover .amter-lib-play-circle {
        transform: scale(1.1);
    }

    /* Filter Pills & Toolbar */
    .amter-lib-toolbar {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.09);
    }
    @media (min-width: 768px) {
        .amter-lib-toolbar {
            flex-direction: row;
            align-items: flex-end;
            justify-content: space-between;
        }
    }
    .amter-lib-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.35rem;
    }
    .amter-lib-pill {
        padding: 0.45rem 0.95rem;
        border-radius: 9999px;
        font-size: 0.76rem;
        font-weight: 800;
        cursor: pointer;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: rgba(30, 41, 59, 0.7);
        color: #cbd5e1;
        transition: all 0.2s;
    }
    .amter-lib-pill:hover {
        background: rgba(51, 65, 85, 0.9);
        color: #ffffff;
    }
    .amter-lib-pill-active {
        background: linear-gradient(90deg, #00c2e8, #38bdf8) !important;
        color: #090d16 !important;
        border-color: transparent !important;
        box-shadow: 0 4px 14px rgba(0, 194, 232, 0.35);
    }

    /* Responsive 2 / 3 / 4 Column Movie Poster Grid */
    .amter-lib-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem;
    }
    @media (min-width: 640px) {
        .amter-lib-grid {
            gap: 1.25rem;
        }
    }
    @media (min-width: 768px) {
        .amter-lib-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    @media (min-width: 1100px) {
        .amter-lib-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.35rem;
        }
    }

    /* Movie Card */
    .amter-lib-card {
        background: #131c2e;
        border-radius: 1.25rem;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 12px 30px -8px rgba(0, 0, 0, 0.5);
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .amter-lib-card:hover {
        transform: translateY(-4px);
        border-color: rgba(56, 189, 248, 0.5);
        box-shadow: 0 18px 38px -10px rgba(0, 194, 232, 0.22);
    }
    .amter-lib-card-featured {
        border: 2px solid #00c2e8;
        box-shadow: 0 14px 35px -8px rgba(0, 194, 232, 0.3);
    }
    .amter-lib-card-poster {
        display: block;
        position: relative;
        width: 100%;
        height: 130px;
        overflow: hidden;
        background: #090d16;
        text-decoration: none;
    }
    @media (min-width: 640px) {
        .amter-lib-card-poster {
            height: 158px;
        }
    }
    .amter-lib-card-body {
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        flex: 1;
        justify-content: space-between;
        gap: 0.75rem;
    }
    @media (min-width: 640px) {
        .amter-lib-card-body {
            padding: 1rem 1.05rem;
        }
    }
    .amter-lib-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        width: 100%;
        padding: 0.6rem 0.75rem;
        border-radius: 0.75rem;
        background: linear-gradient(90deg, #00c2e8 0%, #38bdf8 100%);
        color: #090d16;
        font-size: 0.72rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        text-decoration: none;
        transition: filter 0.2s, transform 0.15s;
    }
    .amter-lib-btn-primary:hover {
        filter: brightness(1.08);
    }
    .amter-lib-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        width: 100%;
        padding: 0.48rem 0.75rem;
        border-radius: 0.75rem;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #e2e8f0;
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        cursor: pointer;
        transition: background 0.2s;
    }
    .amter-lib-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.14);
    }
</style>

<div x-data="movieLibraryHandler(@js($sessionsModalData ?? []))" class="amter-lib-page">
    <div class="amter-lib-container">

        {{-- 1. HERO SPOTLIGHT BANNER: Last Class Attended (or Featured Free Session for First-Comers) --}}
        {{-- 1. LEAN CONTINUE WHERE YOU LEFT OFF STRIP --}}
        @if(isset($heroSession) && $heroSession)
            @php
                $heroUnit = $heroSession->resume_unit;
                $heroRawTitle = trim((string) ($heroUnit?->title ?? '1'));
                $heroLessonLabel = ctype_digit($heroRawTitle) ? "Lesson {$heroRawTitle}" : $heroRawTitle;
            @endphp
            <div style="max-width: 860px; margin: 0 auto 1.25rem auto; border-radius: 1rem; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: 1.5px solid rgba(56, 189, 248, 0.45); padding: 0.65rem 0.85rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 12px 28px -10px rgba(0, 194, 232, 0.22);">
                <a href="{{ $heroSession->target_url }}" @if($heroSession->target_onclick) onclick="{!! $heroSession->target_onclick !!}" @endif
                   style="width: 56px; height: 42px; border-radius: 0.65rem; overflow: hidden; flex-shrink: 0; background: #090d16; display: block;">
                    @if($heroSession->thumbnail_path)
                        <x-image :src="$heroSession->thumbnail_path" :width="120" :height="90" alt="{{ $heroSession->title }}" style="width: 100%; height: 100%; object-fit: cover; display: block;" />
                    @endif
                </a>
                <a href="{{ $heroSession->target_url }}" @if($heroSession->target_onclick) onclick="{!! $heroSession->target_onclick !!}" @endif
                   style="flex: 1; min-width: 0; text-decoration: none;">
                    <div style="font-size: 0.64rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.06em; color: #38bdf8;">
                        {{ $hasHistory ? '● Continue Where You Left Off' : '● Start Free' }}
                    </div>
                    <div style="font-size: 0.94rem; font-weight: 800; color: #ffffff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $heroSession->title }}
                    </div>
                    <div style="font-size: 0.7rem; color: #94a3b8; font-weight: 600;">
                        {{ $heroLessonLabel }}
                        @if($heroSession->progress_percent > 0)
                            &bull; {{ $heroSession->progress_percent }}%
                        @endif
                    </div>
                </a>
                <a href="{{ $heroSession->target_url }}" @if($heroSession->target_onclick) onclick="{!! $heroSession->target_onclick !!}" @endif
                   style="flex-shrink: 0; padding: 0.45rem 0.9rem; border-radius: 9999px; background: #00c2e8; color: #090d16; font-size: 0.74rem; font-weight: 900; text-decoration: none; white-space: nowrap;">
                    ▶ Resume
                </a>
            </div>
        @endif

        {{-- 2. LEAN LIBRARY HEADER & SEARCH --}}
        <div id="courses" style="max-width: 860px; margin: 0 auto;">
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.65rem; margin-bottom: 0.85rem;">
                <h2 style="font-size: 1.35rem; font-weight: 900; color: #ffffff; margin: 0;">Classes</h2>

                <div style="display: flex; align-items: center; gap: 0.5rem; flex: 1; justify-content: flex-end; min-width: 220px;">
                    <div style="position: relative; flex: 1; max-width: 240px;">
                        <input type="text"
                               x-model="searchQuery"
                               placeholder="Search classes..."
                               style="width: 100%; padding: 0.42rem 0.8rem 0.42rem 1.95rem; border-radius: 9999px; background: rgba(30, 41, 59, 0.85); border: 1px solid rgba(255,255,255,0.14); color: #ffffff; font-size: 0.78rem; outline: none;">
                        <svg style="position: absolute; left: 0.7rem; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; color: #94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <a href="{{ auth()->check() ? route('filament.student.pages.dashboard') : route('public.play-area') }}" style="padding: 0.42rem 0.85rem; background: rgba(30, 41, 59, 0.9); color: #e2e8f0; border-radius: 9999px; font-weight: 800; font-size: 0.75rem; border: 1px solid rgba(255,255,255,0.15); text-decoration: none; white-space: nowrap;">
                        Play Area
                    </a>
                </div>
            </div>

            @guest
                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.6rem; margin-bottom: 0.9rem;">
                    <a href="{{ route('login') }}" style="display: flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.6rem 0.9rem; border-radius: 0.95rem; background: #131c2e; border: 1px solid rgba(56,189,248,0.35); color: #ffffff; font-size: 0.82rem; font-weight: 800; text-decoration: none;">
                        <span>🔑</span>
                        <span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" style="display: flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.6rem 0.9rem; border-radius: 0.95rem; background: linear-gradient(135deg, #f97316 0%, #ec4899 100%); color: #ffffff; font-size: 0.82rem; font-weight: 800; text-decoration: none; box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.45);">
                        <span>🚀</span>
                        <span>Register Free</span>
                    </a>
                </div>
            @endguest

            {{-- Compact Filter Pills (All vs Free only — no module clutter) --}}
            <div class="amter-lib-pills" style="margin-bottom: 0.9rem;">
                <button type="button" @click="selectedCategory = 'all'"
                        class="amter-lib-pill"
                        :class="selectedCategory === 'all' ? 'amter-lib-pill-active' : ''">
                    All Classes ({{ $sessions->count() }})
                </button>
                <button type="button" @click="selectedCategory = 'free'"
                        class="amter-lib-pill"
                        :class="selectedCategory === 'free' ? 'amter-lib-pill-active' : ''">
                    🎁 Free Classes
                </button>
            </div>

            {{-- 3. LEAN HORIZONTAL TITLE STRIPS (Grouped by Module when named, ordered by Admin sort_order) --}}
            @php
                $groupedByModule = $sessions->groupBy(fn($s) => $s->module->name ?? 'Unnamed');
                $showModuleHeaders = $groupedByModule->keys()->reject(fn($name) => strtolower((string) $name) === 'unnamed')->isNotEmpty();
            @endphp
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                @forelse($groupedByModule as $modName => $modSessions)
                    @if($showModuleHeaders)
                        <div style="padding: 0.75rem 0.25rem 0.2rem 0.25rem; font-size: 0.72rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.08em; color: #38bdf8;">
                            {{ $modName }}
                        </div>
                    @endif
                    @foreach($modSessions as $session)
                    @php
                        $sessionFreeCount = $session->units->filter(fn($u) => $u->is_published && ($u->is_free_sample || $u->is_registered_only))->count();
                        $modTitle = $session->module->name ?? 'Unnamed';
                    @endphp
                    <div x-show="matchesFilter(@js($session->title), @js($modTitle), {{ $sessionFreeCount > 0 ? 'true' : 'false' }})">
                        <div style="display: flex; flex-direction: row; align-items: center; flex-wrap: nowrap; gap: 0.7rem; padding: 0.5rem 0.75rem; border-radius: 0.9rem; background: {{ $session->is_last_attended ? 'rgba(0, 194, 232, 0.1)' : '#131c2e' }}; border: {{ $session->is_last_attended ? '1.5px solid #00c2e8' : '1px solid rgba(255,255,255,0.09)' }};">

                            {{-- Left Small Thumbnail --}}
                            <a href="{{ $session->target_url }}" @if($session->target_onclick) onclick="{!! $session->target_onclick !!}" @endif
                               style="width: 48px; height: 38px; border-radius: 0.55rem; overflow: hidden; flex-shrink: 0; background: #090d16; display: block;">
                                @if($session->thumbnail_path)
                                    <x-image :src="$session->thumbnail_path"
                                             :width="96"
                                             :height="76"
                                             alt="{{ $session->title }}"
                                             style="width: 100%; height: 100%; object-fit: cover; display: block;" />
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 0.6rem; font-weight: 900; text-transform: uppercase;">
                                        amter
                                    </div>
                                @endif
                            </a>

                            {{-- Middle: Lean Single-Line Title --}}
                            <a href="{{ $session->target_url }}" @if($session->target_onclick) onclick="{!! $session->target_onclick !!}" @endif
                               style="flex: 1 1 0%; min-width: 0; font-size: 0.9rem; font-weight: 800; color: #ffffff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-decoration: none; display: block;">
                                {{ $session->title }}
                            </a>

                            {{-- Right: Optional Free Pill + Arrow --}}
                            <div style="display: flex; flex-direction: row; align-items: center; gap: 0.45rem; flex-shrink: 0;">
                                @if($sessionFreeCount > 0)
                                    <span style="background: #10b981; color: #ffffff; padding: 0.14rem 0.45rem; border-radius: 9999px; font-size: 0.62rem; font-weight: 900; text-transform: uppercase; white-space: nowrap;">
                                        Free
                                    </span>
                                @endif
                                <a href="{{ $session->target_url }}" @if($session->target_onclick) onclick="{!! $session->target_onclick !!}" @endif
                                   style="width: 28px; height: 28px; border-radius: 9999px; background: rgba(0, 194, 232, 0.16); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 0.85rem; text-decoration: none;">
                                    →
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @empty
                    <div style="padding: 3rem 1.5rem; text-align: center; background: rgba(255,255,255,0.03); border-radius: 1.25rem; border: 1px solid rgba(255,255,255,0.08);">
                        <h3 style="font-size: 1.2rem; font-weight: 900; color: #ffffff; margin: 0;">New Courses Incoming</h3>
                        <p style="margin-top: 0.4rem; color: #94a3b8; font-size: 0.85rem;">We are preparing new interactive sessions. Check back shortly!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 4. NETFLIX-STYLE EPISODES / LESSONS MODAL DRAWER --}}
    <template x-teleport="body">
        <div x-show="modalOpen"
             x-cloak
             @keydown.escape.window="modalOpen = false"
             style="position: fixed; inset: 0; z-index: 99999; display: flex; align-items: center; justify-content: center; padding: 1rem;">
            {{-- Backdrop --}}
            <div style="position: fixed; inset: 0; background: rgba(9, 13, 22, 0.86); backdrop-filter: blur(10px);" @click="modalOpen = false"></div>

            {{-- Modal Box --}}
            <div x-show="activeSession"
                 style="position: relative; z-index: 10; width: 100%; max-width: 620px; background: #0f172a; border: 1px solid rgba(255,255,255,0.16); border-radius: 1.5rem; box-shadow: 0 25px 60px rgba(0,0,0,0.85); overflow: hidden; display: flex; flex-direction: column; max-height: 84vh; color: #ffffff;">

                {{-- Modal Header --}}
                <div style="padding: 1.25rem 1.5rem; background: #090d16; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem;">
                    <div>
                        <span style="font-size: 0.68rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.08em; color: #38bdf8; display: block;" x-text="activeSession?.module"></span>
                        <h3 style="font-size: 1.3rem; font-weight: 900; color: #ffffff; margin: 0.15rem 0;" x-text="activeSession?.title"></h3>
                        <p style="font-size: 0.76rem; color: #94a3b8; margin: 0;">
                            <span x-text="activeSession?.completed"></span> of <span x-text="activeSession?.total"></span> lessons completed (<span x-text="activeSession?.percent"></span>%)
                        </p>
                    </div>
                    <button type="button" @click="modalOpen = false" style="width: 34px; height: 34px; border-radius: 9999px; background: rgba(255,255,255,0.1); border: none; color: #cbd5e1; font-weight: 800; cursor: pointer;">
                        ✕
                    </button>
                </div>

                {{-- Filter / Jump Input --}}
                <div style="padding: 0.75rem 1.5rem; background: rgba(30, 41, 59, 0.55); border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 0.6rem;">
                    <svg style="width: 15px; height: 15px; color: #94a3b8; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text"
                           x-model="episodeFilter"
                           placeholder="Jump to lesson number (e.g. 56) or title..."
                           style="width: 100%; background: transparent; border: none; outline: none; font-size: 0.88rem; color: #ffffff;">
                    <button x-show="episodeFilter" type="button" @click="episodeFilter = ''" style="background: transparent; border: none; font-size: 0.75rem; color: #38bdf8; cursor: pointer; font-weight: 700;">Clear</button>
                </div>

                {{-- Episodes List --}}
                <div style="padding: 1rem 1.25rem; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 0.5rem;">
                    <template x-for="ep in filteredEpisodes" :key="ep.id">
                        <div @click="handleEpisodeClick(ep)"
                             style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.8rem 1rem; border-radius: 1rem; cursor: pointer; transition: background 0.15s;"
                             :style="ep.current ? 'background: rgba(0, 194, 232, 0.15); border: 1px solid rgba(56, 189, 248, 0.5);' : 'background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);'">
                            <div style="display: flex; align-items: center; gap: 0.8rem; min-width: 0;">
                                <div style="width: 34px; height: 34px; border-radius: 0.65rem; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 0.76rem; flex-shrink: 0;"
                                     :style="ep.completed ? 'background: #10b981; color: #090d16;' : (ep.current ? 'background: #00c2e8; color: #090d16;' : 'background: #1e293b; color: #cbd5e1;')">
                                    <span x-show="ep.completed">✓</span>
                                    <span x-show="!ep.completed" x-text="ep.order"></span>
                                </div>
                                <div style="min-width: 0;">
                                    <div style="font-size: 0.9rem; font-weight: 800; color: #ffffff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" x-text="ep.title"></div>
                                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">
                                        <span x-show="ep.current" style="color: #38bdf8; font-weight: 800;">● Up Next</span>
                                        <span x-show="ep.completed" style="color: #34d399; font-weight: 800;">Mastered</span>
                                        <span x-show="!ep.completed && !ep.current">Interactive Lesson</span>
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0;">
                                <span x-show="ep.free_guest" style="padding: 0.18rem 0.5rem; border-radius: 9999px; background: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.35); font-size: 0.62rem; font-weight: 900; text-transform: uppercase;">Free</span>
                                <span x-show="!ep.free_guest && ep.free_registered" style="padding: 0.18rem 0.5rem; border-radius: 9999px; background: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.35); font-size: 0.62rem; font-weight: 900; text-transform: uppercase;">Free Account</span>
                                <a x-show="ep.edit_url"
                                   :href="ep.edit_url"
                                   @click.stop
                                   style="padding: 0.38rem 0.7rem; border-radius: 0.65rem; font-size: 0.68rem; font-weight: 900; text-transform: uppercase; background: #f59e0b; color: #090d16; text-decoration: none;">
                                    ✎ Edit
                                </a>
                                <span style="padding: 0.4rem 0.8rem; border-radius: 0.65rem; font-size: 0.7rem; font-weight: 900; text-transform: uppercase;"
                                      :style="ep.current ? 'background: #00c2e8; color: #090d16;' : 'background: rgba(255,255,255,0.1); color: #ffffff;'">
                                    Play ▶
                                </span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function movieLibraryHandler(sessionsData) {
        return {
            sessions: sessionsData || {},
            modalOpen: false,
            activeSession: null,
            episodeFilter: '',
            selectedCategory: 'all',
            searchQuery: '',

            matchesFilter(title, modName, hasFree) {
                if (this.selectedCategory === 'free' && !hasFree) {
                    return false;
                }
                if (this.selectedCategory !== 'all' && this.selectedCategory !== 'free' && modName !== this.selectedCategory) {
                    return false;
                }
                const q = this.searchQuery.trim().toLowerCase();
                if (q && !String(title).toLowerCase().includes(q) && !String(modName).toLowerCase().includes(q)) {
                    return false;
                }
                return true;
            },

            openSessionModal(sessionId) {
                this.activeSession = this.sessions[sessionId] || null;
                this.episodeFilter = '';
                if (this.activeSession) {
                    this.modalOpen = true;
                }
            },

            get filteredEpisodes() {
                if (!this.activeSession || !this.activeSession.episodes) return [];
                const q = this.episodeFilter.trim().toLowerCase();
                if (!q) return this.activeSession.episodes;
                return this.activeSession.episodes.filter(ep =>
                    String(ep.order) === q ||
                    ep.title.toLowerCase().includes(q)
                );
            },

            handleEpisodeClick(ep) {
                if (ep.action === 'register') {
                    this.modalOpen = false;
                    if (typeof openRegisterModal === 'function') {
                        openRegisterModal();
                    } else {
                        window.location.href = '{{ route("register") }}';
                    }
                    return;
                }
                if (ep.action === 'pricing') {
                    if (confirm('Select a plan and get unlimited access to all classes.')) {
                        window.location.href = ep.url;
                    }
                    return;
                }
                window.location.href = ep.url;
            }
        };
    }
</script>
@endsection
