<x-layout title="{{ $student->name }}">
    <x-alert />

    @php
        $risk = $student->riskLevel();
        $riskClasses = match ($risk) {
            'High Risk' => 'border-rose-200 bg-rose-50 text-rose-800',
            'At Risk' => 'border-amber-200 bg-amber-50 text-amber-800',
            default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        };
    @endphp

    <section class="space-y-6">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div>
                <a href="{{ route('students.index') }}" class="text-sm font-semibold text-[#65152b] hover:text-[#7d1d38]">← All students</a>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $student->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $student->student_number }} · {{ $student->program }} · {{ $student->year_level }}</p>
                @if ($student->phone)
                    <p class="mt-1 text-sm text-slate-500">Mobile: {{ $student->phone }}</p>
                @endif
            </div>
            <div class="text-right">
                <span class="inline-flex w-fit rounded-full border px-4 py-2 text-sm font-bold {{ $riskClasses }}">{{ $risk }}</span>
                <p class="mt-2 text-xs font-semibold text-slate-500">Risk score: {{ number_format($riskAnalysis['score'], 1) }}%</p>
                <p class="mt-1 text-xs text-slate-500">SMS: {{ $student->risk_sms_status }}</p>
            </div>
        </div>

        @if ($risk !== 'On Track')
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="font-bold text-rose-900">AI academic warning</p>
                        <p class="mt-1 text-sm leading-6 text-rose-800">
                            {{ $risk === 'High Risk' ? 'Immediate academic intervention is recommended.' : 'Continue monitoring this student and provide support.' }}
                            {{ $riskAnalysis['reasons'] ? implode('; ', $riskAnalysis['reasons']) . '.' : '' }}
                        </p>
                        <p class="mt-2 text-xs font-semibold text-rose-700">Sample message: "SPUP academic warning: {{ $student->name }}, you are {{ $risk }}. Please contact your academic adviser."</p>
                    </div>
                    <form action="{{ route('students.warning.send', $student) }}" method="POST" class="shrink-0">
                        @csrf
                        <x-button variant="danger">Send SMS Warning</x-button>
                    </form>
                </div>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">General average</p>
                <p class="mt-3 text-3xl font-bold text-slate-950">{{ number_format($student->generalAverage(), 1) }}%</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Exam average</p>
                <p class="mt-3 text-3xl font-bold text-slate-950">{{ number_format($student->examAverage(), 1) }}%</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">Attendance</p>
                <p class="mt-3 text-3xl font-bold text-slate-950">{{ number_format($student->attendanceAverage(), 1) }}%</p>
            </article>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_0.72fr]">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-bold text-slate-950">Academic results</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Subject</th>
                                <th class="px-5 py-3">Term</th>
                                <th class="px-5 py-3">Exam</th>
                                <th class="px-5 py-3">Average</th>
                                <th class="px-5 py-3">Attendance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($student->academicRecords as $record)
                                <tr>
                                    <td class="px-5 py-4 font-semibold text-slate-900">{{ $record->subject }}</td>
                                    <td class="px-5 py-4 text-sm text-slate-600">{{ $record->term }}</td>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ number_format($record->exam_score, 1) }}%</td>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ number_format($record->general_average, 1) }}%</td>
                                    <td class="px-5 py-4 text-slate-700">{{ number_format($record->attendance, 1) }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">No academic records yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-bold text-slate-950">Add academic record</h2>
                <form action="{{ route('students.records.store', $student) }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <x-input-field label="Subject" name="subject" placeholder="Mathematics" />
                    <x-input-field label="Term" name="term" placeholder="Second Semester" />
                    <div class="grid grid-cols-2 gap-3">
                        <x-input-field label="Exam (%)" name="exam_score" type="number" min="0" max="100" step="0.01" />
                        <x-input-field label="Average (%)" name="general_average" type="number" min="0" max="100" step="0.01" />
                    </div>
                    <x-input-field label="Attendance (%)" name="attendance" type="number" min="0" max="100" step="0.01" />
                    <x-button class="w-full">Analyze &amp; Add Record</x-button>
                </form>
            </section>
        </div>
    </section>
</x-layout>
