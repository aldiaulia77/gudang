<?php
namespace Database\Seeders;
class DatabaseSeeder extends \Illuminate\Database\Seeder {
    public function run(): void {
        $akun = [
            ['superadmin@gudang.test', 'Super Admin', 'Gudang123!', 'super_admin'],
            ['admin@gudang.test', 'Admin Gudang', 'Admin123!', 'admin'],
            ['petugas@gudang.test', 'Petugas Gudang', 'Petugas123!', 'petugas'],
        ];
        foreach ($akun as [$email, $nama, $password, $role]) {
            \App\Models\User::firstOrCreate(['email' => $email], ['name' => $nama, 'password' => $password, 'role' => $role]);
        }
    }
}
