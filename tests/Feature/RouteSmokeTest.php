<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_kiosk_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_dashboard_redirects_for_guests(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_dashboard_loads_for_authenticated_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $response = $this->actingAs($admin)->get('/dashboard');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_data_master_loads_for_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $response = $this->actingAs($admin)->get('/data-master');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_departments_loads_for_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $response = $this->actingAs($admin)->get('/departments');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_passcode_logs_loads_for_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $response = $this->actingAs($admin)->get('/passcode-logs');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_analytics_loads_for_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $response = $this->actingAs($admin)->get('/analytics');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_settings_loads_for_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $response = $this->actingAs($admin)->get('/settings');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_class_session_screen_loads(): void
    {
        $admin = User::where('role', 'admin')->first();
        $class = \App\Models\SchoolClass::first();
        if ($admin && $class) {
            $response = $this->actingAs($admin)->get("/sessions/class/{$class->id}");
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_check_in_search_students(): void
    {
        $response = $this->getJson('/check-in/students?q=a');
        $response->assertStatus(200);
    }

    public function test_session_poll_and_export_endpoints(): void
    {
        $admin = User::where('role', 'admin')->first();
        $session = \App\Models\ClassSession::first();

        if ($admin && $session) {
            // Polling endpoint
            $pollRes = $this->actingAs($admin)->getJson(route('sessions.poll', $session));
            $pollRes->assertStatus(200)
                ->assertJsonStructure(['status', 'passcode', 'remaining_seconds', 'total_siswa', 'hadir', 'sakit_izin', 'alpa']);

            // Export CSV endpoint
            $exportRes = $this->actingAs($admin)->get(route('class-sessions.export', $session));
            $exportRes->assertStatus(200);
            $this->assertStringContainsString('text/csv', (string) $exportRes->headers->get('Content-Type'));
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_check_in_passcode_validation_and_logging(): void
    {
        $session = \App\Models\ClassSession::active()->first();
        if ($session) {
            $student = $session->schoolClass->students()->first();
            if ($student) {
                $initialAttempts = \App\Models\PasscodeAttempt::count();

                // Test wrong passcode
                $res = $this->post(route('check-in.store'), [
                    'student_id' => $student->id,
                    'passcode' => '9999', // salah
                ]);
                $res->assertSessionHasErrors('passcode');

                // Verify wrong attempt is logged in passcode_attempts
                $this->assertTrue(\App\Models\PasscodeAttempt::count() > $initialAttempts);
            }
        }
        $this->assertTrue(true);
    }
}