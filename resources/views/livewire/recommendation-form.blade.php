<div>
    @if ($this->criteria->isEmpty() || $this->options->isEmpty())
        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Pertanyaan belum tersedia</h1>
        <p class="mt-4 max-w-prose leading-relaxed text-slate-600">
            Data kriteria atau pilihan jawaban belum diisi. Admin perlu melengkapinya lewat panel admin sebelum form ini bisa dipakai.
        </p>
    @elseif ($isSubmitted)
        <div wire:key="submitted">
            <h1 x-init="$el.focus()" tabindex="-1" class="text-3xl font-semibold tracking-tight outline-none sm:text-4xl">
                Jawaban Anda sudah lengkap
            </h1>
            <p class="mt-4 max-w-prose leading-relaxed text-slate-600">
                Perhitungan ranking framework belum tersedia di versi ini. Berikut jawaban yang akan dipakai untuk menghitungnya.
            </p>

            <dl class="mt-8 divide-y divide-slate-200 border-y border-slate-200">
                @foreach ($this->criteria as $criterion)
                    <div wire:key="answer-{{ $criterion->id }}" class="flex flex-wrap justify-between gap-x-6 gap-y-1 py-3">
                        <dt>{{ $criterion->name }}</dt>
                        <dd class="font-semibold">{{ $this->options->find($answers[$criterion->id] ?? null)?->label }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="mt-8 flex flex-wrap gap-3">
                <button
                    type="button"
                    wire:click="editAnswers"
                    class="inline-flex min-h-12 cursor-pointer items-center rounded-lg bg-blue-700 px-5 font-semibold text-white transition-colors hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                >
                    Ubah jawaban
                </button>
                <button
                    type="button"
                    wire:click="resetAnswers"
                    class="inline-flex min-h-12 cursor-pointer items-center rounded-lg px-5 font-semibold text-slate-700 transition-colors hover:bg-slate-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                >
                    Ulangi dari awal
                </button>
            </div>
        </div>
    @else
        <div
            wire:key="form"
            x-data="{
                get answeredCount() {
                    return Object.values($wire.answers).filter((answer) => answer !== null && answer !== '').length
                },
            }"
            x-on:answers-incomplete.window="$nextTick(() => document.querySelector(`#criterion-${$event.detail.criterionId} input`)?.focus())"
        >
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Apa yang penting untuk proyek Anda?</h1>
            <p class="mt-4 max-w-prose leading-relaxed text-slate-600">
                Jawab {{ $this->criteria->count() }} pertanyaan berikut sesuai kebutuhan proyek Anda. Semua pertanyaan perlu dijawab sebelum hasil ditampilkan.
            </p>

            <form wire:submit="submit" novalidate class="mt-8">
                <div class="divide-y divide-slate-200 rounded-t-2xl border border-slate-200 bg-white">
                    @foreach ($this->criteria as $criterion)
                        <fieldset
                            id="criterion-{{ $criterion->id }}"
                            wire:key="criterion-{{ $criterion->id }}"
                            @error("answers.{$criterion->id}") aria-describedby="criterion-{{ $criterion->id }}-error" @enderror
                            class="p-5 sm:p-6"
                        >
                            <legend class="sr-only">{{ $criterion->name }}: {{ $criterion->question }}</legend>

                            <div class="grid gap-4 lg:grid-cols-[2fr_3fr] lg:items-center lg:gap-8">
                                <div>
                                    <div aria-hidden="true">
                                        <p class="font-semibold">{{ $loop->iteration }}. {{ $criterion->name }}</p>
                                        <p class="mt-1 leading-relaxed text-slate-600">{{ $criterion->question }}</p>
                                    </div>
                                    @error("answers.{$criterion->id}")
                                        <p
                                            id="criterion-{{ $criterion->id }}-error"
                                            x-show="! $wire.answers[{{ $criterion->id }}]"
                                            class="mt-2 text-sm font-medium text-red-700"
                                        >
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-3 gap-2 sm:grid-cols-6">
                                    @foreach ($this->options as $option)
                                        <label
                                            wire:key="criterion-{{ $criterion->id }}-option-{{ $option->id }}"
                                            class="relative flex min-h-16 cursor-pointer flex-col justify-between gap-2 rounded-lg border border-slate-300 p-2 text-sm leading-tight transition-colors hover:border-blue-600 has-checked:border-blue-700 has-checked:bg-blue-700 has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-blue-600"
                                        >
                                            <input
                                                type="radio"
                                                name="criterion-{{ $criterion->id }}"
                                                value="{{ $option->id }}"
                                                wire:model="answers.{{ $criterion->id }}"
                                                class="peer absolute inset-0 scroll-my-40 cursor-pointer appearance-none rounded-lg outline-none"
                                            >
                                            <span>{{ $option->label }}</span>
                                            <span class="h-1 overflow-hidden rounded-full bg-slate-200 peer-checked:bg-blue-500" aria-hidden="true">
                                                <span class="block h-full bg-current opacity-70" style="width: {{ (float) $option->value * 100 }}%"></span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </fieldset>
                    @endforeach
                </div>

                <div class="sticky bottom-0 flex flex-wrap items-center justify-between gap-x-6 gap-y-3 rounded-b-2xl border border-t-0 border-slate-200 bg-white p-4 shadow-[0_-1px_0_var(--color-slate-200)] sm:px-6">
                    <div class="min-w-44 flex-1">
                        <p class="text-sm font-medium" aria-live="polite">
                            <span x-text="answeredCount">0</span> dari {{ $this->criteria->count() }} pertanyaan terjawab
                        </p>
                        <div class="mt-2 h-1.5 max-w-xs overflow-hidden rounded-full bg-slate-200" aria-hidden="true">
                            <div
                                class="h-full w-0 rounded-full bg-blue-700 transition-[width] motion-reduce:transition-none"
                                x-bind:style="{ width: `${answeredCount / {{ $this->criteria->count() }} * 100}%` }"
                            ></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            wire:click="resetAnswers"
                            x-bind:disabled="answeredCount === 0"
                            class="inline-flex min-h-12 cursor-pointer items-center rounded-lg px-4 font-semibold text-slate-700 transition-colors hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:text-slate-400 disabled:hover:bg-transparent"
                        >
                            Ulangi
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="submit"
                            class="inline-flex min-h-12 cursor-pointer items-center rounded-lg bg-blue-700 px-5 font-semibold text-white transition-colors hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:cursor-wait disabled:opacity-70"
                        >
                            Lihat hasil
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif
</div>
