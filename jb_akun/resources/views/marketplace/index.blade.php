@extends('layouts.app')

@section('title', 'Lootify — Cari akun game favoritmu')

@section('content')
    <section class="hero">
        <div class="hero-glow hero-glow-one"></div>
        <div class="hero-glow hero-glow-two"></div>
        <div class="hero-inner">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-icon">✳</span> LEVEL UP YOUR GAME</div>
                <h1>Akun impianmu.<br><span>Petualangan baru.</span></h1>
                <p>Temukan akun game pilihan dari seller terpercaya. Tinggal pilih, cek detail, lalu siap main!</p>
                <form class="hero-search" action="{{ route('marketplace.index') }}" method="GET" role="search">
                    <span class="search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4 4"></path></svg>
                    </span>
                    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari game, rank, atau koleksi..." aria-label="Cari akun game">
                    <button class="button button-lime" type="submit">Cari akun <span aria-hidden="true">↗</span></button>
                </form>
                <div class="hero-trust">
                    <div class="avatar-stack" aria-hidden="true">
                        <span class="avatar avatar-one">R</span><span class="avatar avatar-two">N</span><span class="avatar avatar-three">A</span>
                    </div>
                    <span><strong>Seller pilihan</strong> dengan reputasi komunitas</span>
                </div>
            </div>
            <div class="hero-art" aria-label="Ilustrasi arena gaming">
                <div class="hero-art-orbit"></div>
                <div class="hero-art-image"></div>
                <div class="hero-art-shade"></div>
                <div class="floating-card floating-card-top">
                    <span class="floating-icon">↗</span>
                    <span><strong>Rank up</strong><small>Waktunya gas!</small></span>
                </div>
                <div class="floating-card floating-card-bottom">
                    <span class="online-pulse"></span>
                    <span><strong>{{ $games->count() }} game populer</strong><small>Temukan akun favoritmu</small></span>
                </div>
                <div class="hero-art-caption"><span>01</span> FIND YOUR NEXT MAIN</div>
            </div>
        </div>
        <div class="hero-bottom-line"></div>
    </section>

    <section class="marketplace-section" id="akun">
        <div class="section-heading">
            <div>
                <div class="eyebrow eyebrow-light"><span class="eyebrow-icon">✳</span> PILIH GAME-MU</div>
                <h2>Cari akun, <span>mulai main.</span></h2>
                <p>Temukan akun sesuai gaya main dan budget kamu.</p>
            </div>
            <a class="text-link" href="#daftar-akun">Lihat semua akun <span aria-hidden="true">↗</span></a>
        </div>

        <div class="game-filters" aria-label="Filter berdasarkan game">
            <a class="game-chip {{ empty($filters['game']) ? 'is-selected' : '' }}" href="{{ route('marketplace.index', array_filter(['q' => $filters['q'] ?? null, 'sort' => $filters['sort'] ?? null])) }}">
                <span class="chip-symbol chip-all">◈</span> Semua game
            </a>
            @foreach ($games as $game)
                <a class="game-chip {{ ($filters['game'] ?? '') === $game ? 'is-selected' : '' }}" href="{{ route('marketplace.index', array_filter(['game' => $game, 'q' => $filters['q'] ?? null, 'sort' => $filters['sort'] ?? null])) }}">
                    <span class="chip-symbol chip-game-{{ $loop->index % 5 }}">{{ ['◈', '✧', '◉', '⬡', '⬡'][$loop->index % 5] }}</span>
                    {{ $gameLabels[$game] ?? \Illuminate\Support\Str::title(strtolower($game)) }}
                </a>
            @endforeach
        </div>

        <div class="listing-toolbar" id="daftar-akun">
            <div>
                <h3>{{ !empty($filters['game']) ? ($gameLabels[$filters['game']] ?? \Illuminate\Support\Str::title(strtolower($filters['game']))) : 'Akun pilihan' }}</h3>
                <span class="result-count">{{ $accounts->total() }} akun tersedia</span>
            </div>
            <form class="sort-form" action="{{ route('marketplace.index') }}" method="GET">
                @if (!empty($filters['q']))
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">
                @endif
                @if (!empty($filters['game']))
                    <input type="hidden" name="game" value="{{ $filters['game'] }}">
                @endif
                <label for="sort">Urutkan:</label>
                <select id="sort" name="sort" onchange="this.form.submit()">
                    <option value="popular" @selected(($filters['sort'] ?? 'popular') === 'popular')>Paling populer</option>
                    <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>Terbaru</option>
                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Harga terendah</option>
                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Harga tertinggi</option>
                </select>
            </form>
        </div>

        @if ($accounts->isNotEmpty())
            <div class="account-grid">
                @foreach ($accounts as $account)
                    <article class="account-card">
                        <a class="card-image-link" href="{{ route('marketplace.show', $account->slug) }}" aria-label="Lihat {{ $account->title }}">
                            <div class="card-image" style="--card-image: url('{{ $account->image_url }}')">
                                <span class="card-game-tag">{{ $account->game }}</span>
                                @if ($account->is_featured)
                                    <span class="featured-tag">PILIHAN</span>
                                @endif
                                <span class="card-rank">{{ $account->rank }}</span>
                            </div>
                        </a>
                        <div class="card-content">
                            <div class="card-title-row">
                                <h4><a href="{{ route('marketplace.show', $account->slug) }}">{{ $account->title }}</a></h4>
                                <span class="card-arrow" aria-hidden="true">↗</span>
                            </div>
                            <div class="card-meta">
                                <span><span class="meta-icon">◈</span> Lv. {{ $account->level }}</span>
                                <span><span class="meta-icon">✧</span> {{ $account->skins_count }} koleksi</span>
                                <span><span class="rating-star">★</span> {{ number_format((float) $account->seller_rating, 1, ',', '.') }}</span>
                            </div>
                            <div class="card-divider"></div>
                            <div class="card-footer">
                                <div class="seller">
                                    <span class="seller-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($account->seller_name, 0, 1)) }}</span>
                                    <span>{{ $account->seller_name }}</span>
                                </div>
                                <strong class="account-price">Rp {{ number_format($account->price, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="pagination-wrap">{{ $accounts->links() }}</div>
        @else
            <div class="empty-state">
                <span class="empty-icon">⌕</span>
                <h3>Belum ada akun yang cocok</h3>
                <p>Coba kata kunci atau game lain, siapa tahu ada yang pas.</p>
                <a class="button button-dark" href="{{ route('marketplace.index') }}">Lihat semua akun</a>
            </div>
        @endif
    </section>

    <section class="safety-section" id="cara-aman">
        <div class="safety-icon">✳</div>
        <div>
            <div class="eyebrow eyebrow-light">MAIN DENGAN TENANG</div>
            <h2>Jangan buru-buru.<br><span>Cek detailnya dulu.</span></h2>
            <p>Pastikan rank, koleksi, platform, serta status bind sudah sesuai. Tanyakan semua detail kepada seller sebelum menyelesaikan transaksi.</p>
        </div>
        <div class="safety-steps">
            <div><span>01</span><p>Cek informasi<br>akun dengan teliti</p></div>
            <div><span>02</span><p>Diskusikan detail<br>langsung dengan seller</p></div>
            <div><span>03</span><p>Amankan akses<br>setelah transaksi</p></div>
        </div>
    </section>
@endsection
