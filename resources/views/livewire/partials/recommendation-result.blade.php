@php
    $ranking = $this->filteredRanking;
    $winner = $ranking->first();
    $runnerUp = $ranking->get(1);
    $decimals = $this->percentageDecimals;
    $formatPercentage = fn (float $percentage): string => number_format($percentage, $decimals, ',', '.');
@endphp

<h1 x-init="$el.focus()" tabindex="-1" class="text-3xl font-semibold tracking-tight text-balance outline-none sm:text-4xl">
    @if ($this->hasNoPreference)
        Belum ada framework yang lebih unggul
    @else
        {{ $winner['framework']->name }} paling cocok untuk proyek Anda
    @endif
</h1>

@if ($this->hasNoPreference)
    <p class="mt-4 max-w-prose leading-relaxed text-slate-600">
        Semua kriteria Anda jawab tidak penting, jadi setiap framework mendapat nilai 0%. Ubah minimal satu jawaban untuk melihat rekomendasi.
    </p>
@else
    <fieldset class="mt-6">
        <legend class="font-semibold">Bahasa pemrograman yang Anda kuasai</legend>
        <p class="mt-1 text-sm text-slate-600">Pilih satu atau lebih untuk mempersempit hasil. Kosongkan untuk melihat semua.</p>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($this->availableLanguages as $language)
                <label
                    wire:key="language-{{ $language }}"
                    class="relative inline-flex min-h-11 cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-medium transition-colors hover:border-blue-600 has-checked:border-blue-700 has-checked:bg-blue-700 has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-blue-600"
                >
                    <input type="checkbox" value="{{ $language }}" wire:model.live="languages" class="absolute inset-0 cursor-pointer appearance-none rounded-lg outline-none">
                    {{ $language }}
                </label>
            @endforeach
        </div>
        <p role="status" class="mt-3 text-sm text-slate-600">
            Menampilkan {{ $ranking->count() }} dari {{ $this->ranking->count() }} framework.
            @if ($this->ranking->first()['framework']->isNot($winner['framework']))
                Tanpa pilihan bahasa, peringkat pertama adalah {{ $this->ranking->first()['framework']->name }}.
            @endif
        </p>
    </fieldset>

    <section aria-label="Rekomendasi utama" class="mt-6 rounded-2xl bg-blue-800 p-5 text-white sm:p-7">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-4">
            <div class="size-16 shrink-0 rounded-xl bg-white p-2">
                <x-framework-logo :name="$winner['framework']->name" class="size-full" />
            </div>
            <div class="mr-auto">
                <h2 class="text-2xl font-semibold">{{ $winner['framework']->name }}</h2>
                <p class="text-blue-100">{{ $winner['framework']->language }}</p>
            </div>
            <p>
                <span class="block text-3xl font-semibold sm:text-4xl">{{ $formatPercentage($winner['percentage']) }}%</span>
                <span class="text-sm text-blue-100">tingkat keyakinan</span>
            </p>
        </div>

        <p class="mt-5 max-w-prose leading-relaxed text-blue-50">{{ $winner['framework']->description }}</p>

        <h3 class="mt-6 font-semibold">Mengapa {{ $winner['framework']->name }}?</h3>
        <ul class="mt-2 divide-y divide-blue-600">
            @foreach ($this->reasonsFor($winner['framework']) as $reason)
                <li class="flex flex-wrap justify-between gap-x-6 gap-y-1 py-3">
                    <span><span class="font-medium">{{ $reason['criterion'] }}</span>, Anda jawab {{ str($reason['answer'])->lower() }}</span>
                    <span class="text-blue-100">
                        Nilai pakar {{ number_format($reason['expertValue'], 2, ',', '.') }}@if ($reason['isHighest']), tertinggi dari semua framework @endif
                    </span>
                </li>
            @endforeach
        </ul>
    </section>

    @if ($runnerUp && $winner['percentage'] - $runnerUp['percentage'] < 1)
        <p class="mt-4 rounded-lg bg-amber-100 p-4 leading-relaxed text-amber-950">
            <span class="font-semibold">Selisihnya tipis.</span>
            {{ $runnerUp['framework']->name }} hanya terpaut {{ $formatPercentage($winner['percentage'] - $runnerUp['percentage']) }} poin persen, jadi layak ikut dipertimbangkan.
        </p>
    @endif

    <section aria-labelledby="ranking-heading" class="mt-12">
        <h2 id="ranking-heading" class="text-2xl font-semibold tracking-tight">Peringkat framework</h2>
        <ol class="mt-4 divide-y divide-slate-200 border-y border-slate-200">
            @foreach ($ranking as $result)
                <li wire:key="result-{{ $result['framework']->id }}" class="flex items-center gap-4 py-4">
                    <span class="w-5 shrink-0 text-lg font-semibold">{{ $loop->iteration }}</span>
                    <div class="size-10 shrink-0">
                        <x-framework-logo :name="$result['framework']->name" class="size-full" />
                    </div>
                    <div class="mr-auto">
                        <h3 class="font-semibold">{{ $result['framework']->name }}</h3>
                        <p class="text-sm text-slate-600">{{ $result['framework']->language }}</p>
                    </div>
                    <span class="font-semibold sm:text-lg">{{ $formatPercentage($result['percentage']) }}%</span>
                </li>
            @endforeach
        </ol>
    </section>
@endif

<section aria-labelledby="answers-heading" class="mt-12">
    <h2 id="answers-heading" class="mb-4 text-2xl font-semibold tracking-tight">Jawaban Anda</h2>
    @include('livewire.partials.answer-summary')
</section>
