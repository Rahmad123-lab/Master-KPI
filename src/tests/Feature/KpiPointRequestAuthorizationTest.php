<?php

namespace Tests\Feature;

use App\Models\KpiPointEvidence;
use Illuminate\Support\Facades\Storage;
use App\Models\KpiPeriod;
use App\Models\KpiPointRequest;
use App\Models\KpiPointRule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Tests\TestCase;

class KpiPointRequestAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $dede;
    private User $fajar;
    private User $deputy;
    private User $edo;
    private User $willi;
    private User $employee;
    private KpiPeriod $period;
    private KpiPointRule $rule;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->dede = $this->createSectionHead(
            'Dede Irawan',
            '28B09151169'
        );

        $this->fajar = $this->createSectionHead(
            'Fajar Gumilang',
            '28B09140474'
        );

        $this->deputy = User::factory()->create([
            'name' => 'Ellyas Muda Christian Siahaan',
            'nik' => '28B09140472',
            'role' => 'employee',
            'position' => 'Deputy Department Head',
            'department' => 'Kendali & Pengukuran',
            'division' => 'Power Station',
            'employment_status' => 'active',
            'is_kpi_assessor' => true,
        ]);

        $this->edo = $this->createEmployee(
            'Edo Saputra',
            '28B11240269',
            $this->fajar
        );

        $this->willi = $this->createEmployee(
            'Willi Brodus Andre',
            '28B01250001',
            $this->fajar
        );

        $this->employee = $this->createEmployee(
            'Test Employee',
            '28B99990001',
            $this->dede
        );

        $this->period = KpiPeriod::create([
            'period_name' => 'November 2026',
            'month' => 11,
            'year' => 2026,
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'status' => 'open',
        ]);

        $this->rule = KpiPointRule::create([
            'rule_code' => 'TEST-POINT',
            'rule_name' => 'Test Penambahan Poin',
            'description' => 'Aturan untuk pengujian',
            'point_guideline' => 'Panduan pengujian',
            'suggested_points' => 5,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    private function createSectionHead(
        string $name,
        string $nik
    ): User {
        return User::factory()->create([
            'name' => $name,
            'nik' => $nik,
            'role' => 'employee',
            'position' => 'Section Head',
            'department' => 'Kendali & Pengukuran',
            'division' => 'Power Station',
            'employment_status' => 'active',
            'is_kpi_assessor' => true,
        ]);
    }

    private function createEmployee(
        string $name,
        string $nik,
        User $supervisor
    ): User {
        return User::factory()->create([
            'name' => $name,
            'nik' => $nik,
            'role' => 'employee',
            'position' => 'Instrument Technician',
            'department' => 'Kendali & Pengukuran',
            'division' => 'Power Station',
            'employment_status' => 'active',
            'is_kpi_assessor' => false,
            'kpi_supervisor_id' => $supervisor->id,
        ]);
    }

    private function createRequest(
        User $employee,
        User $submitter,
        string $status = 'submitted'
    ): KpiPointRequest {
        return KpiPointRequest::create([
            'request_number' => 'PPK-TEST-' . Str::upper(Str::random(10)),
            'kpi_period_id' => $this->period->id,
            'kpi_point_rule_id' => $this->rule->id,
            'employee_id' => $employee->id,
            'submitted_by' => $submitter->id,
            'event_date' => '2026-11-20',
            'title' => 'Pengujian pengajuan poin KPI',
            'description' => 'Data pengajuan untuk pengujian otomatis.',
            'proposed_points' => 5,
            'status' => $status,
            'submitted_at' => $status === 'submitted' ? now() : null,
        ]);
    }

    private function requestPayload(User $employee): array
    {
        return [
            'employee_id' => $employee->id,
            'kpi_period_id' => $this->period->id,
            'kpi_point_rule_id' => $this->rule->id,
            'event_date' => '2026-11-20',
            'title' => 'Pengujian pengajuan poin KPI',
            'description' => 'Pengajuan poin untuk pengujian sistem.',
            'proposed_points' => 5,
        ];
    }
        private function createEvidence(
    KpiPointRequest $request,
    User $uploader
): KpiPointEvidence {
    $path = 'kpi-point-evidences/'
        . $request->id
        . '/test-proof.txt';

    Storage::disk('local')->put(
        $path,
        'Isi file bukti untuk pengujian.'
    );

    return KpiPointEvidence::create([
        'kpi_point_request_id' => $request->id,
        'file_name' => 'test-proof.txt',
        'file_path' => $path,
        'file_type' => 'text/plain',
        'file_size' => 35,
        'uploaded_by' => $uploader->id,
    ]);
}

    public function test_dede_can_access_create_form(): void
    {
        $this->actingAs($this->dede)
            ->get('/kpi-point-requests/create')
            ->assertOk();
    }

    public function test_fajar_can_access_create_form(): void
    {
        $this->actingAs($this->fajar)
            ->get('/kpi-point-requests/create')
            ->assertOk();
    }

    public function test_fajar_can_create_requests_for_edo_and_willi(): void
    {
        $this->actingAs($this->fajar);

        foreach ([$this->edo, $this->willi] as $employee) {
            $this->post(
                '/kpi-point-requests',
                $this->requestPayload($employee)
            );

            $this->assertDatabaseHas('kpi_point_requests', [
                'employee_id' => $employee->id,
                'submitted_by' => $this->fajar->id,
                'kpi_period_id' => $this->period->id,
                'status' => 'draft',
            ]);
        }
    }

    public function test_dede_cannot_create_request_for_fajar_employee(): void
    {
        $this->actingAs($this->dede)
            ->post(
                '/kpi-point-requests',
                $this->requestPayload($this->edo)
            );

        $this->assertDatabaseMissing('kpi_point_requests', [
            'employee_id' => $this->edo->id,
            'submitted_by' => $this->dede->id,
        ]);
    }

    public function test_section_head_cannot_view_another_section_head_request(): void
    {
        $request = $this->createRequest(
            $this->edo,
            $this->fajar
        );

        $this->actingAs($this->dede)
            ->get("/kpi-point-requests/{$request->id}")
            ->assertForbidden();
    }

    public function test_employee_can_only_view_own_approved_request(): void
    {
        $ownRequest = $this->createRequest(
            $this->employee,
            $this->dede,
            'approved'
        );

        $otherRequest = $this->createRequest(
            $this->edo,
            $this->fajar,
            'approved'
        );

        $this->actingAs($this->employee)
            ->get("/kpi-point-requests/{$ownRequest->id}")
            ->assertOk();

        $this->actingAs($this->employee)
            ->get("/kpi-point-requests/{$otherRequest->id}")
            ->assertForbidden();
    }

    public function test_regular_employee_cannot_approve_request(): void
    {
        $request = $this->createRequest(
            $this->employee,
            $this->dede
        );

        $this->actingAs($this->employee)
            ->post("/kpi-point-requests/{$request->id}/approve", [
                'approved_points' => 5,
                'review_notes' => 'Pengujian persetujuan.',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('kpi_point_requests', [
            'id' => $request->id,
            'status' => 'submitted',
            'approved_points' => null,
        ]);
    }

    public function test_deputy_can_approve_submitted_request_and_create_log(): void
    {
        $request = $this->createRequest(
            $this->employee,
            $this->dede
        );

        $this->actingAs($this->deputy)
            ->post("/kpi-point-requests/{$request->id}/approve", [
                'approved_points' => 4,
                'review_notes' => 'Disetujui untuk pengujian.',
            ]);

        $this->assertDatabaseHas('kpi_point_requests', [
            'id' => $request->id,
            'status' => 'approved',
            'approved_points' => 4,
            'reviewed_by' => $this->deputy->id,
        ]);

        $this->assertDatabaseHas('kpi_point_request_logs', [
            'kpi_point_request_id' => $request->id,
            'old_status' => 'submitted',
            'new_status' => 'approved',
            'action_by' => $this->deputy->id,
        ]);
    }

    public function test_deputy_cannot_approve_own_request(): void
{
    $request = $this->createRequest(
        $this->employee,
        $this->deputy
    );

    $this->actingAs($this->deputy)
        ->post("/kpi-point-requests/{$request->id}/approve", [
            'approved_points' => 5,
            'review_notes' => 'Pengujian persetujuan sendiri.',
        ])
        ->assertRedirect()
        ->assertSessionHas(
            'error',
            'Anda tidak dapat menyetujui pengajuan sendiri.'
        );

    // Status pengajuan tidak boleh berubah.
    $this->assertDatabaseHas('kpi_point_requests', [
        'id' => $request->id,
        'status' => 'submitted',
        'approved_points' => null,
        'reviewed_by' => null,
    ]);

    // Tidak boleh ada log persetujuan.
    $this->assertDatabaseMissing('kpi_point_request_logs', [
        'kpi_point_request_id' => $request->id,
        'new_status' => 'approved',
    ]);
}

    public function test_deputy_can_reject_request_and_create_log(): void
    {
        $request = $this->createRequest(
            $this->employee,
            $this->dede
        );

        $this->actingAs($this->deputy)
            ->post("/kpi-point-requests/{$request->id}/reject", [
                'review_notes' => 'Bukti pendukung belum mencukupi.',
            ]);

        $this->assertDatabaseHas('kpi_point_requests', [
            'id' => $request->id,
            'status' => 'rejected',
            'reviewed_by' => $this->deputy->id,
        ]);

        $this->assertDatabaseHas('kpi_point_request_logs', [
            'kpi_point_request_id' => $request->id,
            'old_status' => 'submitted',
            'new_status' => 'rejected',
            'action_by' => $this->deputy->id,
            'notes' => 'Bukti pendukung belum mencukupi.',
        ]);
    }
    public function test_section_head_can_download_own_evidence(): void
{
    $request = $this->createRequest(
        $this->employee,
        $this->dede
    );

    $evidence = $this->createEvidence(
        $request,
        $this->dede
    );

    $this->actingAs($this->dede)
        ->get(
            "/kpi-point-requests/{$request->id}/evidences/{$evidence->id}"
        )
        ->assertOk();
}

public function test_section_head_cannot_download_another_section_head_evidence(): void
{
    $request = $this->createRequest(
        $this->edo,
        $this->fajar
    );

    $evidence = $this->createEvidence(
        $request,
        $this->fajar
    );

    $this->actingAs($this->dede)
        ->get(
            "/kpi-point-requests/{$request->id}/evidences/{$evidence->id}"
        )
        ->assertForbidden();
}

public function test_deputy_can_download_evidence(): void
{
    $request = $this->createRequest(
        $this->employee,
        $this->dede
    );

    $evidence = $this->createEvidence(
        $request,
        $this->dede
    );

    $this->actingAs($this->deputy)
        ->get(
            "/kpi-point-requests/{$request->id}/evidences/{$evidence->id}"
        )
        ->assertOk();
}

public function test_admin_can_download_evidence(): void
{
    $admin = User::factory()->create([
        'name' => 'Test Admin',
        'role' => 'admin',
    ]);

    $request = $this->createRequest(
        $this->employee,
        $this->dede
    );

    $evidence = $this->createEvidence(
        $request,
        $this->dede
    );

    $this->actingAs($admin)
        ->get(
            "/kpi-point-requests/{$request->id}/evidences/{$evidence->id}"
        )
        ->assertOk();
}

public function test_employee_can_download_own_approved_evidence(): void
{
    $request = $this->createRequest(
        $this->employee,
        $this->dede,
        'approved'
    );

    $evidence = $this->createEvidence(
        $request,
        $this->dede
    );

    $this->actingAs($this->employee)
        ->get(
            "/kpi-point-requests/{$request->id}/evidences/{$evidence->id}"
        )
        ->assertOk();
}

public function test_employee_cannot_download_own_unapproved_evidence(): void
{
    $request = $this->createRequest(
        $this->employee,
        $this->dede,
        'submitted'
    );

    $evidence = $this->createEvidence(
        $request,
        $this->dede
    );

    $this->actingAs($this->employee)
        ->get(
            "/kpi-point-requests/{$request->id}/evidences/{$evidence->id}"
        )
        ->assertForbidden();
}

public function test_employee_cannot_download_another_employee_evidence(): void
{
    $request = $this->createRequest(
        $this->edo,
        $this->fajar,
        'approved'
    );

    $evidence = $this->createEvidence(
        $request,
        $this->fajar
    );

    $this->actingAs($this->employee)
        ->get(
            "/kpi-point-requests/{$request->id}/evidences/{$evidence->id}"
        )
        ->assertForbidden();
}

public function test_download_returns_404_when_evidence_file_is_missing(): void
{
    $request = $this->createRequest(
        $this->employee,
        $this->dede
    );

    $evidence = KpiPointEvidence::create([
        'kpi_point_request_id' => $request->id,
        'file_name' => 'missing-proof.pdf',
        'file_path' => 'kpi-point-evidences/missing-proof.pdf',
        'file_type' => 'application/pdf',
        'file_size' => 100,
        'uploaded_by' => $this->dede->id,
    ]);

    $this->actingAs($this->dede)
        ->get(
            "/kpi-point-requests/{$request->id}/evidences/{$evidence->id}"
        )
        ->assertNotFound();
}

public function test_section_head_can_upload_multiple_valid_evidence_files(): void
{
    $payload = $this->requestPayload($this->employee);

    $payload['evidences'] = [
        UploadedFile::fake()->image('evidence-1.jpg'),
        UploadedFile::fake()->image('evidence-2.png'),
        UploadedFile::fake()->create('evidence-3.pdf', 100, 'application/pdf'),
    ];

    $this->actingAs($this->dede)
        ->post('/kpi-point-requests', $payload)
        ->assertSessionHasNoErrors();

    $request = KpiPointRequest::where(
        'submitted_by',
        $this->dede->id
    )->latest('id')->firstOrFail();

    $evidences = KpiPointEvidence::where(
        'kpi_point_request_id',
        $request->id
    )->get();

    $this->assertCount(3, $evidences);

    foreach ($evidences as $evidence) {
        Storage::disk('local')->assertExists($evidence->file_path);

        $this->assertEquals(
            $this->dede->id,
            $evidence->uploaded_by
        );
    }
}

public function test_upload_rejects_disallowed_file_format(): void
{
    $payload = $this->requestPayload($this->employee);

    $payload['evidences'] = [
        UploadedFile::fake()->create('malware.txt', 100, 'text/plain'),
    ];

    $this->actingAs($this->dede)
        ->post('/kpi-point-requests', $payload)
        ->assertSessionHasErrors('evidences.0');

    $this->assertDatabaseCount('kpi_point_requests', 0);
}

public function test_upload_rejects_more_than_ten_files(): void
{
    $payload = $this->requestPayload($this->employee);

    $files = [];

    for ($i = 1; $i <= 11; $i++) {
        $files[] = UploadedFile::fake()->image("evidence-{$i}.jpg");
    }

    $payload['evidences'] = $files;

    $this->actingAs($this->dede)
        ->post('/kpi-point-requests', $payload)
        ->assertSessionHasErrors('evidences');

    $this->assertDatabaseCount('kpi_point_requests', 0);
}

public function test_upload_rejects_file_larger_than_five_mb(): void
{
    $payload = $this->requestPayload($this->employee);

    $payload['evidences'] = [
        UploadedFile::fake()->create('large-proof.pdf', 5121, 'application/pdf'),
    ];

    $this->actingAs($this->dede)
        ->post('/kpi-point-requests', $payload)
        ->assertSessionHasErrors('evidences.0');

    $this->assertDatabaseCount('kpi_point_requests', 0);
}

}