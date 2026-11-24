<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['title' => 'Rapat Kerja Pengurus', 'division' => 'Pengurus Inti', 'date' => '2026-10-10', 'status' => 'Berjalan', 'location' => 'Sekretariat FDI', 'description' => 'Evaluasi dan koordinasi program kerja pengurus.'],
            ['title' => 'Upgrading Pengurus', 'division' => 'PSDM', 'date' => '2026-10-18', 'status' => 'Coming Soon', 'location' => 'Aula UMM', 'description' => 'Kegiatan pengembangan kapasitas dan kekompakan pengurus.'],
            ['title' => 'Media Campaign FDI', 'division' => 'MENHAS', 'date' => '2026-10-22', 'status' => 'Coming Soon', 'location' => 'Online', 'description' => 'Publikasi dan kampanye kegiatan FDI melalui media sosial.'],
            ['title' => 'Forum Diskusi Internal', 'division' => 'Organisasi', 'date' => '2026-10-14', 'status' => 'Berjalan', 'location' => 'Sekretariat FDI', 'description' => 'Forum untuk membahas evaluasi organisasi dan kebutuhan anggota.'],
            ['title' => 'Pendampingan PKM', 'division' => 'PKM', 'date' => '2026-10-25', 'status' => 'Coming Soon', 'location' => 'Laboratorium Informatika', 'description' => 'Pendampingan penyusunan proposal PKM anggota FDI.'],
            ['title' => 'Prediksi LKTI', 'division' => 'Prediksi', 'date' => '2026-11-05', 'status' => 'Coming Soon', 'location' => 'Universitas Muhammadiyah Malang', 'description' => 'Program kerja pengembangan dan pendampingan karya ilmiah.'],
        ];
        foreach ($programs as $program) {
            Program::updateOrCreate(['title' => $program['title']], $program);
        }
    }
}
