<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_admin_panel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/tickets');

        $response->assertStatus(200);
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get('/admin/tickets');

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_admin_panel(): void
    {
        $response = $this->get('/admin/tickets');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_all_tickets(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        
        $ticket1 = Ticket::factory()->create(['user_id' => $user1->id, 'title' => 'Заявка пользователя 1']);
        $ticket2 = Ticket::factory()->create(['user_id' => $user2->id, 'title' => 'Заявка пользователя 2']);

        $response = $this->actingAs($admin)->get('/admin/tickets');

        $response->assertStatus(200);
        $response->assertSee('Заявка пользователя 1');
        $response->assertSee('Заявка пользователя 2');
    }

    public function test_admin_can_change_ticket_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create([
            'user_id' => $user->id,
            'status' => 'new'
        ]);

        $response = $this->actingAs($admin)->patch("/admin/tickets/{$ticket->id}", [
            'status' => 'in_progress',
            'title' => $ticket->title,
            'category' => $ticket->category,
            'priority' => $ticket->priority,
            'description' => $ticket->description,
            'deadline' => $ticket->deadline->format('Y-m-d'),
        ]);

        $response->assertRedirect('/admin/tickets');
        
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_admin_can_assign_ticket_to_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $assignee = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create([
            'user_id' => $user->id,
            'assigned_to' => null
        ]);

        $response = $this->actingAs($admin)->patch("/admin/tickets/{$ticket->id}", [
            'status' => $ticket->status,
            'assigned_to' => $assignee->id,
            'title' => $ticket->title,
            'category' => $ticket->category,
            'priority' => $ticket->priority,
            'description' => $ticket->description,
            'deadline' => $ticket->deadline->format('Y-m-d'),
        ]);

        $response->assertRedirect('/admin/tickets');
        
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'assigned_to' => $assignee->id,
        ]);
    }

    public function test_admin_can_view_ticket_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create([
            'user_id' => $user->id,
            'title' => 'Админ может видеть эту заявку'
        ]);

        $response = $this->actingAs($admin)->get("/admin/tickets/{$ticket->id}");

        $response->assertStatus(200);
        $response->assertSee('Админ может видеть эту заявку');
    }

    public function test_admin_can_edit_any_ticket(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create([
            'user_id' => $user->id,
            'status' => 'completed'
        ]);

        $response = $this->actingAs($admin)->get("/admin/tickets/{$ticket->id}/edit");

        $response->assertStatus(200);
    }

    public function test_admin_can_update_ticket_priority(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create([
            'user_id' => $user->id,
            'priority' => 'low'
        ]);

        $response = $this->actingAs($admin)->patch("/admin/tickets/{$ticket->id}", [
            'status' => $ticket->status,
            'priority' => 'high',
            'title' => $ticket->title,
            'category' => $ticket->category,
            'description' => $ticket->description,
            'deadline' => $ticket->deadline->format('Y-m-d'),
        ]);

        $response->assertRedirect('/admin/tickets');
        
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'priority' => 'high',
        ]);
    }

    public function test_admin_can_quickly_change_status_via_ajax(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $ticket = Ticket::factory()->create(['status' => 'new']);

        $response = $this->actingAs($admin)->postJson("/admin/tickets/{$ticket->id}/status", [
            'status' => 'completed'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'status' => 'completed',
        ]);
        
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'completed',
        ]);
    }

    public function test_regular_user_cannot_change_status_via_ajax(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create([
            'user_id' => $user->id,
            'status' => 'new'
        ]);

        $response = $this->actingAs($user)->postJson("/admin/tickets/{$ticket->id}/status", [
            'status' => 'completed'
        ]);

        $response->assertStatus(403);
    }
}