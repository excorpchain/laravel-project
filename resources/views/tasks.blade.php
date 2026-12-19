<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — задачи развёртывания</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 font-sans">
    <main class="max-w-3xl mx-auto py-10 px-6">
        <h1 class="text-3xl font-bold text-red-600">Laravel на виртуальном VPS — версия 2</h1>
        <p class="mt-1 inline-block rounded bg-amber-100 px-2 py-1 text-sm text-amber-800">Обновлено через Git: commit → push → git pull на сервере</p>
        <p class="mt-2 text-slate-600">Учебный проект: список задач хранится в MySQL и выводится через Eloquent.</p>

        <section class="mt-6 grid grid-cols-3 gap-3 text-sm">
            <div class="rounded-lg bg-white p-3 shadow"><div class="text-slate-500">Драйвер БД</div><div class="font-semibold">{{ $dbDriver }}</div></div>
            <div class="rounded-lg bg-white p-3 shadow"><div class="text-slate-500">База данных</div><div class="font-semibold">{{ $dbName }}</div></div>
            <div class="rounded-lg bg-white p-3 shadow"><div class="text-slate-500">Версия сервера БД</div><div class="font-semibold">{{ $dbVersion }}</div></div>
        </section>

        @if (session('status'))
            <div class="mt-4 rounded bg-green-100 px-4 py-2 text-green-800">{{ session('status') }}</div>
        @endif

        <section class="mt-6 rounded-lg bg-white p-5 shadow">
            <h2 class="text-xl font-semibold">Задачи ({{ $tasks->where('is_done', true)->count() }} из {{ $tasks->count() }} выполнено)</h2>
            <ul class="mt-3 divide-y divide-slate-200">
                @foreach ($tasks as $task)
                    <li class="flex items-center justify-between py-2">
                        <span class="{{ $task->is_done ? 'line-through text-slate-400' : '' }}">{{ $task->id }}. {{ $task->title }}</span>
                        <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                            @csrf
                            @method('PATCH')
                            <button class="rounded px-3 py-1 text-sm {{ $task->is_done ? 'bg-slate-200' : 'bg-red-600 text-white' }}">{{ $task->is_done ? 'Вернуть' : 'Готово' }}</button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('tasks.store') }}" class="mt-4 flex gap-2">
                @csrf
                <input name="title" required maxlength="200" placeholder="Новая задача" class="flex-1 rounded border border-slate-300 px-3 py-2">
                <button class="rounded bg-slate-800 px-4 py-2 text-white">Добавить</button>
            </form>
            @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </section>

        <footer class="mt-6 text-sm text-slate-500">Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }} · сервер {{ gethostname() }}</footer>
    </main>
</body>
</html>
