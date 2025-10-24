<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CvController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Fadly Maulana',
            'email' => 'fadlym587@gmail.com',
            'phone' => '+62 321113643',
            'linkedin' => 'linkedin.com/in/fadly-maulana',
            'instagram' => '@fadlyy_',
            'profile' => 'Perkenalkan, saya Fadly Maulana, mahasiswa yang antusias dan memiliki latar belakang di bidang teknologi informasi serta ketertarikan besar pada dunia fotografi dan layanan pelanggan. Saya memiliki kemampuan komunikasi yang baik, mampu bekerja secara tim maupun mandiri, serta terbiasa dengan penggunaan perangkat digital. Saya berkomitmen untuk memberikan pelayanan terbaik kepada pelanggan, bekerja dengan teliti, dan terus belajar demi meningkatkan kualitas kerja.',
            
            'skills' => [
                'Kepemimpinan',
                'Komunikasi',
                'Pemikiran Kritis',
                'Kerja Sama Tim dan Kolaborasi',
                'Adaptasi dan Inovasi'
            ],

            'education' => [
                ['school' => 'MAN 2 CIREBON', 'year' => '2020–2023'],
                ['school' => 'Universitas Teknologi Yogyakarta', 'year' => '2023–Sekarang'],
            ],

            'experience' => [
                [
                    'title' => 'Panitia Open Recruitment Robotika',
                    'year' => '2023',
                    'desc' => 'Mengelola proses perekrutan anggota baru, termasuk koordinasi kegiatan dan komunikasi internal.'
                ],
                [
                    'title' => 'Pengurus Komunitas Robotic UTY',
                    'year' => '2023–Sekarang',
                    'desc' => 'Terlibat dalam kegiatan robotika kampus dan membantu pengembangan tim riset.'
                ],
                [
                    'title' => 'Proyek Website Pengaduan Masyarakat BTN Caruban',
                    'year' => '2024',
                    'desc' => 'Merancang sistem informasi pengaduan berbasis PHP dan MySQL dengan tiga role utama (user, admin, ombudsman). Fokus pada peningkatan efisiensi pelaporan dan respons masyarakat.'
                ],
                [
                    'title' => 'Content Writer – Freelance',
                    'year' => '2020–2021',
                    'desc' => 'Menulis artikel SEO-friendly dan konten media sosial untuk beberapa brand lokal. Berhasil meningkatkan engagement hingga 40% melalui strategi konten kreatif.'
                ],
            ],

            'certifications' => [
                'KETUA ISO (KATAN SELURUH OLAHRAGA) 2021–2022',
                'JUARA 3 Sumatra Robotic Competition',
                'PESERTA Lomba IVRC Robotic Korea 2021–2023'
            ]
        ];

        return view('cv', compact('data'));
    }
}
