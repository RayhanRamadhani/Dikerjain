<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoUser = User::where('email', 'demo@dikerjain.test')->firstOrFail();
        $gugunUser = User::where('email', 'gugun@dikerjain.test')->firstOrFail();

        $demoUser->tasks()->delete();
        $gugunUser->tasks()->delete();

        $this->createTasks($demoUser, $this->demoTasks());
        $this->createTasks($gugunUser, $this->gugunTasks());
    }

    /**
     * @param  array<int, array<string, mixed>>  $tasks
     */
    private function createTasks(User $user, array $tasks): void
    {
        foreach ($tasks as $taskData) {
            $subtasks = $taskData['subtasks'] ?? [];
            unset($taskData['subtasks']);

            $task = $user->tasks()->create($taskData);

            if ($subtasks !== []) {
                $task->subtasks()->createMany($subtasks);
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function demoTasks(): array
    {
        return [
            [
                'title' => 'Selesaikan laporan praktikum fisika',
                'description' => 'Laporan percobaan ayunan sederhana, dikumpulkan besok malam.',
                'deadline' => now()->addDay()->setTime(23, 59),
                'is_important' => true,
                'is_urgent' => true,
                'status' => 'todo',
                'subtasks' => [
                    ['title' => 'Kumpulkan data percobaan', 'is_important' => true, 'is_urgent' => true, 'is_done' => true],
                    ['title' => 'Buat grafik dan analisis', 'is_important' => true, 'is_urgent' => true, 'is_done' => false],
                    ['title' => 'Rapikan format laporan', 'is_important' => false, 'is_urgent' => true, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Kumpulkan revisi proposal skripsi',
                'description' => 'Revisi dari dosen pembimbing setelah seminar proposal.',
                'deadline' => now()->setTime(16, 0),
                'is_important' => true,
                'is_urgent' => true,
                'status' => 'doing',
                'subtasks' => [
                    ['title' => 'Perbaiki rumusan masalah', 'is_important' => true, 'is_urgent' => true, 'is_done' => true],
                    ['title' => 'Update daftar pustaka', 'is_important' => true, 'is_urgent' => false, 'is_done' => false],
                    ['title' => 'Minta review dosen pembimbing', 'is_important' => true, 'is_urgent' => true, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Bayar tagihan listrik dan internet',
                'description' => 'Sudah lewat jatuh tempo, segera bayar lewat mobile banking.',
                'deadline' => now()->subDays(2)->setTime(10, 0),
                'is_important' => true,
                'is_urgent' => true,
                'status' => 'todo',
            ],
            [
                'title' => 'Belajar materi UAS kalkulus',
                'description' => 'Fokus ke turunan, integral, dan aplikasinya.',
                'deadline' => now()->addDays(3)->setTime(19, 0),
                'is_important' => true,
                'is_urgent' => true,
                'status' => 'todo',
                'subtasks' => [
                    ['title' => 'Latihan soal turunan', 'is_important' => true, 'is_urgent' => true, 'is_done' => false],
                    ['title' => 'Ringkas rumus integral', 'is_important' => true, 'is_urgent' => false, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Kirim lamaran magang',
                'description' => 'Lamaran ke perusahaan teknologi, deadline besok siang.',
                'deadline' => now()->addDay()->setTime(12, 0),
                'is_important' => true,
                'is_urgent' => true,
                'status' => 'todo',
                'subtasks' => [
                    ['title' => 'Update CV', 'is_important' => true, 'is_urgent' => true, 'is_done' => true],
                    ['title' => 'Tulis surat lamaran', 'is_important' => true, 'is_urgent' => true, 'is_done' => false],
                    ['title' => 'Kirim berkas via email', 'is_important' => true, 'is_urgent' => true, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Rencanakan jadwal belajar semester depan',
                'description' => 'Susun rencana mingguan supaya tidak menumpuk di akhir semester.',
                'deadline' => now()->addDays(14)->setTime(20, 0),
                'is_important' => true,
                'is_urgent' => false,
                'status' => 'todo',
                'subtasks' => [
                    ['title' => 'Cek kalender akademik', 'is_important' => true, 'is_urgent' => false, 'is_done' => true],
                    ['title' => 'Tentukan target per mata kuliah', 'is_important' => true, 'is_urgent' => false, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Rapikan portofolio GitHub',
                'description' => 'Tambahkan README dan rapikan repository proyek kuliah.',
                'deadline' => now()->addDays(7)->setTime(21, 0),
                'is_important' => true,
                'is_urgent' => false,
                'status' => 'doing',
                'subtasks' => [
                    ['title' => 'Pilih 3 proyek terbaik', 'is_important' => true, 'is_urgent' => false, 'is_done' => true],
                    ['title' => 'Tulis README tiap proyek', 'is_important' => true, 'is_urgent' => false, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Mulai belajar bahasa Inggris tiap hari',
                'description' => 'Latihan listening dan speaking minimal 20 menit sehari.',
                'deadline' => null,
                'is_important' => true,
                'is_urgent' => false,
                'status' => 'todo',
                'subtasks' => [
                    ['title' => 'Pasang aplikasi belajar', 'is_important' => true, 'is_urgent' => false, 'is_done' => true],
                    ['title' => 'Jadwalkan 20 menit per hari', 'is_important' => true, 'is_urgent' => false, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Baca buku Atomic Habits sampai bab 5',
                'description' => 'Catat poin penting yang bisa diterapkan ke rutinitas.',
                'deadline' => null,
                'is_important' => true,
                'is_urgent' => false,
                'status' => 'done',
                'completed_at' => now()->subDays(5)->setTime(20, 0),
                'subtasks' => [
                    ['title' => 'Baca bab 1-3', 'is_important' => true, 'is_urgent' => false, 'is_done' => true],
                    ['title' => 'Baca bab 4-5 dan catat', 'is_important' => true, 'is_urgent' => false, 'is_done' => true],
                ],
            ],
            [
                'title' => 'Balas chat grup kelas',
                'description' => 'Konfirmasi jadwal belajar kelompok minggu ini.',
                'deadline' => now()->setTime(21, 0),
                'is_important' => false,
                'is_urgent' => true,
                'status' => 'todo',
            ],
            [
                'title' => 'Beli perlengkapan kos',
                'description' => 'Sabun, sampo, dan kebutuhan dapur yang sudah habis.',
                'deadline' => now()->addDays(2)->setTime(17, 0),
                'is_important' => false,
                'is_urgent' => true,
                'status' => 'todo',
                'subtasks' => [
                    ['title' => 'Buat daftar belanja', 'is_important' => false, 'is_urgent' => true, 'is_done' => true],
                    ['title' => 'Belanja di minimarket', 'is_important' => false, 'is_urgent' => true, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Ikut rapat organisasi',
                'description' => 'Bahas persiapan acara kampus bulan depan.',
                'deadline' => now()->addDay()->setTime(19, 30),
                'is_important' => false,
                'is_urgent' => true,
                'status' => 'todo',
            ],
            [
                'title' => 'Tonton series rekomendasi teman',
                'description' => 'Tonton saat waktu luang, tidak perlu buru-buru.',
                'deadline' => null,
                'is_important' => false,
                'is_urgent' => false,
                'status' => 'todo',
            ],
            [
                'title' => 'Rapikan folder Download laptop',
                'description' => 'Sortir file kuliah dan hapus duplikat.',
                'deadline' => null,
                'is_important' => false,
                'is_urgent' => false,
                'status' => 'todo',
                'subtasks' => [
                    ['title' => 'Hapus file duplikat', 'is_important' => false, 'is_urgent' => false, 'is_done' => false],
                    ['title' => 'Susun folder per kategori', 'is_important' => false, 'is_urgent' => false, 'is_done' => false],
                ],
            ],
            [
                'title' => 'Coba resep baru akhir pekan',
                'description' => 'Coba resep pasta sederhana dari video yang tersimpan.',
                'deadline' => now()->addDays(5)->setTime(11, 0),
                'is_important' => false,
                'is_urgent' => false,
                'status' => 'done',
                'completed_at' => now()->subDay()->setTime(13, 0),
                'subtasks' => [
                    ['title' => 'Beli bahan masakan', 'is_important' => false, 'is_urgent' => false, 'is_done' => true],
                    ['title' => 'Masak dan foto hasil', 'is_important' => false, 'is_urgent' => false, 'is_done' => true],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function gugunTasks(): array
    {
        return [
            [
                'title' => 'Riset provider AI untuk proyek',
                'description' => 'Bandingkan Gemini, OpenAI, dan Claude dari sisi harga dan limit.',
                'deadline' => now()->addDays(10)->setTime(20, 0),
                'is_important' => true,
                'is_urgent' => false,
                'status' => 'doing',
            ],
            [
                'title' => 'Susun jadwal piket kos',
                'description' => 'Bagi jadwal kebersihan untuk penghuni kos.',
                'deadline' => now()->addDay()->setTime(18, 0),
                'is_important' => false,
                'is_urgent' => true,
                'status' => 'todo',
            ],
            [
                'title' => 'Backup data laptop',
                'description' => 'Pindahkan file penting ke hard disk eksternal.',
                'deadline' => null,
                'is_important' => true,
                'is_urgent' => false,
                'status' => 'done',
                'completed_at' => now()->subDays(2)->setTime(22, 0),
            ],
        ];
    }
}
