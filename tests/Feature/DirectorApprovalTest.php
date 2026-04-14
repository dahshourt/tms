<?php

namespace Tests\Feature;

use App\Models\Change_request;
use App\Models\DirectorApprovalCr;
use App\Models\DirectorApprovalCrUser;
use App\Models\NewWorkFlow;
use App\Models\User;
use App\Services\ChangeRequest\ChangeRequestUpdateService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DirectorApprovalTest extends TestCase
{
    use DatabaseTransactions;

    protected $service;
    protected $crDirectorsApprovalsStatus;
    protected $productionDeploymentStatus;
    protected $stage;
    protected $approveWorkflow;
    protected $rejectWorkflow;
    protected $cr;
    protected $director1;
    protected $director2;
    protected $director3;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        $this->stage = DB::table('stages')->insertGetId([
            'name' => 'Test Stage',
            'active' => '1',
        ]);

        $this->crDirectorsApprovalsStatus = DB::table('statuses')->insertGetId([
            'status_name' => 'CR Directors Approvals',
            'stage_id' => $this->stage,
            'active' => '1',
        ]);

        $this->productionDeploymentStatus = DB::table('statuses')->insertGetId([
            'status_name' => 'Production Deployment In-Progress',
            'stage_id' => $this->stage,
            'active' => '1',
        ]);

        $this->approveWorkflow = NewWorkFlow::create([
            'from_status_id' => $this->crDirectorsApprovalsStatus,
            'workflow_type' => 0, // approve
            'active' => '1',
        ]);

        $this->rejectWorkflow = NewWorkFlow::create([
            'from_status_id' => $this->crDirectorsApprovalsStatus,
            'workflow_type' => 1, // reject
            'active' => '1',
        ]);

        $this->cr = Change_request::create([
            'cr_no' => 9999,
            'title' => 'Test CR for Director Approval',
            'description' => 'Test description',
            'active' => '1',
        ]);

        $this->director1 = User::factory()->create();
        $this->director2 = User::factory()->create();
        $this->director3 = User::factory()->create();

        $this->service = new ChangeRequestUpdateService();
    }

    /** @test */
    public function it_skips_validation_when_status_is_not_cr_directors_approvals()
    {
        $otherStatusId = DB::table('statuses')->insertGetId([
            'status_name' => 'Some Other Status',
            'stage_id' => $this->stage,
            'active' => '1',
        ]);

        $directorApprovalCr = DirectorApprovalCr::create([
            'cr_id' => $this->cr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director1->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        $request = new Request([
            'old_status_id' => $otherStatusId,
            'new_status_id' => $this->approveWorkflow->id,
            'user_id' => $this->director1->id,
        ]);

        $result = $this->invokeMethod($this->service, 'handleDirectorApprovalValidation', [$this->cr->id, $request]);

        $this->assertFalse($result);

        // Director user status should remain unchanged
        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director1->id,
            'status' => '0',
        ]);
    }

    /** @test */
    public function it_skips_validation_when_no_director_approval_cr_exists()
    {
        $request = new Request([
            'old_status_id' => $this->crDirectorsApprovalsStatus,
            'new_status_id' => $this->approveWorkflow->id,
            'user_id' => $this->director1->id,
        ]);

        $result = $this->invokeMethod($this->service, 'handleDirectorApprovalValidation', [$this->cr->id, $request]);

        $this->assertFalse($result);
    }

    /** @test */
    public function it_blocks_status_move_when_not_all_directors_approved()
    {
        $directorApprovalCr = DirectorApprovalCr::create([
            'cr_id' => $this->cr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director1->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director2->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director3->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        // Director 1 approves
        $request = new Request([
            'old_status_id' => $this->crDirectorsApprovalsStatus,
            'new_status_id' => $this->approveWorkflow->id,
            'user_id' => $this->director1->id,
        ]);

        $result = $this->invokeMethod($this->service, 'handleDirectorApprovalValidation', [$this->cr->id, $request]);

        // Should return true (block status move, not all approved yet)
        $this->assertTrue($result);

        // Director 1 marked as approved
        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director1->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '1',
        ]);

        // Directors 2 & 3 still inactive
        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director2->id,
            'status' => '0',
        ]);
        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director3->id,
            'status' => '0',
        ]);

        // Director approval CR still inactive
        $this->assertDatabaseHas('director_approval_crs', [
            'id' => $directorApprovalCr->id,
            'status' => '0',
        ]);
    }

    /** @test */
    public function it_allows_status_move_when_all_directors_approved()
    {
        $directorApprovalCr = DirectorApprovalCr::create([
            'cr_id' => $this->cr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director1->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '1', // already approved
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director2->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '1', // already approved
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director3->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0', // last director to approve
        ]);

        // Director 3 approves (last one)
        $request = new Request([
            'old_status_id' => $this->crDirectorsApprovalsStatus,
            'new_status_id' => $this->approveWorkflow->id,
            'user_id' => $this->director3->id,
        ]);

        $result = $this->invokeMethod($this->service, 'handleDirectorApprovalValidation', [$this->cr->id, $request]);

        // Should return false (allow status move to Production Deployment In-Progress)
        $this->assertFalse($result);

        // All directors approved
        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director3->id,
            'status' => '1',
        ]);

        // Director approval CR marked as approved
        $this->assertDatabaseHas('director_approval_crs', [
            'id' => $directorApprovalCr->id,
            'status' => '1',
        ]);
    }

    /** @test */
    public function it_rejects_director_approval_cr_when_any_director_rejects()
    {
        $directorApprovalCr = DirectorApprovalCr::create([
            'cr_id' => $this->cr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director1->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '1', // already approved
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director2->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director3->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        // Director 2 rejects
        $request = new Request([
            'old_status_id' => $this->crDirectorsApprovalsStatus,
            'new_status_id' => $this->rejectWorkflow->id,
            'user_id' => $this->director2->id,
        ]);

        $result = $this->invokeMethod($this->service, 'handleDirectorApprovalValidation', [$this->cr->id, $request]);

        // Should return false (allow the reject workflow to proceed)
        $this->assertFalse($result);

        // Director approval CR marked as rejected
        $this->assertDatabaseHas('director_approval_crs', [
            'id' => $directorApprovalCr->id,
            'status' => '2',
        ]);

        // Director 2 marked as rejected
        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director2->id,
            'status' => '2',
        ]);
    }

    /** @test */
    public function it_handles_sequential_approvals_from_three_directors()
    {
        $directorApprovalCr = DirectorApprovalCr::create([
            'cr_id' => $this->cr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director1->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director2->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        DirectorApprovalCrUser::create([
            'user_id' => $this->director3->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        // Director 1 approves
        $request1 = new Request([
            'old_status_id' => $this->crDirectorsApprovalsStatus,
            'new_status_id' => $this->approveWorkflow->id,
            'user_id' => $this->director1->id,
        ]);
        $result1 = $this->invokeMethod($this->service, 'handleDirectorApprovalValidation', [$this->cr->id, $request1]);
        $this->assertTrue($result1, 'Should block after 1st approval');

        // Director 2 approves
        $request2 = new Request([
            'old_status_id' => $this->crDirectorsApprovalsStatus,
            'new_status_id' => $this->approveWorkflow->id,
            'user_id' => $this->director2->id,
        ]);
        $result2 = $this->invokeMethod($this->service, 'handleDirectorApprovalValidation', [$this->cr->id, $request2]);
        $this->assertTrue($result2, 'Should block after 2nd approval');

        // Director 3 approves (last)
        $request3 = new Request([
            'old_status_id' => $this->crDirectorsApprovalsStatus,
            'new_status_id' => $this->approveWorkflow->id,
            'user_id' => $this->director3->id,
        ]);
        $result3 = $this->invokeMethod($this->service, 'handleDirectorApprovalValidation', [$this->cr->id, $request3]);
        $this->assertFalse($result3, 'Should allow status move after all 3 approved');

        // All users approved
        $this->assertEquals(3, DirectorApprovalCrUser::where('director_approval_cr_id', $directorApprovalCr->id)->where('status', '1')->count());

        // Director approval CR approved
        $directorApprovalCr->refresh();
        $this->assertEquals('1', $directorApprovalCr->status);
    }

    /** @test */
    public function it_creates_director_approval_users()
    {
        $request = new Request([
            'director_approval_users' => [
                $this->director1->id,
                $this->director2->id,
                $this->director3->id,
            ],
        ]);

        $this->invokeMethod($this->service, 'handleDirectorApprovalUsers', [$this->cr->id, $request]);

        $this->assertDatabaseHas('director_approval_crs', [
            'cr_id' => $this->cr->id,
            'status' => '0',
        ]);

        $directorApprovalCr = DirectorApprovalCr::where('cr_id', $this->cr->id)->first();

        $this->assertEquals(3, DirectorApprovalCrUser::where('director_approval_cr_id', $directorApprovalCr->id)->count());

        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director1->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director2->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);

        $this->assertDatabaseHas('director_approval_cr_users', [
            'user_id' => $this->director3->id,
            'director_approval_cr_id' => $directorApprovalCr->id,
            'status' => '0',
        ]);
    }

    /** @test */
    public function it_does_not_create_director_approval_users_when_empty()
    {
        $request = new Request([]);

        $this->invokeMethod($this->service, 'handleDirectorApprovalUsers', [$this->cr->id, $request]);

        $this->assertDatabaseMissing('director_approval_crs', [
            'cr_id' => $this->cr->id,
        ]);
    }

    /**
     * Helper to call protected/private methods for testing.
     */
    protected function invokeMethod($object, string $methodName, array $parameters = [])
    {
        $reflection = new \ReflectionClass(get_class($object));
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);

        return $method->invokeArgs($object, $parameters);
    }
}
