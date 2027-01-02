<div class="flex flex-col gap-16 sm:gap-20">
    <section class="grid gap-6 rounded-2xl bg-blue-800 p-5 text-white sm:p-7 lg:grid-cols-[3fr_2fr] lg:items-end lg:gap-12">
        <div>
            <div class="flex items-center gap-4">
                <img
                    src="{{ asset('images/logo-mark.webp') }}"
                    alt="Logo FrameworkKu"
                    width="192"
                    height="192"
                    class="size-14 shrink-0 rounded-xl bg-white p-1 sm:size-16"
                >
                <h1 class="text-xl font-semibold leading-tight tracking-tight text-balance sm:text-2xl lg:text-3xl">
                    Sistem Pakar Pemilihan Framework Web
                </h1>
            </div>
            <p class="mt-4 max-w-prose text-sm leading-relaxed text-blue-100">
                Beri tahu kami apa yang penting untuk proyek Anda. Sistem membandingkan jawaban Anda dengan
                penilaian pakar menggunakan metode Certainty Factor, lalu mengurutkan framework dari yang paling cocok.
            </p>
            <a
                href="{{ route('recommendation') }}"
                class="mt-5 inline-flex min-h-11 items-center rounded-lg bg-white px-4 text-sm font-semibold text-blue-800 transition-colors hover:bg-blue-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
            >
                Mulai isi pertanyaan
            </a>
        </div>

        @if ($options->isNotEmpty())
            <figure>
                <ol class="grid auto-cols-fr grid-flow-col gap-1.5 sm:gap-2">
                    @foreach ($options as $option)
                        <li wire:key="option-{{ $option->id }}" class="flex flex-col">
                            <div class="flex h-16 items-end sm:h-24" aria-hidden="true">
                                <div
                                    class="scale-bar min-h-1 w-full rounded-t bg-blue-300"
                                    style="height: {{ (float) $option->value * 100 }}%"
                                ></div>
                            </div>
                            <span class="border-t border-blue-400 pt-1.5 text-xs leading-snug text-blue-50">{{ $option->label }}</span>
                        </li>
                    @endforeach
                </ol>
                <figcaption class="mt-2 text-xs text-blue-100">
                    Skala jawaban yang Anda pakai untuk menilai setiap kriteria.
                </figcaption>
            </figure>
        @endif
    </section>

    <section aria-labelledby="frameworks-heading">
        <h2 id="frameworks-heading" class="text-2xl font-semibold tracking-tight">Framework yang dibandingkan</h2>

        <ul class="mt-6 divide-y divide-slate-200 border-y border-slate-200">
            @forelse ($frameworks as $framework)
                <li wire:key="framework-{{ $framework->id }}" class="grid gap-x-8 gap-y-4 py-5 sm:grid-cols-[17rem_1fr]">
                    <div class="flex items-center gap-5 self-start">
                        <div class="size-14 shrink-0">
                            @isset($logos[$framework->name])
                                <img
                                    src="{{ asset('images/frameworks/'.$logos[$framework->name]) }}"
                                    alt=""
                                    width="56"
                                    height="56"
                                    class="size-full object-contain"
                                >
                            @endisset
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold">{{ $framework->name }}</h3>
                            <p class="text-sm text-slate-600">{{ $framework->language }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="max-w-prose leading-relaxed text-slate-700">{{ $framework->description }}</p>

                        @if ($ratings[$framework->id]['strengths']->isNotEmpty() || isset($users[$framework->name]))
                            <details class="group mt-1">
                                <summary class="inline-flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-md font-semibold text-blue-700 hover:text-blue-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 [&::-webkit-details-marker]:hidden">
                                    <span class="group-open:hidden">Lihat detail</span>
                                    <span class="hidden group-open:inline">Tutup detail</span>
                                    <span class="sr-only">{{ $framework->name }}</span>
                                    <svg class="size-4 transition-transform group-open:rotate-180 motion-reduce:transition-none" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m3 6 5 5 5-5" />
                                    </svg>
                                </summary>

                                <div class="flex flex-col gap-8 pt-3 pb-2">
                                    @if ($ratings[$framework->id]['strengths']->isNotEmpty())
                                        <div>
                                            <div class="grid gap-x-10 gap-y-6 lg:grid-cols-2">
                                                @foreach ([
                                                    ['title' => 'Kelebihan', 'values' => $ratings[$framework->id]['strengths'], 'bar' => 'bg-blue-700'],
                                                    ['title' => 'Kekurangan', 'values' => $ratings[$framework->id]['weaknesses'], 'bar' => 'bg-amber-500'],
                                                ] as $group)
                                                    @continue($group['values']->isEmpty())
                                                    <div>
                                                        <h4 class="font-semibold">{{ $group['title'] }}</h4>
                                                        <ul class="mt-3 flex flex-col gap-3">
                                                            @foreach ($group['values'] as $value)
                                                                <li>
                                                                    <div class="flex justify-between gap-4 text-slate-700">
                                                                        <span>{{ $value->criterion->name }}</span>
                                                                        <span class="font-medium tabular-nums">{{ number_format((float) $value->cf_pakar, 2, ',', '.') }}</span>
                                                                    </div>
                                                                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-200" aria-hidden="true">
                                                                        <div class="h-full rounded-full {{ $group['bar'] }}" style="width: {{ (float) $value->cf_pakar * 100 }}%"></div>
                                                                    </div>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <p class="mt-4 max-w-prose text-sm leading-relaxed text-slate-600">
                                                Diambil dari nilai pakar tertinggi dan terendah {{ $framework->name }} pada skala 0–1. Semakin tinggi semakin baik, jadi biaya maintenance bernilai tinggi berarti biayanya lebih ringan.
                                            </p>
                                        </div>
                                    @endif

                                    @isset($users[$framework->name])
                                        <div>
                                            <h4 class="font-semibold">Contoh pengguna</h4>
                                            <ul class="mt-3 flex flex-col gap-3">
                                                @foreach ($users[$framework->name] as $user)
                                                    <li class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1">
                                                        <span class="text-slate-700"><span class="font-medium text-slate-900">{{ $user['name'] }}</span>: {{ $user['usage'] }}</span>
                                                        <a
                                                            href="{{ $user['source'] }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="py-1 text-sm text-blue-700 underline underline-offset-2 hover:text-blue-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                                                        >Lihat sumber<span class="sr-only"> {{ $user['name'] }} (tab baru)</span></a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endisset
                                </div>
                            </details>
                        @endif
                    </div>
                </li>
            @empty
                <li class="py-5 text-slate-600">Data framework belum diisi. Tambahkan lewat panel admin.</li>
            @endforelse
        </ul>
    </section>

    <section aria-labelledby="criteria-heading">
        <h2 id="criteria-heading" class="text-2xl font-semibold tracking-tight">Kriteria penilaian</h2>
        <p class="mt-2 max-w-prose leading-relaxed text-slate-600">
            Anda menentukan seberapa penting setiap kriteria ini. Semakin penting, semakin besar pengaruhnya pada hasil.
        </p>

        @if ($criteria->isNotEmpty())
            <dl class="mt-8 grid gap-x-12 gap-y-8 sm:grid-cols-2">
                @foreach ($criteria as $criterion)
                    <div wire:key="criterion-{{ $criterion->id }}">
                        <dt class="font-semibold">{{ $criterion->name }}</dt>
                        <dd class="mt-1 leading-relaxed text-slate-600">{{ $explanations[$criterion->code] ?? $criterion->question }}</dd>
                    </div>
                @endforeach
            </dl>
        @else
            <p class="mt-6 text-slate-600">Data kriteria belum diisi. Tambahkan lewat panel admin.</p>
        @endif
    </section>
</div>
