@extends('layouts.app')

@section('title', $account->title . ' — Lootify')

@section('content')
    <section class="detail-section">
        <div class="breadcrumb">
            <a href="{{ route('marketplace.index') }}">Jelajahi</a><span>/</span>
            <a href="{{ route('marketplace.index', ['game' => $account->game]) }}">{{ $gameLabels[$account->game] ?? \Illuminate\Support\Str::title(strtolower($account->game)) }}</a><span>/</span>
            <span>{{ $account->title }}</span>
        </div>

        <div class="detail-grid">
            <div>
                <div class="detail-image" style="--detail-image: url('{{ $account->image_url }}')">
                    <span class="card-game-tag">{{ $account->game }}</span>
                    <span class="detail-rank">{{ $account->rank }}</span>
                </div>
                <div class="detail-description">
                    <div class="eyebrow eyebrow-light">TENTANG AKUN INI</div>
                    <h2>Siap untuk petualangan berikutnya?</h2>
                    <p>{{ $account->description }}</p>
                    <p>Pastikan untuk mengecek seluruh informasi akun dan menanyakan hal yang belum jelas kepada seller sebelum transaksi.</p>
                </div>
            </div>

            <aside class="detail-card">
                <span class="detail-status"><span class="online-pulse"></span> Tersedia</span>
                <h1>{{ $account->title }}</h1>
                <div class="detail-price">Rp {{ number_format($account->price, 0, ',', '.') }}</div>
                <div class="detail-divider"></div>
                <div class="detail-stats">
                    <div><span>Game</span><strong>{{ $gameLabels[$account->game] ?? \Illuminate\Support\Str::title(strtolower($account->game)) }}</strong></div>
                    <div><span>Rank</span><strong>{{ $account->rank }}</strong></div>
                    <div><span>Level akun</span><strong>{{ $account->level }}</strong></div>
                    <div><span>Koleksi</span><strong>{{ $account->skins_count }} item</strong></div>
                    <div><span>Platform</span><strong>{{ $account->platform }}</strong></div>
                </div>
                <div class="seller-profile">
                    <span class="seller-avatar seller-avatar-large">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($account->seller_name, 0, 1)) }}</span>
                    <div>
                        <strong>{{ $account->seller_name }}</strong>
                        <span><span class="rating-star">★</span> {{ number_format((float) $account->seller_rating, 1, ',', '.') }} · {{ $account->seller_sales }} transaksi</span>
                    </div>
                    <span class="verified-badge" title="Seller pilihan">✓</span>
                </div>
                <a class="button button-lime detail-button" href="{{ route('marketplace.index') }}#cara-aman">Cara transaksi aman <span aria-hidden="true">↗</span></a>
                <p class="detail-note">Tanyakan status bind, akses email, dan detail lainnya langsung sebelum membeli.</p>
            </aside>
        </div>

        @if ($relatedAccounts->isNotEmpty())
            <div class="related-heading">
                <div class="eyebrow eyebrow-light">MASIH DARI GAME YANG SAMA</div>
                <h2>Akun lainnya untukmu</h2>
            </div>
            <div class="account-grid related-grid">
                @foreach ($relatedAccounts as $related)
                    <article class="account-card">
                        <a class="card-image-link" href="{{ route('marketplace.show', $related->slug) }}" aria-label="Lihat {{ $related->title }}">
                            <div class="card-image" style="--card-image: url('{{ $related->image_url }}')">
                                <span class="card-game-tag">{{ $related->game }}</span>
                                <span class="card-rank">{{ $related->rank }}</span>
                            </div>
                        </a>
                        <div class="card-content">
                            <div class="card-title-row">
                                <h4><a href="{{ route('marketplace.show', $related->slug) }}">{{ $related->title }}</a></h4>
                                <span class="card-arrow" aria-hidden="true">↗</span>
                            </div>
                            <div class="card-meta">
                                <span><span class="meta-icon">◈</span> Lv. {{ $related->level }}</span>
                                <span><span class="meta-icon">✧</span> {{ $related->skins_count }} koleksi</span>
                            </div>
                            <div class="card-divider"></div>
                            <div class="card-footer">
                                <div class="seller"><span class="seller-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($related->seller_name, 0, 1)) }}</span><span>{{ $related->seller_name }}</span></div>
                                <strong class="account-price">Rp {{ number_format($related->price, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
