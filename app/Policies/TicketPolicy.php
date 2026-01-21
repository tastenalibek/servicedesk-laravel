<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    /**
     * Может ли пользователь просматривать заявку
     */
    public function view(User $user, Ticket $ticket): bool
    {
        // Админ может видеть все заявки
        // Пользователь может видеть только свои заявки
        return $user->isAdmin() || $user->id === $ticket->user_id;
    }

    /**
     * Может ли пользователь создавать заявки
     */
    public function create(User $user): bool
    {
        // Все авторизованные пользователи могут создавать заявки
        return true;
    }

    /**
     * Может ли пользователь обновлять заявку
     */
    public function update(User $user, Ticket $ticket): bool
    {
        // Админ может редактировать любые заявки
        if ($user->isAdmin()) {
            return true;
        }

        // Пользователь может редактировать только свои заявки
        // и только если они в статусе "new"
        return $user->id === $ticket->user_id && $ticket->status === 'new';
    }

    /**
     * Может ли пользователь удалять заявку
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        // Админ может удалять любые заявки
        if ($user->isAdmin()) {
            return true;
        }

        // Пользователь может удалять только свои заявки в статусе "new"
        return $user->id === $ticket->user_id && $ticket->status === 'new';
    }

    /**
     * Может ли пользователь изменять статус заявки
     */
    public function changeStatus(User $user, Ticket $ticket): bool
    {
        // Только админ может изменять статус
        return $user->isAdmin();
    }
}