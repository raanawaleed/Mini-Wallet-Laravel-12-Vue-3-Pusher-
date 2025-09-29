<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alice = User::factory()->create(['email' => 'alice@example.com','name'=>'Alice','password' => bcrypt('password')]);
        $alice->wallet()->create(['balance' => 100_00]); // $100

        $bob = User::factory()->create(['email' => 'bob@example.com','name'=>'Bob','password' => bcrypt('password')]);
        $bob->wallet()->create(['balance' => 50_00]); // $50
    }
}
