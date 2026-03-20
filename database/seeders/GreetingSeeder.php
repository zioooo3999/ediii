<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Greetings;

class GreetingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Greetings::create([
        'title' => 'Selamat Idul Fitri',
        'message' => 'Mohon maaf lahir dan batin. Semoga kita semua kembali fitrah.',
        'from' => 'Farrel',
        ]);
    }
}

