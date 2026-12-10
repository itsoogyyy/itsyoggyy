<x-layout title="Add Student">
    <section class="mx-auto max-w-5xl">
        <div class="mb-7">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Student registration</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Add Student Record</h1>
            <p class="mt-2 text-sm text-slate-600">Enter the student's profile and initial academic results.</p>
        </div>

        <form action="{{ route('students.store') }}" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            @csrf

            <div class="grid gap-5 lg:grid-cols-2">
                <section class="rounded-xl border border-slate-200 p-5">
                    <h2 class="font-bold text-slate-950">Student information</h2>
                    <div class="mt-4 grid gap-4">
                        <x-input-field label="Student number" name="student_number" placeholder="2026-001" />
                        <x-input-field label="Full name" name="name" placeholder="Juan Dela Cruz" />
                        <x-input-field label="Email" name="email" type="email" placeholder="student@example.com" />
                        <x-input-field label="Mobile number" name="phone" type="tel" placeholder="+639171234567" />
                        <x-input-field label="Program" name="program" placeholder="BS Computer Science" />
                        <x-input-field label="Year level" name="year_level" placeholder="1st Year" />
                    </div>
                </section>

                <section class="rounded-xl border border-slate-200 p-5">
                    <h2 class="font-bold text-slate-950">Initial academic record</h2>
                    <div class="mt-4 grid gap-4">
                        <x-input-field label="Subject" name="subject" placeholder="General Subjects" />
                        <x-input-field label="Term" name="term" placeholder="First Semester" />
                        <x-input-field label="Exam score (%)" name="exam_score" type="number" min="0" max="100" step="0.01" />
                        <x-input-field label="General average (%)" name="general_average" type="number" min="0" max="100" step="0.01" />
                        <x-input-field label="Attendance (%)" name="attendance" type="number" min="0" max="100" step="0.01" />
                    </div>
                </section>
            </div>

            <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
                <x-button variant="secondary" href="{{ route('students.index') }}">Cancel</x-button>
                <x-button>Save Student</x-button>
            </div>
        </form>
    </section>
</x-layout>
