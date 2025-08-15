<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'endah@email.com'],
            [
                'name' => 'Endah',
                'password' => Hash::make('password'), 
                'telephone' => '0892764269',
            ]
        );

        User::firstOrCreate(
            ['email' => 'jsiel@email.com'],
            [
                'name' => 'Jsiel',
                'password' => Hash::make('password'),
                'telephone' => '0892472865',
            ]
        );

        User::firstOrCreate(
            ['email' => 'fajar@email.com'],
            [
                'name' => 'Fajar',
                'password' => Hash::make('password'),
                'telephone' => '0812345671',
            ]
        );

        User::firstOrCreate(
            ['email' => 'rina@email.com'],
            [
                'name' => 'Rina',
                'password' => Hash::make('password'),
                'telephone' => '0812345672',
            ]
        );

        User::firstOrCreate(
            ['email' => 'budi@email.com'],
            [
                'name' => 'Budi',
                'password' => Hash::make('password'),
                'telephone' => '0812345673',
            ]
        );

        User::firstOrCreate(
            ['email' => 'siti@email.com'],
            [
                'name' => 'Siti',
                'password' => Hash::make('password'),
                'telephone' => '0812345674',
            ]
        );

        User::firstOrCreate(
            ['email' => 'agus@email.com'],
            [
                'name' => 'Agus',
                'password' => Hash::make('password'),
                'telephone' => '0812345675',
            ]
        );

        User::firstOrCreate(
            ['email' => 'yuni@email.com'],
            [
                'name' => 'Yuni',
                'password' => Hash::make('password'),
                'telephone' => '0812345676',
            ]
        );

        User::firstOrCreate(
            ['email' => 'dika@email.com'],
            [
                'name' => 'Dika',
                'password' => Hash::make('password'),
                'telephone' => '0812345677',
            ]
        );

        User::firstOrCreate(
            ['email' => 'tiara@email.com'],
            [
                'name' => 'Tiara',
                'password' => Hash::make('password'),
                'telephone' => '0812345678',
            ]
        );
    }
}
