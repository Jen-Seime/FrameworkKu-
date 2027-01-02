<div class="flex flex-col gap-14 sm:gap-16">
    <header class="flex flex-col gap-8 sm:flex-row-reverse sm:items-center sm:justify-between">
        <img
            src="{{ asset('images/logo-full.webp') }}"
            alt="Logo FrameworkKu, sistem pakar rekomendasi framework"
            width="640"
            height="482"
            class="h-auto w-56 shrink-0 mix-blend-multiply sm:w-64"
        >
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Tentang aplikasi ini</h1>
            <p class="mt-4 max-w-prose leading-relaxed text-slate-600">
                Aplikasi ini membantu Anda memilih framework web dengan metode Certainty Factor, yaitu cara menghitung
                seberapa yakin sebuah kesimpulan berdasarkan penilaian pakar dan jawaban pengguna.
            </p>
        </div>
    </header>

    <section aria-labelledby="method-heading">
        <h2 id="method-heading" class="text-2xl font-semibold tracking-tight">Cara perhitungannya</h2>
        <p class="mt-2 max-w-prose leading-relaxed text-slate-600">
            Contoh di bawah memakai Spring Boot dengan dua kriteria. Pada aplikasi, langkah yang sama dilakukan untuk semua kriteria dan semua framework.
        </p>

        <ol class="mt-6 divide-y divide-slate-200 border-y border-slate-200">
            @foreach ([
                [
                    'title' => 'Tentukan keyakinan pakar',
                    'body' => 'MB adalah tingkat kepercayaan dan MD adalah tingkat ketidakpercayaan pakar terhadap framework pada satu kriteria. Selisihnya menjadi CF pakar.',
                    'formula' => 'CF pakar = MB − MD',
                    'examples' => ['Kualitas kode: 0,92 − 0,08 = 0,84', 'Stabilitas: 0,95 − 0,05 = 0,90'],
                ],
                [
                    'title' => 'Kalikan dengan jawaban Anda',
                    'body' => 'Jawaban Anda bernilai 0 (tidak penting) sampai 1 (sangat penting). Di contoh ini, kualitas kode dijawab penting (0,8) dan stabilitas dijawab sangat penting (1).',
                    'formula' => 'CF kriteria = CF user × CF pakar',
                    'examples' => ['Kualitas kode: 0,8 × 0,84 = 0,672', 'Stabilitas: 1 × 0,90 = 0,90'],
                ],
                [
                    'title' => 'Gabungkan nilai semua kriteria',
                    'body' => 'Nilai setiap kriteria digabungkan satu per satu secara berurutan. Hasilnya tidak pernah lebih dari 1.',
                    'formula' => 'CF gabungan = CF1 + CF2 × (1 − CF1)',
                    'examples' => ['0,672 + 0,90 × (1 − 0,672) = 0,9672'],
                ],
                [
                    'title' => 'Urutkan framework',
                    'body' => 'Nilai akhir diubah menjadi persen, lalu framework diurutkan dari yang tertinggi.',
                    'formula' => 'Persentase = CF gabungan × 100%',
                    'examples' => ['0,9672 × 100% = 96,72%'],
                ],
            ] as $step)
                <li class="grid gap-x-10 gap-y-4 py-6 lg:grid-cols-2">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $loop->iteration }}. {{ $step['title'] }}</h3>
                        <p class="mt-1 max-w-prose leading-relaxed text-slate-600">{{ $step['body'] }}</p>
                    </div>
                    <div class="rounded-lg bg-blue-50 p-4 tabular-nums">
                        <p class="font-semibold text-blue-900">{{ $step['formula'] }}</p>
                        @foreach ($step['examples'] as $example)
                            <p class="mt-1 text-slate-700">{{ $example }}</p>
                        @endforeach
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <section aria-labelledby="sources-heading">
        <h2 id="sources-heading" class="text-2xl font-semibold tracking-tight">Sumber data</h2>

        <dl class="mt-6 grid gap-x-12 gap-y-6 sm:grid-cols-2">
            <div>
                <dt class="font-semibold">Skor framework</dt>
                <dd class="mt-1 leading-relaxed text-slate-600">Arnomo dkk. (2026), Tabel 2, halaman A.136.</dd>
            </div>
            <div>
                <dt class="font-semibold">Rumus Certainty Factor</dt>
                <dd class="mt-1 leading-relaxed text-slate-600">Rohman dan Sulianta (2023), halaman 792.</dd>
            </div>
        </dl>

        <div class="mt-8 max-w-prose rounded-lg bg-amber-100 p-5 leading-relaxed text-amber-950">
            <h3 class="font-semibold">Konversi skor adalah usulan kelompok</h3>
            <p class="mt-1">
                Jurnal hanya memuat skor framework, bukan nilai MB dan MD. Kelompok WEB3-05 mengusulkan konversi
                <span class="whitespace-nowrap">MB = skor ÷ 10</span> dan <span class="whitespace-nowrap">MD = (10 − skor) ÷ 10</span>. Contohnya, skor 9,2 menjadi MB 0,92 dan MD 0,08.
            </p>
        </div>
    </section>

    <a
        href="{{ route('recommendation') }}"
        class="inline-flex min-h-12 items-center self-start rounded-lg bg-blue-700 px-5 font-semibold text-white transition-colors hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
    >
        Mulai isi pertanyaan
    </a>
</div>
