<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineReel — Movie Catalog</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { poppins: ['Poppins', 'sans-serif'] },
                    colors: {
                        gold:  '#e8b84b',
                        deep:  '#080c14',
                        card:  '#0d1526',
                        muted: '#7a8499',
                    }
                }
            }
        }
    </script>

    <style>
        * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }

        .hero-gradient {
            background:
                linear-gradient(to right,  rgba(8,12,20,1) 0%, rgba(8,12,20,.82) 38%, rgba(8,12,20,.1) 72%, transparent 100%),
                linear-gradient(to top,    rgba(8,12,20,1) 0%, rgba(8,12,20,.25) 20%, transparent 50%);
        }

        .film-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
        }

        .film-thumb {
            position: relative;
            cursor: pointer;
        }
        .film-thumb:hover {
            z-index: 50;
        }

        .poster-wrap {
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            aspect-ratio: 2/3;
            background: #0d1526;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
            z-index: 10;
        }

        .poster-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .4s cubic-bezier(.4,0,.2,1);
        }

        .poster-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(8,12,20,.85);
            backdrop-filter: blur(8px);
            border-radius: 999px;
            padding: 4px 10px 4px 8px;
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 600;
            color: #e8b84b;
            pointer-events: none;
        }

        .rank-num {
            position: absolute;
            bottom: -6px;
            left: -16px;
            font-size: 120px;
            font-weight: 900;
            line-height: 0.75;
            letter-spacing: -4px;
            color: transparent;
            -webkit-text-stroke: 2px #e8b84b;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.6);
            z-index: 20;
            pointer-events: none;
            user-select: none;
        }

        .hover-card {
            position: absolute;
            top: 0;
            left: 0;
            width: 320px;
            background: #0d1526;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            box-shadow: 0 30px 70px rgba(0,0,0,.9), 0 12px 24px rgba(0,0,0,.6);
            z-index: 60;
            overflow: hidden;
            opacity: 0;
            transform: scale(.94);
            pointer-events: none;
            transition: opacity .25s ease, transform .25s ease;
        }
        .film-thumb:hover .hover-card {
            opacity: 1;
            transform: scale(1);
            pointer-events: all;
        }
        .film-thumb:hover .poster-img {
            transform: scale(1.08);
        }

        .hc-backdrop {
            position: relative;
            width: 100%;
            height: 160px;
            overflow: hidden;
        }
        .hc-backdrop img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hc-backdrop-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, #0d1526 0%, rgba(13,21,38,.4) 60%, transparent 100%);
        }

        .hc-body { padding: 12px 16px 16px; }

        .rating-bar-track {
            height: 4px;
            background: rgba(255,255,255,.1);
            border-radius: 99px;
            overflow: hidden;
        }
        .rating-bar-fill {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(to right, #e8b84b, #f97316);
            transition: width .5s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-hero { animation: fadeUp .6s ease both; }
        .section-appear { animation: fadeUp .6s ease both; }
        .section-appear:nth-child(1) { animation-delay: .05s }
        .section-appear:nth-child(2) { animation-delay: .15s }
        .section-appear:nth-child(3) { animation-delay: .25s }
    </style>
</head>

<body class="bg-deep text-white min-h-screen overflow-x-hidden">

<nav id="navbar"
     class="fixed top-0 inset-x-0 z-[100] flex items-center gap-5 px-6 md:px-12 py-4 transition-all duration-300"
     style="background: linear-gradient(to bottom, rgba(8,12,20,.97), transparent)">

    <a href="/" class="shrink-0 font-extrabold text-2xl tracking-tight select-none">
        Cine<span class="text-gold">Reel</span>
    </a>

    <div class="flex-1 max-w-md relative ml-4">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-muted pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
        </svg>
        <input type="text" placeholder="Search movies, genres, years..."
            class="w-full bg-white/5 border border-white/10 rounded-full pl-11 pr-5 py-2.5 text-sm text-white placeholder-muted focus:outline-none focus:border-gold/40 focus:bg-white/8 transition-all">
    </div>

    <div class="ml-auto flex items-center gap-4 shrink-0">
        <button class="text-muted hover:text-white transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M15 17H20L18.6 15.6A1.1 1.1 0 0 1 18 14.8V11a6 6 0 1 0-12 0v3.8a1.1 1.1 0 0 1-.6.8L4 17H9M15 17v1a3 3 0 0 1-6 0v-1M15 17H9"/>
            </svg>
        </button>
        <div class="w-9 h-9 rounded-full bg-gold/20 border border-gold/30 flex items-center justify-center cursor-pointer hover:bg-gold/30 transition">
            <svg class="w-4 h-4 text-gold fill-current" viewBox="0 0 24 24">
                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-5.33 0-8 2.67-8 4v1h16v-1c0-1.33-2.67-4-8-4z"/>
            </svg>
        </div>
    </div>
</nav>

@if($hero)
<section class="relative w-full h-[90vh] min-h-[600px] overflow-hidden">
    <img src="https://image.tmdb.org/t/p/original{{ $hero['backdrop_path'] ?? $hero['poster_path'] }}"
         alt="{{ $hero['title'] }}"
         class="absolute inset-0 w-full h-full object-cover object-top"
         onerror="this.src='https://placehold.co/1920x1080/080c14/111827?text='">
    <div class="hero-gradient absolute inset-0"></div>

    <div class="relative z-10 h-full flex flex-col justify-end pb-24 px-8 md:px-16 max-w-2xl animate-hero">
        <span class="text-sm font-semibold text-gold tracking-widest uppercase mb-3">#1 Trending This Week</span>
        <h1 class="font-extrabold text-5xl md:text-6xl leading-tight mb-4 tracking-tight">{{ $hero['title'] }}</h1>
        <div class="flex items-center gap-3 mb-6">
            <span class="flex items-center gap-1.5 text-gold text-base font-semibold">
                <svg class="w-5 h-5 fill-gold" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                {{ number_format($hero['vote_average'], 1) }}/10
            </span>
            <span class="w-1.5 h-1.5 rounded-full bg-muted/50"></span>
            @if(!empty($hero['release_date']))
                <span class="text-muted text-base">{{ \Carbon\Carbon::parse($hero['release_date'])->format('Y') }}</span>
                <span class="w-1.5 h-1.5 rounded-full bg-muted/50"></span>
            @endif
            <span class="text-xs bg-white/10 border border-white/20 rounded px-2.5 py-1 font-medium tracking-wide">HD</span>
        </div>
        <p class="text-white/60 text-base leading-relaxed mb-8 line-clamp-3 max-w-lg">{{ $hero['overview'] }}</p>
        <div class="flex items-center gap-4">
            <a href="https://www.themoviedb.org/movie/{{ $hero['id'] }}" target="_blank"
               class="flex items-center gap-2 bg-gold text-deep font-bold px-7 py-3.5 rounded-xl text-base hover:bg-yellow-400 active:scale-95 transition-all">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                Watch Now
            </a>
            <button class="flex items-center gap-2 bg-white/10 border border-white/15 text-white font-medium px-6 py-3.5 rounded-xl text-base hover:bg-white/18 active:scale-95 transition-all">
                <svg class="w-5 h-5 stroke-white fill-none" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Add to List
            </button>
        </div>
    </div>
    <div class="absolute bottom-0 inset-x-0 h-40" style="background:linear-gradient(to top,#080c14,transparent)"></div>
</section>
@endif

<main class="relative z-10 -mt-6 space-y-20 pb-28 px-6 md:px-12">

    @php
    $categories = [
        [
            'label'  => 'Trending This Week',
            'movies' => $trending,
            'link'   => 'https://www.themoviedb.org/trending/movie/week',
        ],
        [
            'label'  => 'Action & Adventure',
            'movies' => $action,
            'link'   => 'https://www.themoviedb.org/genre/28-action/movie',
        ],
    ];
    @endphp

    @foreach($categories as $cat)
    @if(!empty($cat['movies']))
    <section class="section-appear">
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-bold text-xl md:text-2xl tracking-tight">{{ $cat['label'] }}</h2>
            <a href="{{ $cat['link'] }}" target="_blank"
               class="text-gold text-sm font-semibold hover:text-yellow-300 transition-colors flex items-center gap-1.5">
                View all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        </div>

        <div class="film-grid">
            @foreach($cat['movies'] as $movie)
                @include('partials.film-card', ['movie' => $movie])
            @endforeach
        </div>
    </section>
    @endif
    @endforeach

    @if(!empty($topRated))
    <section class="section-appear">
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-bold text-xl md:text-2xl tracking-tight">Top Rated Movies</h2>
            <a href="https://www.themoviedb.org/movie/top-rated" target="_blank"
               class="text-gold text-sm font-semibold hover:text-yellow-300 transition-colors flex items-center gap-1.5">
                View all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        </div>

        <div class="film-grid">
            @foreach($topRated as $rank => $movie)
                @include('partials.film-card', [
                    'movie' => $movie,
                    'rank'  => $rank + 1
                ])
            @endforeach
        </div>
    </section>
    @endif

</main>

<footer class="border-t border-white/5 px-8 md:px-16 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
    <span class="font-extrabold tracking-tight text-base">Cine<span class="text-gold">Reel</span></span>
    <p class="text-muted text-sm text-center">
        Data provided by <span class="text-gold/80 font-medium">The Movie Database (TMDB)</span>
        &nbsp;·&nbsp; Enterprise Application Integration Assignment &nbsp;·&nbsp; Telkom University
    </p>
    <div class="flex items-center gap-5">
        <svg class="w-5 h-5 text-muted hover:text-white cursor-pointer transition fill-current" viewBox="0 0 24 24"><path d="M12 2.2c3.2 0 3.6 0 4.9.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8 0 3.2 0 3.6-.1 4.8-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.9.1-3.2 0-3.6 0-4.8-.1-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12c0-3.2 0-3.6.1-4.8C2.4 3.9 4 2.3 7.2 2.3c1.2-.1 1.6-.1 4.8-.1zm0-2.2C8.7 0 8.3 0 7.1.1 2.7.3.3 2.7.1 7.1.0 8.3 0 8.7 0 12s0 3.7.1 4.9C.3 21.3 2.7 23.7 7.1 23.9c1.2.1 1.6.1 4.9.1s3.7 0 4.9-.1c4.4-.2 6.8-2.6 7-7 .1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9C23.7 2.7 21.3.3 16.9.1 15.7 0 15.3 0 12 0zm0 5.8a6.2 6.2 0 1 0 0 12.4A6.2 6.2 0 0 0 12 5.8zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.8a1.4 1.4 0 1 0 0 2.8 1.4 1.4 0 0 0 0-2.8z"/></svg>
        <svg class="w-5 h-5 text-muted hover:text-white cursor-pointer transition fill-current" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1C24 15.9 24 12 24 12s0-3.9-.5-5.8zM9.5 15.6V8.4L15.8 12l-6.3 3.6z"/></svg>
        <svg class="w-5 h-5 text-muted hover:text-white cursor-pointer transition fill-current" viewBox="0 0 24 24"><path d="M12 0C5.4 0 0 5.4 0 12c0 5.3 3.4 9.8 8.2 11.4.6.1.8-.3.8-.6v-2c-3.3.7-4-1.6-4-1.6-.5-1.4-1.3-1.8-1.3-1.8-1.1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1.1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.8-1.6-2.7-.3-5.5-1.3-5.5-5.9 0-1.3.5-2.4 1.2-3.2-.1-.3-.5-1.5.1-3.2 0 0 1-.3 3.3 1.2a11.5 11.5 0 0 1 6 0C17.3 4.7 18.3 5 18.3 5c.6 1.7.2 2.9.1 3.2.8.8 1.2 1.9 1.2 3.2 0 4.6-2.8 5.6-5.5 5.9.4.4.8 1.1.8 2.2v3.3c0 .3.2.7.8.6C20.6 21.8 24 17.3 24 12 24 5.4 18.6 0 12 0z"/></svg>
    </div>
</footer>

<script>
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.style.background = window.scrollY > 60
            ? 'rgba(8,12,20,0.98)'
            : 'linear-gradient(to bottom, rgba(8,12,20,.97), transparent)';
    }, { passive: true });

    document.querySelectorAll('.film-thumb').forEach(thumb => {
        thumb.addEventListener('mouseenter', () => {
            const hc   = thumb.querySelector('[data-hc]');
            if (!hc) return;
            const rect = thumb.getBoundingClientRect();
            const hw   = hc.offsetWidth || 320;
            const vw   = window.innerWidth;

            hc.style.left  = '0';
            hc.style.right = 'auto';

            if (rect.left + hw > vw - 24) {
                const overflow = (rect.left + hw) - (vw - 24);
                hc.style.left = `-${overflow}px`;
            }
            if (rect.left - (hc.style.left ? parseInt(hc.style.left) : 0) < 16) {
                hc.style.left = `${16 - rect.left}px`;
            }
        });
    });

    function toggleBM(btn, e) {
        if (e) e.stopPropagation();
        const saved = btn.dataset.saved === '1';
        btn.dataset.saved = saved ? '0' : '1';
        const svg = btn.querySelector('.bm-svg');
        if (!saved) {
            svg.setAttribute('fill', 'currentColor');
            btn.style.color = '#e8b84b';
        } else {
            svg.setAttribute('fill', 'none');
            btn.style.color = '';
        }
    }
</script>

</body>
</html>
