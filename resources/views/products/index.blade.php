<x-layout title="Student Overview">
    <x-alert />

    <section class="space-y-7">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Academic overview</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Student Risk Dashboard</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Identify students who may need academic support based on general averages, exam results, and attendance.</p>
            </div>
            <x-button href="{{ route('students.create') }}">Add Student</x-button>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-rose-100 bg-rose-50 p-5">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-rose-700">High Risk</p>
                <div class="mt-3 flex items-end justify-between">
                    <p class="text-4xl font-bold text-rose-950">{{ $counts['high'] }}</p>
                    <span class="rounded-full bg-white/80 px-2.5 py-1 text-xs font-semibold text-rose-700">Immediate support</span>
                </div>
            </article>
            <article class="rounded-2xl border border-amber-100 bg-amber-50 p-5">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-amber-700">At Risk</p>
                <div class="mt-3 flex items-end justify-between">
                    <p class="text-4xl font-bold text-amber-950">{{ $counts['atRisk'] }}</p>
                    <span class="rounded-full bg-white/80 px-2.5 py-1 text-xs font-semibold text-amber-700">Monitor closely</span>
                </div>
            </article>
            <article class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">On Track</p>
                <div class="mt-3 flex items-end justify-between">
                    <p class="text-4xl font-bold text-emerald-950">{{ $counts['onTrack'] }}</p>
                    <span class="rounded-full bg-white/80 px-2.5 py-1 text-xs font-semibold text-emerald-700">Stable</span>
                </div>
            </article>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="font-bold text-slate-950">Student records</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $students->count() }} {{ Str::plural('student', $students->count()) }} found</p>
                </div>

                <form method="GET" action="{{ route('students.index') }}" class="flex gap-2">
                    <label class="sr-only" for="search">Search students</label>
                    <input id="search" name="search" value="{{ request('search') }}" placeholder="Search name or student no." class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 md:w-64">
                    <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Search</button>
                </form>
            </div>

            @if ($students->isEmpty())
                <div class="px-6 py-16 text-center">
                    <p class="font-semibold text-slate-900">No students found</p>
                    <p class="mt-1 text-sm text-slate-500">Try another search or add a student record.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50/80 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Student</th>
                                <th class="px-5 py-3.5">General average</th>
                                <th class="px-5 py-3.5">Exam average</th>
                                <th class="px-5 py-3.5">Attendance</th>
                                <th class="px-5 py-3.5">Risk level</th>
                                <th class="px-5 py-3.5"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($students as $student)
                                @php
                                    $risk = $student->riskLevel();
                                    $riskClasses = match ($risk) {
                                        'High Risk' => 'bg-rose-100 text-rose-800 border-rose-200',
                                        'At Risk' => 'bg-amber-100 text-amber-800 border-amber-200',
                                        default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4">
                                        <a href="{{ route('students.show', $student) }}" class="font-semibold text-slate-950 hover:text-blue-700">
                                            {{ $student->name }}
                                        </a>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $student->student_number }} · {{ $student->program }}</p>
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ number_format($student->generalAverage(), 1) }}%</td>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ number_format($student->examAverage(), 1) }}%</td>
                                    <td class="px-5 py-4 text-slate-700">{{ number_format($student->attendanceAverage(), 1) }}%</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-bold {{ $riskClasses }}">{{ $risk }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('students.show', $student) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</x-layout>
