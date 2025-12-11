<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->insert([
            [
                'name' => 'Shinpachi Classic',
                'price' => 1200,
                'description' => 'Класичні окуляри у тонкій чорній оправі. Ідеально підходять для щоденного носіння.',
                'image' => '/images/classic.jpg',
            ],
            [
                'name' => 'Shinpachi Retro',
                'price' => 1500,
                'description' => 'Модель у ретро-стилі з металевою оправою. Повернення до класики 80-х.',
                'image' => '/images/retro-blue.jpg',
            ],
            [
                'name' => 'Shinpachi Sport',
                'price' => 1800,
                'description' => 'Спортивні окуляри з ультралегких матеріалів. Максимальний комфорт і стиль.',
                'image' => '/images/cyber-black.jpg',
            ],
            [
                'name' => 'Shinpachi BlueLight',
                'price' => 1300,
                'description' => 'Окуляри з фільтром синього світла — захисти очі під час роботи за компʼютером.',
                'image' => '/images/hero-glasses.jpg',
            ],
            [
                'name' => 'Shinpachi Urban',
                'price' => 1600,
                'description' => 'Міський стиль з матовим покриттям і сучасним дизайном.',
                'image' => '/images/about-us.jpg',
            ],
            [
                'name' => 'Shinpachi Polarized',
                'price' => 2000,
                'description' => 'Сонцезахисні окуляри з поляризацією — ідеально для подорожей і водіння.',
                'image' => '/images/polarized.jpg',
            ],
            [
                'name' => 'Shinpachi Minimal',
                'price' => 1100,
                'description' => 'Легкі окуляри у мінімалістичному стилі з ледь помітною оправою.',
                'image' => '/images/minimal.jpg',
            ],
            [
                'name' => 'Shinpachi Crystal',
                'price' => 1700,
                'description' => 'Прозора оправа з міцного акрилу — сучасний і витончений вигляд.',
                'image' => '/images/crystal.jpg',
            ],
        ]);
    }
}
