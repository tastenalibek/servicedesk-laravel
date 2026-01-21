<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактирование заявки #{{ $ticket->id }} (Админ)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <!-- Статус (только для админа) -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Статус заявки *</label>
                            <select name="status" 
                                    id="status" 
                                    required
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('status') border-red-500 @enderror">
                                <option value="new" {{ old('status', $ticket->status) == 'new' ? 'selected' : '' }}>Новая</option>
                                <option value="in_progress" {{ old('status', $ticket->status) == 'in_progress' ? 'selected' : '' }}>В обработке</option>
                                <option value="completed" {{ old('status', $ticket->status) == 'completed' ? 'selected' : '' }}>Выполнена</option>
                                <option value="rejected" {{ old('status', $ticket->status) == 'rejected' ? 'selected' : '' }}>Отклонена</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Назначить исполнителя -->
                        <div>
                            <label for="assigned_to" class="block text-sm font-medium text-gray-700">Назначить исполнителя</label>
                            <select name="assigned_to" 
                                    id="assigned_to"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Не назначен</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to', $ticket->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <hr class="my-6">

                        <!-- Название заявки -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">Название заявки *</label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title', $ticket->title) }}"
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-500 @enderror">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Категория -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700">Категория *</label>
                            <select name="category" 
                                    id="category" 
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('category') border-red-500 @enderror">
                                <option value="">Выберите категорию</option>
                                <option value="Техническая поддержка" {{ old('category', $ticket->category) == 'Техническая поддержка' ? 'selected' : '' }}>Техническая поддержка</option>
                                <option value="Доступ к системе" {{ old('category', $ticket->category) == 'Доступ к системе' ? 'selected' : '' }}>Доступ к системе</option>
                                <option value="Оборудование" {{ old('category', $ticket->category) == 'Оборудование' ? 'selected' : '' }}>Оборудование</option>
                                <option value="Программное обеспечение" {{ old('category', $ticket->category) == 'Программное обеспечение' ? 'selected' : '' }}>Программное обеспечение</option>
                                <option value="Сеть" {{ old('category', $ticket->category) == 'Сеть' ? 'selected' : '' }}>Сеть</option>
                                <option value="Другое" {{ old('category', $ticket->category) == 'Другое' ? 'selected' : '' }}>Другое</option>
                            </select>
                            @error('category')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Приоритет -->
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700">Приоритет *</label>
                            <select name="priority" 
                                    id="priority" 
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('priority') border-red-500 @enderror">
                                <option value="low" {{ old('priority', $ticket->priority) == 'low' ? 'selected' : '' }}>Низкий</option>
                                <option value="medium" {{ old('priority', $ticket->priority) == 'medium' ? 'selected' : '' }}>Средний</option>
                                <option value="high" {{ old('priority', $ticket->priority) == 'high' ? 'selected' : '' }}>Высокий</option>
                            </select>
                            @error('priority')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Описание -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Описание проблемы *</label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="5" 
                                      required
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $ticket->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Срок выполнения -->
                        <div>
                            <label for="deadline" class="block text-sm font-medium text-gray-700">Срок выполнения *</label>
                            <input type="date" 
                                   name="deadline" 
                                   id="deadline" 
                                   value="{{ old('deadline', $ticket->deadline->format('Y-m-d')) }}"
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('deadline') border-red-500 @enderror">
                            @error('deadline')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Информация об авторе -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">Информация</h3>
                            <p class="text-sm text-gray-600">Автор: {{ $ticket->user->name }} ({{ $ticket->user->email }})</p>
                            <p class="text-sm text-gray-600">Создано: {{ $ticket->created_at->format('d.m.Y H:i') }}</p>
                            <p class="text-sm text-gray-600">Обновлено: {{ $ticket->updated_at->format('d.m.Y H:i') }}</p>
                        </div>

                        <!-- Кнопки -->
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('admin.tickets.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Отмена
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Сохранить изменения
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>