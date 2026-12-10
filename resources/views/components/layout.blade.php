@props(['title' => 'Student Academic Risk System'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#65152b">
    <title>{{ $title }} · St. Paul University Philippines</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f4ef] text-slate-900 antialiased">
    <header class="spup-header sticky top-0 z-40 border-b border-[#d7ad62]/40 bg-white/95 backdrop-blur">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('students.index') }}" class="flex items-center gap-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#65152b] focus:ring-offset-2">
                <span class="spup-crest grid size-12 place-items-center rounded-full text-[10px] font-black leading-tight tracking-wide text-[#65152b] shadow-sm">SPUP</span>
                <span>
                    <span class="block text-sm font-bold tracking-tight text-[#65152b]">St. Paul University Philippines</span>
                    <span class="block text-xs font-medium text-slate-500">Student Academic Risk System</span>
                </span>
            </a>

            <nav class="flex items-center gap-2" aria-label="Primary navigation">
                <a href="{{ route('students.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-[#65152b]/8 hover:text-[#65152b]">Students</a>
                <a href="{{ route('students.create') }}" class="inline-flex items-center rounded-lg bg-[#65152b] px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#7d1d38]">Add student</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
        {{ $slot }}
    </main>
</body>
</html>
