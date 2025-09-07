<?php

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('users')->delete();
        User::create([
            'name'  =>  'Admin',
            'email'      =>  'admin@gmail.com',
            'password'     =>  '$2y$10$m28hPWOz5B.TYETg7u0jCOB1rpNcNPrASVS1Kmy0P/YOPcwXcEJ4u' // Password = admin123
        ]);
    }
}
