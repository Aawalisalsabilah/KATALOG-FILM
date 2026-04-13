<div class="film-thumb">
    <div class="relative">

        @if(isset($rank))
            <span class="rank-num">{{ $rank }}</span>
        @endif

        <div class="poster-wrap">
            <img
                src="https://image.tmdb.org/t/p/w342{{ $movie['poster_path'] }}"
                alt="{{ $movie['title'] }}"
                class="poster-img"
                loading="lazy"
                onerror="this.src='https://placehold.co/200x300/0d1526/1a2540?text='"
            >
            <div class="poster-badge">
                <svg class="w-3.5 h-3.5 fill-gold" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                {{ number_format($movie['vote_average'], 1) }}
            </div>
        </div>
    </div>

    <div class="mt-2.5 px-0.5 relative z-10">
        <p class="text-sm font-medium text-white line-clamp-1 leading-snug">{{ $movie['title'] }}</p>
        @if(!empty($movie['release_date']))
        <p class="text-muted mt-0.5" style="font-size:11.5px;">{{ \Carbon\Carbon::parse($movie['release_date'])->format('Y') }}</p>
        @endif
    </div>

    <div class="hover-card" data-hc>

        <div class="hc-backdrop">
            <img
                src="https://image.tmdb.org/t/p/w500{{ $movie['backdrop_path'] ?: $movie['poster_path'] }}"
                alt="{{ $movie['title'] }}"
                onerror="this.src='https://placehold.co/500x200/0d1526/1a2540?text='"
            >
            <div class="hc-backdrop-overlay"></div>
        </div>

        <div class="hc-body">
            <p class="font-semibold text-base leading-snug line-clamp-2 mb-2.5 text-white">{{ $movie['title'] }}</p>

            <div class="flex items-center gap-2.5 flex-wrap mb-3">
                <span class="flex items-center gap-1 text-gold text-xs font-semibold">
                    <svg class="w-3.5 h-3.5 fill-gold" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    {{ number_format($movie['vote_average'], 1) }}/10
                </span>
                @if(!empty($movie['release_date']))
                <span class="text-muted text-xs">{{ \Carbon\Carbon::parse($movie['release_date'])->format('Y') }}</span>
                @endif
                <span style="font-size:10px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:4px;padding:2px 6px;color:rgba(255,255,255,.7);">
                    {{ strtoupper($movie['original_language'] ?? 'EN') }}
                </span>
            </div>

            <p class="text-muted leading-relaxed line-clamp-3 mb-3" style="font-size:12px;">{{ $movie['overview'] }}</p>

            <div class="mb-4">
                <div class="flex justify-between mb-1.5" style="font-size:11px;">
                    <span class="text-muted">User score</span>
                    <span class="text-gold/90 font-medium">{{ number_format($movie['vote_count']) }} votes</span>
                </div>
                <div class="rating-bar-track">
                    <div class="rating-bar-fill" style="width: {{ ($movie['vote_average'] / 10) * 100 }}%"></div>
                </div>
            </div>

            <div class="flex gap-2.5">
                <a href="https://www.themoviedb.org/movie/{{ $movie['id'] }}" target="_blank"
                   class="flex-1 flex items-center justify-center gap-1.5 bg-gold text-deep font-bold rounded-lg hover:bg-yellow-400 active:scale-95 transition-all"
                   style="font-size:13px; padding:9px 6px;">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    Movie Details
                </a>
                <button
                    onclick="toggleBM(this, event)"
                    class="w-10 flex items-center justify-center bg-white/8 border border-white/12 rounded-lg hover:bg-gold hover:text-deep hover:border-gold transition-all text-muted">
                    <svg class="w-4 h-4 bm-svg stroke-current fill-none" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                    </svg>
                </button>
                <button
                    class="w-10 flex items-center justify-center bg-white/8 border border-white/12 rounded-lg hover:bg-white/15 transition-all text-muted">
                    <svg class="w-4 h-4 stroke-current fill-none" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>
</div>
