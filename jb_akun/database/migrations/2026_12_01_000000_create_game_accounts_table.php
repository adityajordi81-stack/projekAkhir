<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_accounts', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('game')->index();
            $table->string('title');
            $table->text('description');
            $table->string('rank');
            $table->unsignedSmallInteger('level')->default(1);
            $table->unsignedSmallInteger('skins_count')->default(0);
            $table->unsignedBigInteger('price');
            $table->string('seller_name');
            $table->decimal('seller_rating', 2, 1)->default(5.0);
            $table->unsignedInteger('seller_sales')->default(0);
            $table->string('image_url', 500);
            $table->string('platform')->default('PC & Mobile');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_accounts');
    }
};
