<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Показать список заявок пользователя
     */
    public function index()
    {
        $tickets = Auth::user()->tickets()->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Показать форму создания новой заявки
     */
    public function create()
    {
        $users = User::where('role', 'admin')->get(); // Для выбора исполнителя
        return view('tickets.create', compact('users'));
    }

    /**
     * Сохранить новую заявку
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'description' => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'deadline' => 'required|date|after:today',
        ], [
            'title.required' => 'Укажите название заявки',
            'category.required' => 'Выберите категорию',
            'priority.required' => 'Выберите приоритет',
            'description.required' => 'Опишите проблему',
            'deadline.required' => 'Укажите срок выполнения',
            'deadline.after' => 'Срок выполнения должен быть в будущем',
        ]);

        Auth::user()->tickets()->create($validated);

        return redirect()->route('tickets.index')
            ->with('success', 'Заявка успешно создана!');
    }

    /**
     * Показать конкретную заявку
     */
    public function show(Ticket $ticket)
    {
        // Проверяем права доступа
        if (Auth::id() !== $ticket->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'У вас нет доступа к этой заявке');
        }
        
        return view('tickets.show', compact('ticket'));
    }

    /**
     * Показать форму редактирования (только для своих заявок и только если статус "new")
     */
    public function edit(Ticket $ticket)
    {
        if (Auth::id() !== $ticket->user_id || $ticket->status !== 'new') {
            abort(403, 'Вы не можете редактировать эту заявку');
        }
        
        $users = User::where('role', 'admin')->get();
        return view('tickets.edit', compact('ticket', 'users'));
    }

    /**
     * Обновить заявку
     */
    public function update(Request $request, Ticket $ticket)
    {
        if (Auth::id() !== $ticket->user_id || $ticket->status !== 'new') {
            abort(403, 'Вы не можете редактировать эту заявку');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'description' => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'deadline' => 'required|date|after:today',
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Заявка обновлена!');
    }

    /**
     * Удалить заявку (только свои и только со статусом "new")
     */
    public function destroy(Ticket $ticket)
    {
        if (Auth::id() !== $ticket->user_id || $ticket->status !== 'new') {
            abort(403, 'Вы не можете удалить эту заявку');
        }
        
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Заявка удалена!');
    }
}