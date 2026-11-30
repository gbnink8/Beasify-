<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;

class ScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        Scholarship::firstOrCreate([
            'name' => 'Beasiswa Prestasi Nusantara',
        ], [
            'provider' => 'Yayasan Pendidikan Nusantara',
            'category' => 'Swasta',
            'description' => 'Program beasiswa bagi mahasiswa yang memiliki prestasi akademik.',
            'requirements' => 'Mahasiswa aktif S1 dan memiliki IPK minimal 3.00.',
            'benefits' => 'Bantuan biaya pendidikan dan pengembangan diri.',
            'education_level' => 'S1',
            'deadline' => '2026-12-30',
            'status' => 'open',
            'registration_link' => 'https://example.com',
        ]);

        Scholarship::firstOrCreate([
            'name' => 'Beasiswa Generasi Cerdas',
        ], [
            'provider' => 'Lembaga Pendidikan Nasional',
            'category' => 'Pemerintah',
            'description' => 'Program bantuan pendidikan bagi pelajar dan mahasiswa.',
            'requirements' => 'Memiliki prestasi akademik dan memenuhi persyaratan administrasi.',
            'benefits' => 'Bantuan biaya pendidikan.',
            'education_level' => 'S1',
            'deadline' => '2026-12-20',
            'status' => 'open',
            'registration_link' => 'https://example.com',
        ]);

        Scholarship::firstOrCreate([
            'name' => 'Beasiswa Mahasiswa Unggul',
        ], [
            'provider' => 'Universitas Nusantara',
            'category' => 'Universitas',
            'description' => 'Beasiswa untuk mendukung mahasiswa berprestasi.',
            'requirements' => 'Mahasiswa aktif dan memiliki IPK minimal 3.25.',
            'benefits' => 'Bantuan UKT dan pelatihan soft skill.',
            'education_level' => 'S1',
            'deadline' => '2026-11-20',
            'status' => 'closed',
            'registration_link' => 'https://example.com',
        ]);
    }
}