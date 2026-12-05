<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use Illuminate\Support\Facades\DB;

class ScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        $scholarships = [
            [
                'name' => 'Masa Depan Jakarta Scholarship 2027',
                'provider' => 'BAZNAS (BAZIS) Provinsi DKI Jakarta',
                'category' => 'Lainnya',
                'description' => 'Program bantuan pendidikan dan pengembangan kompetensi bagi mahasiswa Jakarta yang membutuhkan dukungan finansial.',
                'requirements' => "Memiliki KTP DKI Jakarta.\nMahasiswa aktif D3, D4, atau S1.\nIPK minimal 2.50.\nBeragama Islam.\nMemiliki surat keterangan tidak mampu.\nTidak menerima bantuan pendidikan sejenis.\nMemenuhi persyaratan administrasi penyelenggara.",
                'benefits' => "Bantuan biaya pendidikan.\nPengembangan karakter dan kepemimpinan.\nPelatihan keterampilan.\nKegiatan pengabdian masyarakat.",
                'education_level' => 'D3,D4,S1',
                'deadline' => '2026-12-06',
                'status' => 'open',
                'registration_link' => 'https://mdj.baznasbazisdki.id/',
            ],
            [
                'name' => 'Beasiswa Gerak Tumbuh 2026 Gelombang 2',
                'provider' => 'Gerak Tumbuh Indonesia',
                'category' => 'Swasta',
                'description' => 'Program bantuan pendidikan dan pengembangan potensi bagi pelajar, mahasiswa, serta masyarakat umum. Jadwal penutupan program tercantum pada 31 Desember 2026, tetapi ketersediaan pendaftaran perlu dikonfirmasi.',
                'requirements' => "Warga Negara Indonesia.\nTerbuka untuk berbagai jenjang pendidikan.\nTidak terdapat batas minimal nilai atau IPK.\nMemiliki komitmen pengembangan diri.\nMelengkapi dokumen sesuai jalur pendaftaran.",
                'benefits' => "SD: Rp2.500.000 per semester.\nSMP: Rp3.000.000 per semester.\nSMA: Rp3.500.000 per semester.\nMahasiswa: Rp5.000.000 per semester.\nUmum: Rp6.000.000 per semester.\nMentoring, webinar, komunitas, dan sertifikat sesuai ketentuan program.",
                'education_level' => 'SD,SMP,SMA/SMK,D1,D2,D3,D4,S1,S2,Umum',
                'deadline' => '2026-12-31',
                'status' => 'closed',
                'registration_link' => 'https://s.id/geraktumbuh',
            ],
            [
                'name' => 'Beasiswa DSAREA Batch 6',
                'provider' => 'DSAREA',
                'category' => 'Swasta',
                'description' => 'Program beasiswa yang mendukung pendidikan, pengembangan kemampuan, dan persiapan karier mahasiswa serta lulusan sekolah.',
                'requirements' => "Warga Negara Indonesia.\nMahasiswa aktif atau lulusan yang memenuhi ketentuan angkatan.\nTidak terdapat batas minimal IPK.\nPenerima beasiswa lain diperbolehkan mendaftar.\nMengikuti seluruh tahapan seleksi.\nMemenuhi ketentuan administrasi dan publikasi program.",
                'benefits' => "Bantuan pendidikan Rp3.600.000 untuk satu semester.\nKesempatan perpanjangan beasiswa.\nSertifikat.\nKesempatan mengikuti program magang dan brand ambassador.\nAkses informasi karier.",
                'education_level' => 'SMA/SMK,D1,D2,D3,D4,S1',
                'deadline' => '2027-01-24',
                'status' => 'open',
                'registration_link' => 'https://sch.dsarea.id/',
            ],
            [
                'name' => 'Beasiswa Pendidikan Prestasi Kita Batch 8',
                'provider' => 'Prestasi Kita Indonesia',
                'category' => 'Swasta',
                'description' => 'Program bantuan pendidikan melalui jalur prestasi, ekonomi, umum, dan yatim untuk mendukung keberlanjutan pendidikan generasi muda Indonesia.',
                'requirements' => "Warga Negara Indonesia.\nBerdomisili di Indonesia.\nMemenuhi ketentuan jenjang dan jalur pendaftaran.\nMelengkapi dokumen yang diperlukan.\nMengikuti tahapan seleksi.",
                'benefits' => "Bantuan dana pendidikan sesuai kategori penerima.\nSertifikat.\nKesempatan mengikuti program pengembangan diri.\nKesempatan menjadi ambassador dan mengikuti program magang.",
                'education_level' => 'SMP,SMA/SMK,D3,D4,S1,S2',
                'deadline' => '2027-02-21',
                'status' => 'open',
                'registration_link' => 'https://www.prestasikita.com/',
            ],
            [
                'name' => 'Beasiswa ProCareer 2026',
                'provider' => 'ProCareer',
                'category' => 'Swasta',
                'description' => 'Program beasiswa pendidikan dan pengembangan karier bagi pelajar, mahasiswa, fresh graduate, gap year, dan masyarakat umum.',
                'requirements' => "Terbuka bagi pelajar, mahasiswa, lulusan baru, gap year, dan masyarakat umum.\nMelengkapi formulir pendaftaran.\nMengikuti seleksi administrasi, tes, dan wawancara.\nMemenuhi ketentuan penyelenggara.",
                'benefits' => "Pelajar SMA: Rp500.000 per semester.\nMahasiswa: Rp2.500.000 per semester.\nKategori umum: Rp5.000.000 per semester.\nKesempatan magang berbayar.\nProgram pengembangan karier.\nSertifikat nasional dan akses materi pembelajaran.",
                'education_level' => 'SMA/SMK,D3,D4,S1,Umum',
                'deadline' => '2027-03-30',
                'status' => 'open',
                'registration_link' => 'https://s.id/BeasiswaPC26',
            ],
            [
                'name' => 'Beasiswa 1000 Anak Negeri 2027/2028',
                'provider' => 'Universitas Nusa Putra',
                'category' => 'Universitas',
                'description' => 'Program beasiswa bagi calon mahasiswa sarjana Indonesia dengan berbagai jalur prestasi, bakat, dan afirmasi.',
                'requirements' => "Warga Negara Indonesia.\nCalon mahasiswa program sarjana.\nMemenuhi persyaratan jalur beasiswa yang dipilih.\nMelengkapi dokumen pendukung.\nMengikuti seleksi penerimaan mahasiswa.",
                'benefits' => "Pembebasan biaya perkuliahan selama delapan semester sesuai ketentuan program.",
                'education_level' => 'S1',
                'deadline' => '2026-12-14',
                'status' => 'open',
                'registration_link' => 'https://admission.nusaputra.ac.id/en/beasiswa-1000-anak-negeri',
            ],
            [
                'name' => 'Bantuan UKT ITB 2026/2027',
                'provider' => 'ITB dan Rumah Amal Salman',
                'category' => 'Universitas',
                'description' => 'Program bantuan dan pinjaman UKT untuk mahasiswa ITB yang mengalami kendala pembayaran biaya pendidikan.',
                'requirements' => "Mahasiswa S1 ITB.\nBukan penerima KIP Kuliah.\nMengalami kesulitan pembayaran UKT.\nPengajuan untuk semester satu atau dua tahun akademik 2026/2027.\nMengikuti proses verifikasi.",
                'benefits' => "Bantuan atau pinjaman pembayaran UKT berdasarkan hasil verifikasi penyelenggara.",
                'education_level' => 'S1',
                'deadline' => '2026-12-10',
                'status' => 'open',
                'registration_link' => 'https://bit.ly/salmanbantuUKT_ITB',
            ],
            [
                'name' => 'Beasiswa Unggulan dan Prestasi Esa Unggul',
                'provider' => 'Universitas Esa Unggul',
                'category' => 'Universitas',
                'description' => 'Program dukungan pendidikan bagi calon mahasiswa yang memiliki prestasi akademik maupun nonakademik.',
                'requirements' => "Calon mahasiswa Universitas Esa Unggul.\nMemiliki prestasi sesuai ketentuan program.\nMelengkapi dokumen pendukung.\nMengikuti tahapan seleksi.",
                'benefits' => "Bantuan biaya pendidikan sesuai skema beasiswa dan hasil seleksi universitas.",
                'education_level' => 'S1',
                'deadline' => '2027-01-16',
                'status' => 'open',
                'registration_link' => 'https://beasiswa.esaunggul.ac.id/',
            ],
            [
                'name' => 'Beasiswa Hafiz Quran Esa Unggul',
                'provider' => 'Universitas Esa Unggul',
                'category' => 'Universitas',
                'description' => 'Program dukungan pendidikan bagi calon mahasiswa yang memiliki kemampuan menghafal Al-Quran.',
                'requirements' => "Calon mahasiswa Universitas Esa Unggul.\nMemenuhi ketentuan hafalan Al-Quran dari penyelenggara.\nMelengkapi dokumen pendukung.\nMengikuti proses seleksi.",
                'benefits' => "Bantuan biaya pendidikan sesuai ketentuan dan hasil seleksi universitas.",
                'education_level' => 'S1',
                'deadline' => '2027-01-16',
                'status' => 'open',
                'registration_link' => 'https://beasiswa.esaunggul.ac.id/',
            ],
            [
                'name' => 'Beasiswa Bayan Peduli Batch IV 2026/2027',
                'provider' => 'PT Bayan Resources',
                'category' => 'Swasta',
                'description' => 'Program dukungan pendidikan bagi mahasiswa baru ITB yang memiliki prestasi dan membutuhkan bantuan finansial.',
                'requirements' => "Mahasiswa S1 ITB angkatan 2026.\nUsia maksimal 22 tahun.\nNilai rapor kelas 12 minimal 7.50.\nMemiliki prestasi nonakademik minimal tingkat provinsi.\nMembutuhkan bantuan finansial.\nTidak menerima beasiswa lain.\nMempertahankan IP dan IPK minimal 2.80.",
                'benefits' => "Bantuan UKT.\nBiaya hidup.\nBiaya tugas akhir.\nBiaya wisuda.\nDukungan pendidikan selama delapan semester.",
                'education_level' => 'S1',
                'deadline' => '2026-09-25',
                'status' => 'closed',
                'registration_link' => 'https://kemahasiswaan.itb.ac.id/announcement/2693',
            ],
        ];

        DB::transaction(function () use ($scholarships) {
            foreach ($scholarships as $scholarship) {
                if ($scholarship['deadline'] < now()->toDateString()) {
                    $scholarship['status'] = 'closed';
                }

                Scholarship::updateOrCreate(
                    [
                        'name' => $scholarship['name'],
                        'provider' => $scholarship['provider'],
                    ],
                    $scholarship
                );
            }

            $dummyScholarships = Scholarship::whereIn('name', [
                'Beasiswa Prestasi Nusantara',
                'Beasiswa Generasi Cerdas',
                'Beasiswa Mahasiswa Unggul',
            ])->where('registration_link', 'https://example.com')->get();

            foreach ($dummyScholarships as $dummy) {
                $dummy->users()->detach();
                $dummy->delete();
            }
        });
    }
}