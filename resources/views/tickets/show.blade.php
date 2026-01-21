<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Заявка #{{ $ticket->id }}
            </h2>
            <div class="flex space-x-2">
                @if($ticket->status === 'new' && $ticket->user_id === auth()->id())
                    <a href="{{ route('tickets.edit', $ticket) }}" 
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Редактировать
                    </a>
                @endif
                <a href="{{ route('tickets.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                    Назад к списку
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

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
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Исполнитель</h4>
                            <p class="text-base text-gray-900">
                                {{ $ticket->assignedUser ? $ticket->assignedUser->name : 'Не назначен' }}
                            </p>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Срок выполнения</h4>
                            <p class="text-base text-gray-900">{{ $ticket->deadline->format('d.m.Y') }}</p>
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

                    <!-- Действия -->
                    @if($ticket->status === 'new' && $ticket->user_id === auth()->id())
                        <div class="border-t pt-6 mt-6">
                            <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить эту заявку?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Удалить заявку
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>