<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Committee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardCommitteeSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_select_committee_and_it_persists_in_session()
    {
        $user = User::factory()->create();
        $committee = Committee::factory()->create(['type' => 'audit']);

        $this->actingAs($user);

        $response = $this->post(route('committee.select'), [
            'committee_id' => 'governance',
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true, 'committee' => 'governance']);

        $this->assertEquals('governance', session('selected_committee'));

        // Dashboard should render and include the selected committee value in script
        $dash = $this->get(route('dashboard'));
        $dash->assertStatus(200);
        $dash->assertSee("window.selectedCommittee = 'governance'", false);
    }
}
