<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        user::create([
            'nama' => 'Administrator', 
            'email' => 'admin@gmail.com', 
            'role' => '1',
            'status' => 1,
            'hp' => '0812345678901',
            'password' => bcrypt('P@55word'),
        ]);
        #untuk record berikutnya silahkan, beri nilai berbeda pada nilai: nama, email, hp dengan nilai masing-masing anggota kelompok
        user::create([
            'nama' => 'Adi Prasetyo',
            'email' => 'adi2005@gmail.com', 
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('#123Adi'), 
        ]);

        user::create([
            'nama' => 'M. Jefri',
            'email' => 'Jefri2004@gmail.com', 
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('#123Jefri'), 
        ]);

        user::create([
            'nama' => 'Fariz Alvareza',
            'email' => 'fariz1945@gmail.com', 
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('#123Fariz'), 
        ]);

        user::create([
            'nama' => 'Zia Bariqi',
            'email' => 'Zia2005@gmail.com', 
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('#123Zia'), 
        ]);

        user::create([
            'nama' => 'Rahmat Fazry',
            'email' => 'rahmat2005@gmail.com', 
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('#123Rahmat'), 
        ]);

        Kategori::create([
            'nama_kategori' => 'Beras', 
        ]);
        Kategori::create([
            'nama_kategori' => 'Mie', 
        ]);
        Kategori::create([
            'nama_kategori' => 'Minyak', 
        ]);
        Kategori::create([
            'nama_kategori' => 'Gula', 
        ]);
        Kategori::create([
            'nama_kategori' => 'Sirup', 
        ]);
    }
}
