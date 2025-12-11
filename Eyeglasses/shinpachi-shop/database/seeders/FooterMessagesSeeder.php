<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class FooterMessagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('footer_messages')->insert([
            ['message' => 'створено з любов\'ю для тих, хто бачить інакше.'],
            ['message' => 'ми дбаємо про кожен ваш вибір.'],
            ['message' => 'стиль та комфорт у кожній деталі.'],
        ]);
    }
}
