<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiPresensiTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_all_required_accounts_schedules_attendances_and_leave_requests(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $this->assertEquals(1, User::role('admin')->count());
        $this->assertEquals(2, User::role('dosen')->count());
        $this->assertEquals(5, User::role('mahasiswa')->where('kelas', '07TPLP023')->count());

        $this->assertDatabaseHas('users', [
            'name' => 'Leonardo Hardi Virgo',
            'nim_nidn' => '231011402704',
            'email' => 'leonardo@unpam.ac.id',
            'kelas' => '07TPLP023',
            'role' => 'mahasiswa',
        ]);

        $this->assertGreaterThanOrEqual(4, Schedule::where('kelas', '07TPLP023')->count());

        foreach (Attendance::STATUS_LIST as $status) {
            $this->assertDatabaseHas('attendances', ['status' => $status]);
        }

        $this->assertEquals(2, LeaveRequest::count());
    }

    public function test_role_middleware_enforces_strict_403_access_control(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@unpam.ac.id')->firstOrFail();
        $dosen = User::where('email', 'dosen1@unpam.ac.id')->firstOrFail();
        $mahasiswa = User::where('email', 'leonardo@unpam.ac.id')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('dosen.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('mahasiswa.dashboard'))->assertForbidden();

        $this->actingAs($dosen)->get(route('dosen.dashboard'))->assertOk();
        $this->actingAs($dosen)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($dosen)->get(route('mahasiswa.dashboard'))->assertForbidden();

        $this->actingAs($mahasiswa)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($mahasiswa)->get(route('dosen.dashboard'))->assertForbidden();
    }

    public function test_admin_can_crud_users_and_schedules_and_export_pdf(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@unpam.ac.id')->firstOrFail();
        $dosen = User::where('email', 'dosen1@unpam.ac.id')->firstOrFail();

        // Create User
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Budi Santoso',
                'email' => 'budi@unpam.ac.id',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'mahasiswa',
                'nim_nidn' => '231011409001',
                'kelas' => '07TPLP023',
            ])
            ->assertRedirect(route('admin.users.index'));

        $createdUser = User::where('email', 'budi@unpam.ac.id')->firstOrFail();

        // Update User
        $this->actingAs($admin)
            ->put(route('admin.users.update', $createdUser), [
                'name' => 'Budi Santoso Updated',
                'email' => 'budi@unpam.ac.id',
                'role' => 'mahasiswa',
                'nim_nidn' => '231011409001',
                'kelas' => '07TPLP024',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $createdUser->id,
            'name' => 'Budi Santoso Updated',
            'kelas' => '07TPLP024',
        ]);

        // Prevent deleting self
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Delete created user
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $createdUser))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);

        // Create & Update & Delete Schedule
        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), [
                'kode_mk' => '22TIF0999',
                'nama_mk' => 'Cloud Computing',
                'kelas' => '07TPLP023',
                'dosen_id' => $dosen->id,
                'hari' => 'Sabtu',
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'toleransi_menit' => 20,
            ])
            ->assertRedirect(route('admin.schedules.index'));

        $schedule = Schedule::where('kode_mk', '22TIF0999')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.schedules.update', $schedule), [
                'kode_mk' => '22TIF0999',
                'nama_mk' => 'Cloud Computing Lanjut',
                'kelas' => '07TPLP023',
                'dosen_id' => $dosen->id,
                'hari' => 'Sabtu',
                'jam_mulai' => '09:00',
                'jam_selesai' => '11:00',
                'toleransi_menit' => 15,
            ])
            ->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseHas('schedules', [
            'id' => $schedule->id,
            'nama_mk' => 'Cloud Computing Lanjut',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.schedules.destroy', $schedule))
            ->assertRedirect(route('admin.schedules.index'));

        // Reports & PDF export
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();

        $pdfResponse = $this->actingAs($admin)->get(route('admin.reports.pdf'));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    public function test_mahasiswa_check_in_automatically_assigns_hadir_or_terlambat_and_blocks_duplicates(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 1, 10, 10, 0, 'Asia/Jakarta')); // Selasa 10:10

        $dosen = User::factory()->create(['role' => 'dosen', 'kelas' => null, 'nim_nidn' => '0400001']);
        $mhs = User::factory()->create(['role' => 'mahasiswa', 'kelas' => '07TPLP023', 'nim_nidn' => '231011400001']);

        $onTimeSchedule = Schedule::create([
            'kode_mk' => 'MK01',
            'nama_mk' => 'Pemrograman Web 2',
            'kelas' => '07TPLP023',
            'dosen_id' => $dosen->id,
            'hari' => 'Selasa',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'toleransi_menit' => 15, // batas 10:15 -> 10:10 = Hadir
        ]);

        $lateSchedule = Schedule::create([
            'kode_mk' => 'MK02',
            'nama_mk' => 'Kecerdasan Buatan',
            'kelas' => '07TPLP023',
            'dosen_id' => $dosen->id,
            'hari' => 'Selasa',
            'jam_mulai' => '09:30:00',
            'jam_selesai' => '11:30:00',
            'toleransi_menit' => 15, // batas 09:45 -> 10:10 = Terlambat
        ]);

        // Check-in Hadir
        $this->actingAs($mhs)
            ->post(route('mahasiswa.attendance.check-in', $onTimeSchedule))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $mhs->id,
            'schedule_id' => $onTimeSchedule->id,
            'status' => 'Hadir',
        ]);

        // Duplicate Check-in ditolak
        $this->actingAs($mhs)
            ->post(route('mahasiswa.attendance.check-in', $onTimeSchedule))
            ->assertSessionHas('error');

        $this->assertEquals(1, Attendance::where('user_id', $mhs->id)->where('schedule_id', $onTimeSchedule->id)->count());

        // Check-in Terlambat
        $this->actingAs($mhs)
            ->post(route('mahasiswa.attendance.check-in', $lateSchedule))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $mhs->id,
            'schedule_id' => $lateSchedule->id,
            'status' => 'Terlambat',
        ]);

        Carbon::setTestNow();
    }

    public function test_mahasiswa_leave_request_and_dosen_approval_auto_creates_attendance_and_pdf(): void
    {
        Storage::fake('public');
        Carbon::setTestNow(Carbon::create(2026, 12, 1, 13, 0, 0, 'Asia/Jakarta')); // Selasa 13:00

        $dosen1 = User::factory()->create(['role' => 'dosen', 'kelas' => null, 'nim_nidn' => '0400010']);
        $dosen2 = User::factory()->create(['role' => 'dosen', 'kelas' => null, 'nim_nidn' => '0400020']);
        $mhs1 = User::factory()->create(['role' => 'mahasiswa', 'kelas' => '07TPLP023', 'nim_nidn' => '231011400010']);
        $mhs2 = User::factory()->create(['role' => 'mahasiswa', 'kelas' => '07TPLP023', 'nim_nidn' => '231011400020']);

        $endedSchedule = Schedule::create([
            'kode_mk' => 'MK10',
            'nama_mk' => 'RPL',
            'kelas' => '07TPLP023',
            'dosen_id' => $dosen1->id,
            'hari' => 'Selasa',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'toleransi_menit' => 15,
        ]);

        $ongoingSchedule = Schedule::create([
            'kode_mk' => 'MK11',
            'nama_mk' => 'Web 2',
            'kelas' => '07TPLP023',
            'dosen_id' => $dosen1->id,
            'hari' => 'Selasa',
            'jam_mulai' => '12:30:00',
            'jam_selesai' => '15:00:00',
            'toleransi_menit' => 15,
        ]);

        // Mahasiswa submit leave request with valid PDF
        $file = UploadedFile::fake()->create('surat-dokter.pdf', 500, 'application/pdf');
        $this->actingAs($mhs1)
            ->post(route('mahasiswa.leave-requests.store'), [
                'schedule_id' => $ongoingSchedule->id,
                'jenis_izin' => 'Sakit',
                'tanggal' => '2026-12-01',
                'alasan' => 'Sedang sakit demam dan istirahat di rumah sesuai saran dokter.',
                'bukti_file' => $file,
            ])
            ->assertRedirect(route('mahasiswa.leave-requests.index'));

        $leave = LeaveRequest::firstOrFail();
        Storage::disk('public')->assertExists($leave->bukti_file);

        // Dosen lain ditolak (403)
        $this->actingAs($dosen2)
            ->get(route('dosen.leave-requests.show', $leave))
            ->assertForbidden();

        // Dosen pengampu melihat detail & approve -> otomatis buat attendance status Sakit
        $this->actingAs($dosen1)
            ->get(route('dosen.leave-requests.show', $leave))
            ->assertOk();

        $this->actingAs($dosen1)
            ->patch(route('dosen.leave-requests.approve', $leave), [
                'catatan_dosen' => 'Semoga lekas sembuh.',
            ])
            ->assertRedirect(route('dosen.leave-requests.index'));

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leave->id,
            'status' => 'Disetujui',
            'approved_by' => $dosen1->id,
        ]);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $mhs1->id,
            'schedule_id' => $ongoingSchedule->id,
            'status' => 'Sakit',
        ]);

        // Dosen tidak bisa tandai Alpha sebelum jadwal berakhir
        $this->actingAs($dosen1)
            ->post(route('dosen.monitoring.mark-alpha'), [
                'schedule_id' => $ongoingSchedule->id,
                'user_id' => $mhs2->id,
                'tanggal' => '2026-12-01',
            ])
            ->assertSessionHas('error');

        // Dosen bisa tandai Alpha setelah jadwal berakhir
        $this->actingAs($dosen1)
            ->post(route('dosen.monitoring.mark-alpha'), [
                'schedule_id' => $endedSchedule->id,
                'user_id' => $mhs2->id,
                'tanggal' => '2026-12-01',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $mhs2->id,
            'schedule_id' => $endedSchedule->id,
            'status' => 'Alpha',
        ]);

        // Dosen PDF Export
        $pdfResponse = $this->actingAs($dosen1)->get(route('dosen.reports.pdf'));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        Carbon::setTestNow();
    }

    public function test_all_blade_views_and_404_page_render_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@unpam.ac.id')->firstOrFail();
        $dosen = User::where('email', 'dosen1@unpam.ac.id')->firstOrFail();
        $mahasiswa = User::where('email', 'leonardo@unpam.ac.id')->firstOrFail();
        $schedule = Schedule::firstOrFail();
        $leave = LeaveRequest::firstOrFail();

        // Admin views
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.edit', $mahasiswa))->assertOk();
        $this->actingAs($admin)->get(route('admin.schedules.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.schedules.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.schedules.edit', $schedule))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();

        // Dosen views
        $this->actingAs($dosen)->get(route('dosen.dashboard'))->assertOk();
        $this->actingAs($dosen)->get(route('dosen.monitoring.index'))->assertOk();
        $this->actingAs($dosen)->get(route('dosen.leave-requests.index'))->assertOk();
        $this->actingAs($dosen)->get(route('dosen.leave-requests.show', $leave))->assertOk();
        $this->actingAs($dosen)->get(route('dosen.reports.index'))->assertOk();

        // Mahasiswa views
        $this->actingAs($mahasiswa)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.attendance.index'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.attendance.history'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.leave-requests.index'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.leave-requests.create'))->assertOk();

        // Custom 404 & 403 error views
        $this->actingAs($mahasiswa)->get('/halaman-tidak-ada')->assertNotFound()->assertSee('Error 404');
        $this->actingAs($mahasiswa)->get(route('admin.dashboard'))->assertForbidden()->assertSee('Error 403');
    }
}
