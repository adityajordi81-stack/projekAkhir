<?php

namespace Tests\Feature;

use App\Models\GameAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_marketplace_shows_seeded_accounts_and_filters_by_game(): void
    {
        GameAccount::query()->create($this->account('valorant-test', 'VALORANT', 'Akun Valorant Immortal'));
        GameAccount::query()->create($this->account('ml-test', 'MOBILE LEGENDS', 'Akun Mythic Mobile Legends'));

        $response = $this->get(route('marketplace.index', ['game' => 'VALORANT']));

        $response->assertOk()
            ->assertSee('Akun Valorant Immortal')
            ->assertDontSee('Akun Mythic Mobile Legends');
    }

    public function test_marketplace_search_matches_account_title(): void
    {
        GameAccount::query()->create($this->account('valorant-test', 'VALORANT', 'Koleksi Immortal pilihan'));
        GameAccount::query()->create($this->account('ml-test', 'MOBILE LEGENDS', 'Akun Mythic Mobile Legends'));

        $this->get(route('marketplace.index', ['q' => 'Koleksi']))
            ->assertOk()
            ->assertSee('Koleksi Immortal pilihan')
            ->assertDontSee('Akun Mythic Mobile Legends');
    }

    public function test_account_detail_uses_the_account_slug(): void
    {
        $account = GameAccount::query()->create($this->account('valorant-test', 'VALORANT', 'Akun Valorant Immortal'));

        $this->get(route('marketplace.show', $account->slug))
            ->assertOk()
            ->assertSee('Akun Valorant Immortal')
            ->assertSee('Tersedia');
    }

    /**
     * @return array<string, mixed>
     */
    private function account(string $slug, string $game, string $title): array
    {
        return [
            'slug' => $slug,
            'game' => $game,
            'title' => $title,
            'description' => 'Detail akun untuk pengujian.',
            'rank' => 'Immortal',
            'level' => 50,
            'skins_count' => 10,
            'price' => 500000,
            'seller_name' => 'seller.test',
            'seller_rating' => 4.9,
            'seller_sales' => 10,
            'image_url' => 'https://example.com/account.jpg',
            'platform' => 'PC',
            'is_featured' => false,
            'is_available' => true,
        ];
    }
}
