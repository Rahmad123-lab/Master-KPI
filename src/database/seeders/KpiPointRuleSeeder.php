<?php

namespace Database\Seeders;

use App\Models\KpiPointRule;
use Illuminate\Database\Seeder;

class KpiPointRuleSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            [
                'rule_code' => 'POINT-001',
                'rule_name' => 'Perbaikan Peralatan Elektronik Kecil',
                'description' => 'Mengerjakan perbaikan atau troubleshooting peralatan elektronik kecil pada Departemen Kendali Pengukuran.',
                'point_guideline' => 'Contoh dalam dokumen: peralatan elektronik dengan biaya rendah yang berhasil diperbaiki, menghasilkan penghematan biaya 3.000–10.000 Yuan. Catatan dokumen: dapat ditambahkan 2 poin.',
                'suggested_points' => 2,
                'sort_order' => 1,
            ],
            [
                'rule_code' => 'POINT-002',
                'rule_name' => 'Perbaikan Peralatan Elektronik Besar',
                'description' => 'Mengerjakan perbaikan atau troubleshooting peralatan elektronik besar pada Departemen Kendali Pengukuran.',
                'point_guideline' => 'Contoh dalam dokumen: peralatan elektronik dengan biaya tinggi yang berhasil diperbaiki, menghasilkan penghematan biaya 10.000–50.000 Yuan. Catatan dokumen: dapat ditambahkan 5 poin.',
                'suggested_points' => 5,
                'sort_order' => 2,
            ],
            [
                'rule_code' => 'POINT-003',
                'rule_name' => 'Penugasan Khusus Perusahaan',
                'description' => 'Menjalankan penugasan khusus dari perusahaan dengan baik.',
                'point_guideline' => 'Contoh dalam dokumen: penugasan terkait pemecahan masalah dalam lingkup perusahaan atau masyarakat luas, baik dari sisi ilmu pengetahuan maupun bidang lainnya. Catatan dokumen: dapat ditambahkan 3 poin. Parameter, koridor, dokumentasi, dan eviden masih perlu ditetapkan.',
                'suggested_points' => 3,
                'sort_order' => 3,
            ],
            [
                'rule_code' => 'POINT-004',
                'rule_name' => 'Menemukan Potensi Bahaya',
                'description' => 'Berhasil menemukan potensi bahaya yang dapat memengaruhi keselamatan dan proses produksi.',
                'point_guideline' => 'Contoh dalam dokumen: potensi bahaya yang ditemukan saat inspeksi atau pemeriksaan dan berpotensi mengganggu produksi alumina serta mengancam keselamatan pekerja. Catatan dokumen: dapat ditambahkan 2 poin. Perlu klarifikasi perbedaannya dengan tanggung jawab harian.',
                'suggested_points' => 2,
                'sort_order' => 4,
            ],
            [
                'rule_code' => 'POINT-005',
                'rule_name' => 'Penghargaan atau Kompetisi Perusahaan',
                'description' => 'Mendapat penghargaan atau memenangkan kompetisi yang diadakan oleh perusahaan.',
                'point_guideline' => 'Contoh dalam dokumen: membawa nama baik Departemen Kendali Pengukuran yang terintegrasi dengan Divisi Power Station melalui lomba atau kompetisi. Catatan dokumen: peserta dan leader dapat ditambahkan 3 poin.',
                'suggested_points' => 3,
                'sort_order' => 5,
            ],
            [
                'rule_code' => 'POINT-006',
                'rule_name' => 'Pengumuman atau Pemberitahuan Departemen/Divisi',
                'description' => 'Penambahan poin berdasarkan pengumuman atau pemberitahuan yang dikeluarkan oleh departemen atau divisi.',
                'point_guideline' => 'Contoh dalam dokumen: dedikasi dalam kemampuan teknis maupun nonteknis untuk penyelesaian masalah yang diumumkan oleh Departemen Kendali Pengukuran. Poin mengikuti isi pemberitahuan. Parameter masih perlu ditetapkan.',
                'suggested_points' => null,
                'sort_order' => 6,
            ],
        ];

        foreach ($rules as $rule) {
            KpiPointRule::updateOrCreate(
                ['rule_code' => $rule['rule_code']],
                array_merge($rule, [
                    'is_active' => true,
                ])
            );
        }
    }
}
