<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin SIPAS',
            'email' => 'admin@sipas.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // Create Students
        $students = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@sipas.test',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'student_id' => '2023001',
                'class' => 'X IPA 1',
                'phone' => '081234567891',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@sipas.test',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'student_id' => '2023002',
                'class' => 'X IPA 2',
                'phone' => '081234567892',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@sipas.test',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'student_id' => '2023003',
                'class' => 'XI IPS 1',
                'phone' => '081234567893',
            ],
            [
                'name' => 'Rina Amelia',
                'email' => 'rina@sipas.test',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'student_id' => '2023004',
                'class' => 'XI IPA 1',
                'phone' => '081234567894',
            ],
            [
                'name' => 'David Setiawan',
                'email' => 'david@sipas.test',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'student_id' => '2023005',
                'class' => 'XII IPA 1',
                'phone' => '081234567895',
            ],
        ];

        foreach ($students as $student) {
            User::create($student);
        }

        // Create Categories
        $categories = [
            ['name' => 'Kursi & Meja', 'description' => 'Kerusakan pada kursi dan meja kelas'],
            ['name' => 'Papan Tulis', 'description' => 'Kerusakan papan tulis dan perlengkapannya'],
            ['name' => 'Listrik & Lampu', 'description' => 'Masalah kelistrikan dan penerangan'],
            ['name' => 'Kipas Angin & AC', 'description' => 'Kerusakan sistem pendingin ruangan'],
            ['name' => 'Kebersihan', 'description' => 'Masalah kebersihan ruangan dan fasilitas'],
            ['name' => 'Komputer & IT', 'description' => 'Kerusakan perangkat komputer dan IT'],
            ['name' => 'Toilet', 'description' => 'Kerusakan fasilitas toilet'],
            ['name' => 'Laboratorium', 'description' => 'Kerusakan alat dan fasilitas lab'],
            ['name' => 'Perpustakaan', 'description' => 'Kerusakan fasilitas perpustakaan'],
            ['name' => 'Lainnya', 'description' => 'Kerusakan lainnya'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample Complaints
        $complaints = [
            [
                'user_id' => 2, // Budi
                'category_id' => 1,
                'title' => 'Kursi Rusak di Kelas X IPA 1',
                'description' => 'Kursi nomor 12 di baris kedua patah di bagian kaki belakang. Perlu segera diperbaiki karena mengganggu kenyamanan belajar.',
                'location' => 'Kelas X IPA 1, Kursi no. 12 baris 2',
                'priority' => 'Tinggi',
                'status' => 'Diproses',
            ],
            [
                'user_id' => 3, // Siti
                'category_id' => 3,
                'title' => 'Lampu Mati di Ruang Kelas',
                'description' => 'Dua lampu neon di ruang kelas XI IPA 2 sudah mati selama 3 hari. Membuat ruangan kurang terang terutama di bagian belakang.',
                'location' => 'Ruang Kelas XI IPA 2, lampu baris belakang',
                'priority' => 'Sedang',
                'status' => 'Diajukan',
            ],
            [
                'user_id' => 4, // Ahmad
                'category_id' => 2,
                'title' => 'Papan Tulis Retak',
                'description' => 'Papan tulis putih di kelas X IPS 1 retak di bagian tengah. Sulit untuk menulis dan membaca tulisan di bagian tersebut.',
                'location' => 'Kelas X IPS 1, papan tulis utama',
                'priority' => 'Sedang',
                'status' => 'Selesai',
            ],
            [
                'user_id' => 5, // Rina
                'category_id' => 7,
                'title' => 'Toilet Tersumbat',
                'description' => 'Toilet wanita di lantai 1 bagian kiri tersumbat dan mengeluarkan bau tidak sedap.',
                'location' => 'Toilet Wanita Lantai 1, bilik no. 2',
                'priority' => 'Tinggi',
                'status' => 'Diproses',
            ],
        ];

        foreach ($complaints as $complaint) {
            Complaint::create($complaint);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Login: admin@sipas.test / password');
        $this->command->info('Student Login: budi@sipas.test / password');
    }
}