<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            [
                'category' => 'twk',
                'title'    => 'Pancasila sebagai Dasar Negara',
                'content'  => '<h2>Pancasila sebagai Dasar Negara</h2>
<p>Pancasila adalah dasar negara Republik Indonesia yang terdiri dari lima sila. Pancasila pertama kali dirumuskan dalam sidang BPUPKI pada 1 Juni 1945 oleh Ir. Soekarno.</p>
<h3>Lima Sila Pancasila</h3>
<ol>
<li><strong>Ketuhanan Yang Maha Esa</strong> — Bangsa Indonesia meyakini adanya Tuhan dan menjunjung tinggi nilai agama.</li>
<li><strong>Kemanusiaan yang Adil dan Beradab</strong> — Mengakui persamaan derajat dan hak asasi manusia.</li>
<li><strong>Persatuan Indonesia</strong> — Mengutamakan persatuan dan kesatuan bangsa di atas kepentingan golongan.</li>
<li><strong>Kerakyatan yang Dipimpin oleh Hikmat Kebijaksanaan dalam Permusyawaratan/Perwakilan</strong> — Kedaulatan di tangan rakyat dan dilaksanakan melalui musyawarah mufakat.</li>
<li><strong>Keadilan Sosial bagi Seluruh Rakyat Indonesia</strong> — Mewujudkan keadilan sosial yang merata bagi seluruh rakyat.</li>
</ol>',
            ],
            [
                'category' => 'twk',
                'title'    => 'UUD 1945 dan Amandemen',
                'content'  => '<h2>UUD 1945</h2>
<p>Undang-Undang Dasar 1945 adalah hukum dasar tertulis negara Indonesia. Disahkan pada 18 Agustus 1945 oleh PPKI.</p>
<h3>Amandemen UUD 1945</h3>
<p>UUD 1945 telah diamandemen sebanyak 4 kali:</p>
<ul>
<li><strong>Amandemen I (1999)</strong> — Membatasi kekuasaan presiden, memperkuat DPR.</li>
<li><strong>Amandemen II (2000)</strong> — HAM, otonomi daerah, pertahanan keamanan.</li>
<li><strong>Amandemen III (2001)</strong> — Pemilihan presiden langsung, MK, KY, DPD.</li>
<li><strong>Amandemen IV (2002)</strong> — Penghapusan DPA, pendidikan, perekonomian nasional.</li>
</ul>',
            ],
            [
                'category' => 'tiu',
                'title'    => 'Logika dan Penalaran',
                'content'  => '<h2>Logika dan Penalaran</h2>
<p>Soal penalaran logis menguji kemampuan menarik kesimpulan dari premis-premis yang diberikan.</p>
<h3>Jenis Penalaran</h3>
<h4>1. Silogisme</h4>
<p>Terdiri dari dua premis dan satu kesimpulan. Contoh:</p>
<ul>
<li>Premis 1: Semua manusia adalah fana.</li>
<li>Premis 2: Socrates adalah manusia.</li>
<li>Kesimpulan: Socrates adalah fana. ✓</li>
</ul>
<h4>2. Analogi</h4>
<p>Menarik persamaan hubungan antara dua pasang kata. Contoh: DOKTER : PASIEN = GURU : MURID</p>
<h4>3. Deret Angka</h4>
<p>Menemukan pola dalam urutan angka. Perhatikan selisih, kelipatan, atau kombinasi keduanya.</p>',
            ],
            [
                'category' => 'tiu',
                'title'    => 'Aritmatika dan Aljabar Dasar',
                'content'  => '<h2>Aritmatika dan Aljabar</h2>
<p>Soal matematika dasar yang sering muncul di TIU meliputi operasi bilangan, persentase, dan persamaan linear.</p>
<h3>Tip Cepat</h3>
<ul>
<li><strong>Persentase:</strong> x% dari y = (x/100) × y</li>
<li><strong>Persamaan linear:</strong> Isolasi variabel ke satu sisi</li>
<li><strong>Rasio & Proporsi:</strong> a/b = c/d → ad = bc</li>
</ul>
<h3>Contoh Soal</h3>
<p>Jika 2x + 4 = 14, maka x = ?</p>
<p>Jawab: 2x = 10, x = <strong>5</strong></p>',
            ],
            [
                'category' => 'tkp',
                'title'    => 'Strategi Menjawab Soal TKP',
                'content'  => '<h2>Tips Menjawab Soal TKP</h2>
<p>TKP (Tes Karakteristik Pribadi) mengukur perilaku dan sikap calon ASN dalam situasi kerja.</p>
<h3>Karakteristik yang Dinilai</h3>
<ul>
<li><strong>Integritas</strong> — Kejujuran, konsisten dengan nilai dan norma.</li>
<li><strong>Orientasi Pelayanan</strong> — Fokus pada kebutuhan masyarakat/klien.</li>
<li><strong>Kemampuan Beradaptasi</strong> — Fleksibel terhadap perubahan.</li>
<li><strong>Pengendalian Diri</strong> — Tetap profesional dalam tekanan.</li>
<li><strong>Semangat Berprestasi</strong> — Motivasi internal untuk berkembang.</li>
</ul>
<h3>Panduan Umum</h3>
<p>Pilih jawaban yang mencerminkan: komunikasi terbuka, kolaborasi, profesionalisme, dan kepentingan organisasi di atas kepentingan pribadi.</p>
<p>Hindari jawaban yang mencerminkan: konflik terbuka, pasif, curang, atau mementingkan diri sendiri.</p>',
            ],
        ];

        foreach ($materials as $material) {
            Material::create($material);
        }
    }
}