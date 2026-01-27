<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_their_tickets(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/tickets');

        $response->assertStatus(200);
        $response->assertSee($ticket->title);
    }

    public function test_user_can_create_ticket(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->post('/tickets', [
            'title' => 'Тестовая заявка',
            'category' => 'Техническая поддержка',
            'priority' => 'high',
            'description' => 'Описание проблемы',
            'deadline' => now()->addDays(7)->format('Y-m-d'),
        ]);

        $response->assertRedirect('/tickets');
        $this->assertDatabaseHas('tickets', [
            'title' => 'Тестовая заявка',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_view_other_users_tickets(): void
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create(['user_id' => $user2->id]);

        $response = $this->actingAs($user1)->get("/tickets/{$ticket->id}");

        $response->assertStatus(403);
    }

    public function test_user_can_only_edit_new_tickets(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $newTicket = Ticket::factory()->create(['user_id' => $user->id, 'status' => 'new']);
        $processingTicket = Ticket::factory()->create(['user_id' => $user->id, 'status' => 'in_progress']);

        $response1 = $this->actingAs($user)->get("/tickets/{$newTicket->id}/edit");
        $response1->assertStatus(200);

        $response2 = $this->actingAs($user)->get("/tickets/{$processingTicket->id}/edit");
        $response2->assertStatus(403);
    }

    public function test_admin_can_view_all_tickets(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($admin)->get('/admin/tickets');

        $response->assertStatus(200);
        $response->assertSee($ticket->title);
    }

    public function test_admin_can_change_ticket_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $ticket = Ticket::factory()->create(['status' => 'new']);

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

    public function test_guest_cannot_access_tickets(): void
    {
        $response = $this->get('/tickets');
        $response->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get('/admin/tickets');

        $response->assertStatus(403);
    }

    public function test_user_can_delete_their_new_ticket(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create(['user_id' => $user->id, 'status' => 'new']);

        $response = $this->actingAs($user)->delete("/tickets/{$ticket->id}");

        $response->assertRedirect('/tickets');
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_user_cannot_delete_processed_ticket(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $ticket = Ticket::factory()->create(['user_id' => $user->id, 'status' => 'in_progress']);

        $response = $this->actingAs($user)->delete("/tickets/{$ticket->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id]);
    }

    public function test_ticket_requires_valid_data(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->post('/tickets', [
            'title' => '',
            'category' => '',
            'priority' => 'invalid',
            'description' => '',
        ]);

        $response->assertSessionHasErrors(['title', 'category', 'priority', 'description', 'deadline']);
    }
}