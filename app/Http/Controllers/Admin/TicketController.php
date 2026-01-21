<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Показать все заявки (админ-панель)
     */
    public function index()
    {
        $tickets = Ticket::with(['user', 'assignedUser'])
            ->latest()
            ->get();
            
        return view('admin.tickets.index', compact('tickets'));
    }

    /**
     * Показать форму редактирования заявки
     */
    public function edit(Ticket $ticket)
    {
        $users = User::all();
        return view('admin.tickets.edit', compact('ticket', 'users'));
    }

    /**
     * Обновить статус и назначение заявки
     */
    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,completed,rejected',
            'assigned_to' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'description' => 'required|string',
            'deadline' => 'required|date',
        ]);

        $ticket->update($validated);

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Заявка обновлена!');
    }

    /**
     * Быстрое изменение статуса (через AJAX)
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,completed,rejected',
        ]);

        $ticket->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Статус обновлён',
            'status' => $ticket->status,
            'status_text' => $ticket->status_text,
        ]);
    }

    /**
     * Показать конкретную заявку
     */
    public function show(Ticket $ticket)
    {
        return view('admin.tickets.show', compact('ticket'));
    }
}