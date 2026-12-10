@props(['title' => 'Academic Risk Monitor'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f172a">
    <title>{{ $title }} · Academic Risk Monitor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f7fb] text-slate-900 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('students.index') }}" class="flex items-center gap-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <span class="grid size-10 place-items-center rounded-xl bg-slate-950 text-xs font-bold tracking-wide text-white shadow-sm">ARM</span>
                <span>
                    <span class="block text-sm font-bold tracking-tight text-slate-950">Academic Risk Monitor</span>
                    <span class="hidden text-xs text-slate-500 sm:block">Student success dashboard</span>
                </span>
            </a>

            <nav class="flex items-center gap-2" aria-label="Primary navigation">
                <a href="{{ route('students.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">Students</a>
                <a href="{{ route('students.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">Add student</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
        {{ $slot }}
    </main>
</body>
</html>
