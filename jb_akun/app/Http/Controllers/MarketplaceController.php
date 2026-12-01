<?php

namespace App\Http\Controllers;

use App\Models\GameAccount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    private const GAME_LABELS = [
        'APEX LEGENDS' => 'Apex Legends',
        'CALL OF DUTY MOBILE' => 'Call of Duty: Mobile',
        'DOTA 2' => 'Dota 2',
        'FREE FIRE' => 'Free Fire',
        'GENSHIN IMPACT' => 'Genshin Impact',
        'HONKAI: STAR RAIL' => 'Honkai: Star Rail',
        'LEAGUE OF LEGENDS' => 'League of Legends',
        'MOBILE LEGENDS' => 'Mobile Legends',
        'PUBG MOBILE' => 'PUBG Mobile',
        'ROBLOX' => 'Roblox',
        'VALORANT' => 'VALORANT',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'game' => ['nullable', 'string', 'max:80'],
            'sort' => ['nullable', Rule::in(['popular', 'newest', 'price_asc', 'price_desc'])],
        ]);

        $accounts = GameAccount::query()->where('is_available', true);

        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $accounts->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('game', 'like', "%{$search}%")
                    ->orWhere('rank', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['game'])) {
            $accounts->where('game', $filters['game']);
        }

        match ($filters['sort'] ?? 'popular') {
            'newest' => $accounts->latest(),
            'price_asc' => $accounts->orderBy('price'),
            'price_desc' => $accounts->orderByDesc('price'),
            default => $accounts->orderByDesc('is_featured')->orderByDesc('seller_sales'),
        };

        return view('marketplace.index', [
            'accounts' => $accounts->paginate(8)->withQueryString(),
            'games' => GameAccount::query()
                ->where('is_available', true)
                ->select('game')
                ->distinct()
                ->orderBy('game')
                ->pluck('game'),
            'gameLabels' => self::GAME_LABELS,
            'filters' => $filters,
        ]);
    }

    public function show(GameAccount $gameAccount): View
    {
        abort_unless($gameAccount->is_available, 404);

        return view('marketplace.show', [
            'account' => $gameAccount,
            'gameLabels' => self::GAME_LABELS,
            'relatedAccounts' => GameAccount::query()
                ->where('is_available', true)
                ->where('game', $gameAccount->game)
                ->whereKeyNot($gameAccount->getKey())
                ->limit(4)
                ->get(),
        ]);
    }
}
