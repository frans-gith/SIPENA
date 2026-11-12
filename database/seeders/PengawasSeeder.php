<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PengawasSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            $username = 'pengawas' . $i;

            User::updateOrCreate(
                [
                    'username' => $username,
                ],
                [
                    'name' => 'Pengawas ' . $i,
                    'email' => $username . '@sipena.local',
                    'password' => Hash::make($username),
                    'role' => 'pengawas',
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Berhasil membuat atau memperbarui 11 akun Pengawas SIPENA.');
    }
}
