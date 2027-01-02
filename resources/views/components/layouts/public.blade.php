<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sistem Pakar Pemilihan Framework Web' }} — FrameworkKu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-full flex-col bg-slate-50 text-slate-900 antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-blue-700 focus:outline-2 focus:outline-blue-600">
        Lewati ke konten utama
    </a>

    <header
        x-data="{ isMenuOpen: false }"
        x-on:keydown.escape="if (isMenuOpen) { isMenuOpen = false; $refs.menuButton.focus() }"
        x-on:click.outside="isMenuOpen = false"
        x-on:pageshow.window="isMenuOpen = false"
        class="border-b border-slate-200 bg-white"
    >
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-x-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="max-w-[calc(100%-3.75rem)] rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                <img src="{{ asset('images/logo-horizontal.webp') }}" alt="FrameworkKu, sistem pakar rekomendasi framework" width="1078" height="192" class="h-auto w-[270px] max-w-full">
            </a>

            <button
                type="button"
                x-ref="menuButton"
                x-on:click="isMenuOpen = ! isMenuOpen"
                x-bind:aria-expanded="isMenuOpen"
                x-bind:aria-label="isMenuOpen ? 'Tutup menu' : 'Buka menu'"
                aria-expanded="false"
                aria-controls="main-menu"
                aria-label="Buka menu"
                class="group inline-flex size-11 cursor-pointer items-center justify-center rounded-md text-slate-900 transition-colors hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:hidden"
            >
                <span class="relative block h-4 w-6" aria-hidden="true">
                    <span class="absolute inset-x-0 top-0 h-0.5 rounded-full bg-current transition-transform duration-200 group-aria-expanded:translate-y-[7px] group-aria-expanded:rotate-45 motion-reduce:transition-none"></span>
                    <span class="absolute inset-x-0 top-[7px] h-0.5 rounded-full bg-current transition-opacity duration-200 group-aria-expanded:opacity-0 motion-reduce:transition-none"></span>
                    <span class="absolute inset-x-0 top-[14px] h-0.5 rounded-full bg-current transition-transform duration-200 group-aria-expanded:-translate-y-[7px] group-aria-expanded:-rotate-45 motion-reduce:transition-none"></span>
                </span>
            </button>

            <nav
                id="main-menu"
                aria-label="Navigasi utama"
                x-bind:data-open="isMenuOpen"
                class="invisible grid w-full grid-rows-[0fr] transition-[grid-template-rows,visibility] duration-200 data-open:visible data-open:grid-rows-[1fr] motion-reduce:transition-none sm:visible sm:w-auto sm:grid-rows-[1fr]"
            >
                <ul class="flex min-h-0 flex-col overflow-hidden sm:flex-row sm:items-center sm:gap-2 sm:overflow-visible">
                    @foreach ([
                        ['route' => 'home', 'label' => 'Beranda'],
                        ['route' => 'recommendation', 'label' => 'Rekomendasi'],
                        ['route' => 'about', 'label' => 'Tentang'],
                    ] as $link)
                        <li class="first:pt-4 sm:first:pt-0">
                            <a
                                href="{{ route($link['route']) }}"
                                @if (request()->routeIs($link['route'])) aria-current="page" @endif
                                class="flex min-h-12 items-center rounded-md px-3 font-medium transition-colors focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-600 sm:min-h-11 sm:text-sm sm:focus-visible:outline-offset-2 {{ request()->routeIs($link['route']) ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                            >
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>

    <main id="main-content" class="mx-auto w-full max-w-5xl flex-1 px-4 py-8 sm:px-6 sm:py-12">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-5xl px-4 py-6 text-sm text-slate-600 sm:px-6">
            <p>&copy; {{ date('Y') }} Kelompok WEB3-05 — Sistem Pakar Pemilihan Framework Web.</p>
        </div>
    </footer>

    {{-- Tampil hanya jika halaman berikutnya belum terbuka setelah 200 ms. --}}
    <x-branded-loader
        message="Memuat halaman"
        x-data="{
            isVisible: false,
            timers: [],
            show() {
                this.hide()
                this.timers = [
                    setTimeout(() => this.isVisible = true, 200),
                    setTimeout(() => this.hide(), 15000),
                ]
            },
            hide() {
                this.timers.forEach(clearTimeout)
                this.isVisible = false
            },
        }"
        x-bind:data-visible="isVisible"
        x-on:beforeunload.window="show()"
        x-on:pageshow.window="hide()"
        x-on:keydown.escape.window="hide()"
    />

    @livewireScripts
</body>
</html>
