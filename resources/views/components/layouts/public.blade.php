<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sistem Pakar Pemilihan Framework Web' }} — FrameworkKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-full flex-col bg-slate-50 text-slate-900 antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-blue-700 focus:outline-2 focus:outline-blue-600">
        Lewati ke konten utama
    </a>

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                FrameworkKu
            </a>

            <nav aria-label="Navigasi utama">
                <ul class="flex flex-wrap items-center gap-1 sm:gap-2">
                    @foreach ([
                        ['route' => 'home', 'label' => 'Beranda'],
                        ['route' => 'recommendation', 'label' => 'Rekomendasi'],
                        ['route' => 'about', 'label' => 'Tentang'],
                    ] as $link)
                        <li>
                            <a
                                href="{{ route($link['route']) }}"
                                @if (request()->routeIs($link['route'])) aria-current="page" @endif
                                class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 {{ request()->routeIs($link['route']) ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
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

    @livewireScripts
</body>
</html>
