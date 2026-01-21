<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Заявка #{{ $ticket->id }} (Админ-панель)
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.tickets.edit', $ticket) }}" 
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Редактировать
                </a>
                <a href="{{ route('admin.tickets.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                    Назад к списку
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Заголовок и статусы -->
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $ticket->title }}</h3>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $ticket->status_color }}">
                                {{ $ticket->status_text }}
                            </span>
                            <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $ticket->priority_color }}">
                                Приоритет: {{ $ticket->priority_text }}
                            </span>
                        </div>
                    </div>

                    <!-- Информация о заявке -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Категория</h4>
                            <p class="text-base text-gray-900">{{ $ticket->category }}</p>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Автор</h4>
                            <p class="text-base text-gray-900">{{ $ticket->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $ticket->user->email }}</p>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Исполнитель</h4>
                            <p class="text-base text-gray-900">
                                @if($ticket->assignedUser)
                                    {{ $ticket->assignedUser->name }}
                                    <span class="text-sm text-gray-500">({{ $ticket->assignedUser->email }})</span>
                                @else
                                    <span class="text-red-600">Не назначен</span>
                                @endif
                            </p>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Срок выполнения</h4>
                            <p class="text-base text-gray-900">{{ $ticket->deadline->format('d.m.Y') }}</p>
                            @if($ticket->deadline->isPast() && $ticket->status !== 'completed')
                                <span class="text-sm text-red-600 font-medium">Просрочена!</span>
                            @endif
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Дата создания</h4>
                            <p class="text-base text-gray-900">{{ $ticket->created_at->format('d.m.Y H:i') }}</p>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Последнее обновление</h4>
                            <p class="text-base text-gray-900">{{ $ticket->updated_at->format('d.m.Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Описание -->
                    <div class="border-t pt-6">
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Описание проблемы</h4>
                        <div class="text-base text-gray-900 whitespace-pre-wrap bg-gray-50 p-4 rounded-lg">{{ $ticket->description }}</div>
                    </div>

                    <!-- Быстрые действия -->
                    <div class="border-t pt-6 mt-6">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">Быстрые действия</h4>
                        <div class="flex flex-wrap gap-2">
                            @if($ticket->status !== 'in_progress')
                                <form action="{{ route('admin.tickets.status', $ticket) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="in_progress">
                                    <button type="submit" class="inline-flex items-center px-3 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700">
                                        Взять в работу
                                    </button>
                                </form>
                            @endif

                            @if($ticket->status !== 'completed')
                                <form action="{{ route('admin.tickets.status', $ticket) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="inline-flex items-center px-3 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                        Завершить
                                    </button>
                                </form>
                            @endif

                            @if($ticket->status !== 'rejected')
                                <form action="{{ route('admin.tickets.status', $ticket) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700" onclick="return confirm('Вы уверены, что хотите отклонить эту заявку?')">
                                        Отклонить
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>