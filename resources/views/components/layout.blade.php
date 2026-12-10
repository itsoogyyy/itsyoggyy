@props(['title' => 'Student Academic Risk System'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#166534">
    <title>{{ $title }} · St. Paul University Philippines</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f7f3] text-slate-900 antialiased">
    <header class="spup-header sticky top-0 z-40 border-b border-emerald-900/10 bg-white/95 backdrop-blur">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('students.index') }}" class="flex items-center gap-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">
                <img src="{{ asset('images/spup-logo.png') }}" alt="St. Paul University Philippines seal" class="size-14 rounded-full object-contain shadow-sm" width="56" height="56">
                <span>
                    <span class="block text-sm font-bold tracking-tight text-emerald-900">St. Paul University Philippines</span>
                    <span class="block text-xs font-medium text-slate-500">Student Academic Risk System</span>
                </span>
            </a>

            <nav class="flex items-center gap-2" aria-label="Primary navigation">
                <a href="{{ route('students.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-900">Students</a>
                <a href="{{ route('students.create') }}" class="inline-flex items-center rounded-lg bg-emerald-800 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900">Add student</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
        {{ $slot }}
    </main>
</body>
</html>
