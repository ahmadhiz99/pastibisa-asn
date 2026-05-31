<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // ── TWK (5 soal sample) ───────────────────────────────────────────────
        $twkQuestions = [
            [
                'question_text' => 'Pancasila sebagai dasar negara Indonesia pertama kali dirumuskan oleh...',
                'options'       => [
                    'A' => 'Ir. Soekarno',
                    'B' => 'Moh. Hatta',
                    'C' => 'Moh. Yamin',
                    'D' => 'Soepomo',
                    'E' => 'Agus Salim',
                ],
                'correct_answer' => 'A',
            ],
            [
                'question_text' => 'UUD 1945 pertama kali disahkan pada tanggal...',
                'options'       => [
                    'A' => '1 Juni 1945',
                    'B' => '17 Agustus 1945',
                    'C' => '18 Agustus 1945',
                    'D' => '29 Agustus 1945',
                    'E' => '5 Juli 1945',
                ],
                'correct_answer' => 'C',
            ],
            [
                'question_text' => 'Semboyan negara Indonesia yang terdapat pada lambang Garuda Pancasila adalah...',
                'options'       => [
                    'A' => 'Bhineka Tunggal Ika',
                    'B' => 'Pancasila',
                    'C' => 'Tut Wuri Handayani',
                    'D' => 'Rastra Sewakottama',
                    'E' => 'Adhitya Karya Mahatva Yodha',
                ],
                'correct_answer' => 'A',
            ],
            [
                'question_text' => 'Lembaga negara yang berwenang mengubah UUD 1945 adalah...',
                'options'       => [
                    'A' => 'DPR',
                    'B' => 'DPD',
                    'C' => 'MPR',
                    'D' => 'Presiden',
                    'E' => 'Mahkamah Konstitusi',
                ],
                'correct_answer' => 'C',
            ],
            [
                'question_text' => 'Hak yang tidak dapat dikurangi dalam keadaan apapun (non-derogable rights) menurut UUD 1945 adalah...',
                'options'       => [
                    'A' => 'Hak bekerja',
                    'B' => 'Hak pendidikan',
                    'C' => 'Hak hidup',
                    'D' => 'Hak memilih',
                    'E' => 'Hak berkumpul',
                ],
                'correct_answer' => 'C',
            ],
        ];

        foreach ($twkQuestions as $q) {
            Question::create(array_merge($q, ['category' => 'twk', 'weights' => null]));
        }

        // ── TIU (5 soal sample) ───────────────────────────────────────────────
        $tiuQuestions = [
            [
                'question_text' => 'Jika 3x + 7 = 22, maka nilai x adalah...',
                'options'       => [
                    'A' => '3',
                    'B' => '4',
                    'C' => '5',
                    'D' => '6',
                    'E' => '7',
                ],
                'correct_answer' => 'C',
            ],
            [
                'question_text' => 'BUKU : PERPUSTAKAAN = LUKISAN : ...',
                'options'       => [
                    'A' => 'Seniman',
                    'B' => 'Galeri',
                    'C' => 'Warna',
                    'D' => 'Kanvas',
                    'E' => 'Museum',
                ],
                'correct_answer' => 'B',
            ],
            [
                'question_text' => 'Deret: 2, 4, 8, 16, ... Bilangan berikutnya adalah...',
                'options'       => [
                    'A' => '24',
                    'B' => '28',
                    'C' => '32',
                    'D' => '36',
                    'E' => '64',
                ],
                'correct_answer' => 'C',
            ],
            [
                'question_text' => 'Semua dokter adalah sarjana. Budi adalah sarjana. Maka...',
                'options'       => [
                    'A' => 'Budi pasti dokter',
                    'B' => 'Budi bukan dokter',
                    'C' => 'Budi mungkin dokter',
                    'D' => 'Semua sarjana adalah dokter',
                    'E' => 'Tidak dapat disimpulkan',
                ],
                'correct_answer' => 'C',
            ],
            [
                'question_text' => 'Sebuah persegi panjang memiliki panjang 12 cm dan lebar 8 cm. Luas persegi panjang tersebut adalah...',
                'options'       => [
                    'A' => '80 cm²',
                    'B' => '88 cm²',
                    'C' => '96 cm²',
                    'D' => '104 cm²',
                    'E' => '112 cm²',
                ],
                'correct_answer' => 'C',
            ],
        ];

        foreach ($tiuQuestions as $q) {
            Question::create(array_merge($q, ['category' => 'tiu', 'weights' => null]));
        }

        // ── TKP (5 soal sample) ───────────────────────────────────────────────
        $tkpQuestions = [
            [
                'question_text' => 'Atasan Anda meminta laporan selesai hari ini, padahal Anda sedang mengerjakan tugas lain yang juga mendesak. Yang Anda lakukan adalah...',
                'options'       => [
                    'A' => 'Menyelesaikan tugas yang lebih dulu diminta atasan',
                    'B' => 'Meminta bantuan rekan kerja untuk salah satu tugas',
                    'C' => 'Memberitahu atasan tentang kondisi dan meminta prioritas',
                    'D' => 'Mengerjakan keduanya sekaligus seadanya',
                    'E' => 'Memilih tugas yang lebih mudah dikerjakan',
                ],
                'correct_answer' => 'C',
                'weights' => ['A' => 3, 'B' => 4, 'C' => 5, 'D' => 2, 'E' => 1],
            ],
            [
                'question_text' => 'Rekan kerja Anda sering datang terlambat dan mempengaruhi produktivitas tim. Sikap Anda adalah...',
                'options'       => [
                    'A' => 'Membiarkan karena bukan urusan Anda',
                    'B' => 'Langsung melaporkan ke atasan',
                    'C' => 'Menegur langsung dengan kasar agar kapok',
                    'D' => 'Mengajak bicara secara pribadi dan mencari solusi',
                    'E' => 'Bergosip dengan rekan lain tentang perilakunya',
                ],
                'correct_answer' => 'D',
                'weights' => ['A' => 1, 'B' => 3, 'C' => 2, 'D' => 5, 'E' => 1],
            ],
            [
                'question_text' => 'Anda mendapat tugas baru yang belum pernah Anda kerjakan sebelumnya. Reaksi Anda adalah...',
                'options'       => [
                    'A' => 'Menolak karena merasa tidak kompeten',
                    'B' => 'Menerima dan langsung berusaha mempelajarinya',
                    'C' => 'Menerima tetapi menunggu ada yang mengajari',
                    'D' => 'Menyerahkan tugas tersebut ke orang lain',
                    'E' => 'Mengerjakan asal-asalan saja',
                ],
                'correct_answer' => 'B',
                'weights' => ['A' => 1, 'B' => 5, 'C' => 3, 'D' => 2, 'E' => 1],
            ],
            [
                'question_text' => 'Saat rapat, ide Anda dikritik habis-habisan oleh rekan lain. Anda akan...',
                'options'       => [
                    'A' => 'Marah dan mempertahankan ide dengan emosional',
                    'B' => 'Diam dan tidak mau berpendapat lagi',
                    'C' => 'Mendengarkan kritik, mengevaluasi, dan memperbaiki ide',
                    'D' => 'Mencari dukungan dari rekan yang setuju dengan Anda',
                    'E' => 'Langsung menarik ide tanpa pertimbangan',
                ],
                'correct_answer' => 'C',
                'weights' => ['A' => 1, 'B' => 2, 'C' => 5, 'D' => 3, 'E' => 2],
            ],
            [
                'question_text' => 'Anda menemukan rekan kerja melakukan kecurangan kecil dalam laporan keuangan. Anda akan...',
                'options'       => [
                    'A' => 'Ikut serta karena menguntungkan semua pihak',
                    'B' => 'Pura-pura tidak tahu',
                    'C' => 'Mengingatkan rekan tersebut secara pribadi terlebih dahulu',
                    'D' => 'Langsung melaporkan ke atasan tanpa teguran dulu',
                    'E' => 'Mengancam rekan tersebut',
                ],
                'correct_answer' => 'C',
                'weights' => ['A' => 1, 'B' => 1, 'C' => 5, 'D' => 4, 'E' => 1],
            ],
        ];

        foreach ($tkpQuestions as $q) {
            Question::create(array_merge($q, ['category' => 'tkp']));
        }
    }
}