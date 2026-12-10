<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password123');
        $now = Carbon::now('Asia/Jakarta');
        $todayDate = $now->toDateString();

        // 1. Akun Admin (1 akun)
        User::updateOrCreate(
            ['email' => 'admin@unpam.ac.id'],
            [
                'name' => 'Administrator SiPresensi',
                'password' => $password,
                'role' => 'admin',
                'nim_nidn' => 'ADM000001',
                'kelas' => null,
                'email_verified_at' => $now,
            ]
        );

        // 2. Akun Dosen (2 akun)
        $dosen1 = User::updateOrCreate(
            ['email' => 'dosen1@unpam.ac.id'],
            [
                'name' => 'Jaka Sutresna, S.Kom., M.Kom.',
                'password' => $password,
                'role' => 'dosen',
                'nim_nidn' => '0415088801',
                'kelas' => null,
                'email_verified_at' => $now,
            ]
        );

        $dosen2 = User::updateOrCreate(
            ['email' => 'dosen2@unpam.ac.id'],
            [
                'name' => 'Dr. Siti Rahmawati, S.Kom., M.TI.',
                'password' => $password,
                'role' => 'dosen',
                'nim_nidn' => '0422098502',
                'kelas' => null,
                'email_verified_at' => $now,
            ]
        );

        // 3. Akun Mahasiswa kelas 07TPLP023 (5 akun)
        $mahasiswaData = [
            [
                'name' => 'Leonardo Hardi Virgo',
                'email' => 'leonardo@unpam.ac.id',
                'nim_nidn' => '231011402704',
                'kelas' => '07TPLP023',
            ],
            [
                'name' => 'Aulia Putri Maharani',
                'email' => 'aulia@unpam.ac.id',
                'nim_nidn' => '231011402705',
                'kelas' => '07TPLP023',
            ],
            [
                'name' => 'Rizky Pratama Putra',
                'email' => 'rizky@unpam.ac.id',
                'nim_nidn' => '231011402706',
                'kelas' => '07TPLP023',
            ],
            [
                'name' => 'Nadia Kusuma Dewi',
                'email' => 'nadia@unpam.ac.id',
                'nim_nidn' => '231011402707',
                'kelas' => '07TPLP023',
            ],
            [
                'name' => 'Dimas Saputra Wijaya',
                'email' => 'dimas@unpam.ac.id',
                'nim_nidn' => '231011402708',
                'kelas' => '07TPLP023',
            ],
        ];

        $mahasiswaList = [];
        foreach ($mahasiswaData as $mhs) {
            $mahasiswaList[$mhs['nim_nidn']] = User::updateOrCreate(
                ['email' => $mhs['email']],
                [
                    'name' => $mhs['name'],
                    'password' => $password,
                    'role' => 'mahasiswa',
                    'nim_nidn' => $mhs['nim_nidn'],
                    'kelas' => $mhs['kelas'],
                    'email_verified_at' => $now,
                ]
            );
        }

        $leonardo = $mahasiswaList['231011402704'];
        $aulia = $mahasiswaList['231011402705'];
        $rizky = $mahasiswaList['231011402706'];
        $nadia = $mahasiswaList['231011402707'];
        $dimas = $mahasiswaList['231011402708'];

        // 4. Jadwal Mata Kuliah kelas 07TPLP023 (5 jadwal, termasuk jadwal hari ini)
        $hariList = Schedule::HARI_LIST;
        $hariIniRaw = Schedule::hariIni($now);
        $hariAktif = in_array($hariIniRaw, $hariList, true) ? $hariIniRaw : 'Senin';
        $hariIndex = array_search($hariAktif, $hariList, true);
        $hariLain1 = $hariList[($hariIndex + 1) % count($hariList)];
        $hariLain2 = $hariList[($hariIndex + 2) % count($hariList)];

        // Jam jadwal 1 (Hari ini - sedang berlangsung & masih dalam batas toleransi untuk tes Hadir)
        if ($now->hour < 21) {
            $mk1Mulai = $now->copy()->subMinutes(5)->format('H:i:00');
            $mk1Selesai = $now->copy()->addHours(2)->format('H:i:00');
        } else {
            $mk1Mulai = '21:30:00';
            $mk1Selesai = '23:55:00';
        }

        // Jam jadwal 2 (Hari ini - sudah selesai agar dosen bisa langsung tes Tandai Alpha)
        if ($now->hour >= 3) {
            $mk2Mulai = $now->copy()->subHours(2)->subMinutes(30)->format('H:i:00');
            $mk2Selesai = $now->copy()->subMinutes(30)->format('H:i:00');
        } else {
            $mk2Mulai = '00:01:00';
            $mk2Selesai = '00:15:00';
        }

        // Jam jadwal 3 (Hari ini - lewat batas toleransi 15 menit agar mahasiswa bisa tes Terlambat)
        if ($now->hour >= 1 && $now->hour < 22) {
            $mk3Mulai = $now->copy()->subMinutes(30)->format('H:i:00');
            $mk3Selesai = $now->copy()->addMinutes(90)->format('H:i:00');
        } else {
            $mk3Mulai = '08:00:00';
            $mk3Selesai = '09:40:00';
        }

        $mkWeb2 = Schedule::updateOrCreate(
            ['kode_mk' => '22TIF0433', 'kelas' => '07TPLP023'],
            [
                'nama_mk' => 'Pemrograman Web 2',
                'dosen_id' => $dosen1->id,
                'hari' => $hariAktif,
                'jam_mulai' => $mk1Mulai,
                'jam_selesai' => $mk1Selesai,
                'toleransi_menit' => 15,
            ]
        );

        $mkRpl = Schedule::updateOrCreate(
            ['kode_mk' => '22TIF0443', 'kelas' => '07TPLP023'],
            [
                'nama_mk' => 'Rekayasa Perangkat Lunak',
                'dosen_id' => $dosen1->id,
                'hari' => $hariAktif,
                'jam_mulai' => $mk2Mulai,
                'jam_selesai' => $mk2Selesai,
                'toleransi_menit' => 15,
            ]
        );

        $mkAi = Schedule::updateOrCreate(
            ['kode_mk' => '22TIF0453', 'kelas' => '07TPLP023'],
            [
                'nama_mk' => 'Kecerdasan Buatan',
                'dosen_id' => $dosen2->id,
                'hari' => $hariAktif,
                'jam_mulai' => $mk3Mulai,
                'jam_selesai' => $mk3Selesai,
                'toleransi_menit' => 15,
            ]
        );

        $mkMobile = Schedule::updateOrCreate(
            ['kode_mk' => '22TIF0463', 'kelas' => '07TPLP023'],
            [
                'nama_mk' => 'Pemrograman Mobile',
                'dosen_id' => $dosen2->id,
                'hari' => $hariLain1,
                'jam_mulai' => '09:40:00',
                'jam_selesai' => '11:20:00',
                'toleransi_menit' => 15,
            ]
        );

        $mkSecurity = Schedule::updateOrCreate(
            ['kode_mk' => '22TIF0473', 'kelas' => '07TPLP023'],
            [
                'nama_mk' => 'Keamanan Informasi',
                'dosen_id' => $dosen1->id,
                'hari' => $hariLain2,
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '14:40:00',
                'toleransi_menit' => 15,
            ]
        );

        // 5. Data Dummy Presensi (mencakup Hadir, Terlambat, Izin, Sakit, Alpha)
        $pertemuanLalu = $now->copy()->subDays(7)->toDateString();
        $pertemuanKemarin = $now->copy()->subDays(2)->toDateString();

        $attendancesData = [
            // Pertemuan minggu lalu - Pemrograman Web 2 (semua 5 status terwakili)
            [
                'user_id' => $leonardo->id,
                'schedule_id' => $mkWeb2->id,
                'tanggal' => $pertemuanLalu,
                'waktu_presensi' => '08:05:00',
                'status' => 'Hadir',
                'keterangan' => 'Presensi tepat waktu',
            ],
            [
                'user_id' => $aulia->id,
                'schedule_id' => $mkWeb2->id,
                'tanggal' => $pertemuanLalu,
                'waktu_presensi' => '08:23:00',
                'status' => 'Terlambat',
                'keterangan' => 'Melewati batas toleransi 15 menit',
            ],
            [
                'user_id' => $rizky->id,
                'schedule_id' => $mkWeb2->id,
                'tanggal' => $pertemuanLalu,
                'waktu_presensi' => null,
                'status' => 'Izin',
                'keterangan' => 'Izin urusan keluarga (disetujui dosen)',
            ],
            [
                'user_id' => $nadia->id,
                'schedule_id' => $mkWeb2->id,
                'tanggal' => $pertemuanLalu,
                'waktu_presensi' => null,
                'status' => 'Sakit',
                'keterangan' => 'Sakit flu dengan surat dokter',
            ],
            [
                'user_id' => $dimas->id,
                'schedule_id' => $mkWeb2->id,
                'tanggal' => $pertemuanLalu,
                'waktu_presensi' => null,
                'status' => 'Alpha',
                'keterangan' => 'Tidak hadir tanpa keterangan',
            ],

            // Pertemuan 2 hari lalu - Pemrograman Mobile
            [
                'user_id' => $leonardo->id,
                'schedule_id' => $mkMobile->id,
                'tanggal' => $pertemuanKemarin,
                'waktu_presensi' => '09:44:00',
                'status' => 'Hadir',
                'keterangan' => 'Presensi tepat waktu',
            ],
            [
                'user_id' => $aulia->id,
                'schedule_id' => $mkMobile->id,
                'tanggal' => $pertemuanKemarin,
                'waktu_presensi' => '09:48:00',
                'status' => 'Hadir',
                'keterangan' => 'Presensi tepat waktu',
            ],
            [
                'user_id' => $rizky->id,
                'schedule_id' => $mkMobile->id,
                'tanggal' => $pertemuanKemarin,
                'waktu_presensi' => '10:05:00',
                'status' => 'Terlambat',
                'keterangan' => 'Terlambat masuk kelas',
            ],
            [
                'user_id' => $nadia->id,
                'schedule_id' => $mkMobile->id,
                'tanggal' => $pertemuanKemarin,
                'waktu_presensi' => '09:42:00',
                'status' => 'Hadir',
                'keterangan' => 'Presensi tepat waktu',
            ],
            [
                'user_id' => $dimas->id,
                'schedule_id' => $mkMobile->id,
                'tanggal' => $pertemuanKemarin,
                'waktu_presensi' => null,
                'status' => 'Alpha',
                'keterangan' => 'Tidak melakukan presensi hingga jadwal berakhir',
            ],

            // Hari ini - Pemrograman Web 2 (Leonardo sengaja belum absen agar bisa langsung tes Absen Masuk)
            [
                'user_id' => $aulia->id,
                'schedule_id' => $mkWeb2->id,
                'tanggal' => $todayDate,
                'waktu_presensi' => $now->format('H:i:00'),
                'status' => 'Hadir',
                'keterangan' => 'Presensi tepat waktu',
            ],

            // Hari ini - Rekayasa Perangkat Lunak (sudah selesai; Rizky & Dimas belum absen agar Dosen bisa tes Tandai Alpha)
            [
                'user_id' => $leonardo->id,
                'schedule_id' => $mkRpl->id,
                'tanggal' => $todayDate,
                'waktu_presensi' => Carbon::parse($mk2Mulai)->addMinutes(4)->format('H:i:00'),
                'status' => 'Hadir',
                'keterangan' => 'Presensi tepat waktu',
            ],
            [
                'user_id' => $aulia->id,
                'schedule_id' => $mkRpl->id,
                'tanggal' => $todayDate,
                'waktu_presensi' => Carbon::parse($mk2Mulai)->addMinutes(22)->format('H:i:00'),
                'status' => 'Terlambat',
                'keterangan' => 'Terlambat melewati toleransi',
            ],
            [
                'user_id' => $nadia->id,
                'schedule_id' => $mkRpl->id,
                'tanggal' => $todayDate,
                'waktu_presensi' => null,
                'status' => 'Sakit',
                'keterangan' => 'Surat keterangan dokter',
            ],
        ];

        foreach ($attendancesData as $att) {
            Attendance::updateOrCreate(
                [
                    'user_id' => $att['user_id'],
                    'schedule_id' => $att['schedule_id'],
                    'tanggal' => $att['tanggal'],
                ],
                [
                    'waktu_presensi' => $att['waktu_presensi'],
                    'status' => $att['status'],
                    'keterangan' => $att['keterangan'],
                ]
            );
        }

        // 6. Buat file dummy bukti izin/sakit di storage/app/public/bukti_izin
        $buktiSakitPath = 'bukti_izin/surat-keterangan-sakit-rizky.png';
        $buktiIzinPath = 'bukti_izin/surat-izin-seminar-leonardo.png';

        $this->generateDummyProofImage(
            $buktiSakitPath,
            'SURAT KETERANGAN SAKIT',
            'Nama: Rizky Pratama Putra (231011402706)',
            'Keterangan: Istirahat medis selama 1 hari',
            'Klinik Pratama Universitas Pamulang'
        );

        $this->generateDummyProofImage(
            $buktiIzinPath,
            'SURAT PERMOHONAN IZIN',
            'Nama: Leonardo Hardi Virgo (231011402704)',
            'Keperluan: Delegasi Seminar Nasional TI',
            'Himpunan Mahasiswa Teknik Informatika'
        );

        // 7. Data Dummy Pengajuan Izin/Sakit (2 pengajuan)
        LeaveRequest::updateOrCreate(
            [
                'user_id' => $rizky->id,
                'schedule_id' => $mkWeb2->id,
                'tanggal' => $todayDate,
            ],
            [
                'jenis_izin' => 'Sakit',
                'alasan' => 'Mengalami demam tinggi sejak pagi hari dan disarankan dokter untuk beristirahat.',
                'bukti_file' => $buktiSakitPath,
                'status' => 'Pending',
                'approved_by' => null,
                'catatan_dosen' => null,
            ]
        );

        LeaveRequest::updateOrCreate(
            [
                'user_id' => $leonardo->id,
                'schedule_id' => $mkSecurity->id,
                'tanggal' => $now->copy()->addDays(2)->toDateString(),
            ],
            [
                'jenis_izin' => 'Izin',
                'alasan' => 'Mengikuti kegiatan Seminar Nasional Teknik Informatika sebagai delegasi kampus.',
                'bukti_file' => $buktiIzinPath,
                'status' => 'Pending',
                'approved_by' => null,
                'catatan_dosen' => null,
            ]
        );
    }

    /**
     * Membuat file gambar bukti dummy yang valid di disk public agar dapat dipratinjau/diunduh.
     */
    private function generateDummyProofImage(
        string $relativePath,
        string $title,
        string $line1,
        string $line2,
        string $footer
    ): void {
        if (function_exists('imagecreatetruecolor')) {
            $width = 640;
            $height = 400;
            $image = imagecreatetruecolor($width, $height);

            $white = imagecolorallocate($image, 255, 255, 255);
            $navy = imagecolorallocate($image, 30, 58, 138);
            $lightBlue = imagecolorallocate($image, 239, 246, 255);
            $slate = imagecolorallocate($image, 51, 65, 85);
            $border = imagecolorallocate($image, 147, 197, 253);

            imagefilledrectangle($image, 0, 0, $width, $height, $white);
            imagefilledrectangle($image, 0, 0, $width, 72, $navy);
            imagefilledrectangle($image, 30, 100, $width - 30, 320, $lightBlue);
            imagerectangle($image, 30, 100, $width - 30, 320, $border);

            imagestring($image, 5, 36, 26, $title, $white);
            imagestring($image, 4, 52, 135, $line1, $navy);
            imagestring($image, 4, 52, 175, $line2, $slate);
            imagestring($image, 3, 52, 225, 'Dokumen bukti resmi lampiran SiPresensi UNPAM', $slate);
            imagestring($image, 3, 52, 265, 'Tanggal: ' . Carbon::now('Asia/Jakarta')->format('d-m-Y'), $slate);
            imagestring($image, 4, 36, 350, $footer, $navy);

            ob_start();
            imagepng($image);
            $binary = ob_get_clean();
            imagedestroy($image);

            Storage::disk('public')->put($relativePath, $binary);

            return;
        }

        // Fallback PNG 1x1 jika ekstensi GD tidak tersedia
        $fallbackPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );
        Storage::disk('public')->put($relativePath, $fallbackPng);
    }
}
