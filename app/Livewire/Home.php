<?php

namespace App\Livewire;

use App\Models\CfUserOption;
use App\Models\Criterion;
use App\Models\ExpertValue;
use App\Models\Framework;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.public')]
#[Title('Beranda')]
class Home extends Component
{
    /**
     * Penjelasan singkat tiap kriteria, berdasarkan kode kriteria.
     *
     * @var array<string, string>
     */
    private const CRITERION_EXPLANATIONS = [
        'KK' => 'Seberapa rapi dan teratur kode yang dihasilkan, sehingga mudah dibaca dan dikembangkan bersama tim.',
        'SM' => 'Seberapa matang framework tersebut dan seberapa jarang pembaruannya merusak aplikasi yang sudah berjalan.',
        'ED' => 'Ketersediaan pustaka, dokumentasi, dan komunitas yang bisa membantu saat Anda menemui kendala.',
        'K' => 'Perlindungan bawaan terhadap serangan umum pada aplikasi web.',
        'S' => 'Kemampuan aplikasi tetap berjalan baik saat jumlah pengguna dan data bertambah.',
        'P' => 'Kecepatan aplikasi dalam memproses permintaan pengguna.',
        'BM' => 'Biaya dan tenaga untuk merawat aplikasi setelah dirilis.',
        'KI' => 'Kemudahan menghubungkan aplikasi dengan basis data, API, dan layanan lain.',
    ];

    /**
     * File logo di public/images/frameworks, berdasarkan nama framework.
     *
     * @var array<string, string>
     */
    private const FRAMEWORK_LOGOS = [
        'Spring Boot' => 'spring-boot.svg',
        'ASP.NET Core' => 'aspnet-core.svg',
        'Django' => 'django.svg',
        'Laravel' => 'laravel.svg',
        'NestJS' => 'nestjs.svg',
    ];

    /**
     * Contoh pengguna tiap framework beserta sumbernya, berdasarkan nama framework.
     *
     * @var array<string, list<array{name: string, usage: string, source: string}>>
     */
    private const FRAMEWORK_USERS = [
        'Spring Boot' => [
            ['name' => 'Netflix', 'usage' => 'Aplikasi Java di balik layanan streaming', 'source' => 'https://blogs.vmware.com/tanzu/how-netflix-increased-application-performance-with-spring-boot-3-and-java-17/'],
            ['name' => 'Rabobank', 'usage' => 'Layanan microservice perbankan', 'source' => 'https://blogs.vmware.com/tanzu/springone-platform-2018-day-4-recap/'],
        ],
        'ASP.NET Core' => [
            ['name' => 'Microsoft Teams', 'usage' => 'Layanan internal MiddleTier', 'source' => 'https://dotnet.microsoft.com/en-us/platform/customers/microsoft-teams-middletier'],
            ['name' => 'Stack Overflow', 'usage' => 'Situs tanya jawab pemrograman', 'source' => 'https://dotnet.microsoft.com/en-us/platform/customers/aspnet'],
        ],
        'Django' => [
            ['name' => 'Instagram', 'usage' => 'Media sosial berbagi foto dan video', 'source' => 'https://docs.djangoproject.com/en/stable/faq/general/'],
            ['name' => 'Pinterest', 'usage' => 'Situs berbagi ide dan gambar', 'source' => 'https://docs.djangoproject.com/en/stable/faq/general/'],
            ['name' => 'Mozilla', 'usage' => 'Organisasi pembuat Firefox', 'source' => 'https://docs.djangoproject.com/en/stable/faq/general/'],
        ],
        'Laravel' => [
            ['name' => 'Invoice Ninja', 'usage' => 'Aplikasi tagihan dan pencatatan waktu kerja', 'source' => 'https://github.com/invoiceninja/invoiceninja'],
            ['name' => 'Sportmonks', 'usage' => 'Penyedia API data olahraga', 'source' => 'https://laravel.com/cloud/customer-stories/how-sportmonks-handles-600m-api-requests-a-week-on-laravel-cloud'],
        ],
        'NestJS' => [
            ['name' => 'Adidas', 'usage' => 'Perusahaan perlengkapan olahraga', 'source' => 'https://docs.nestjs.com/discover/companies'],
            ['name' => 'Roche', 'usage' => 'Perusahaan farmasi dan diagnostik', 'source' => 'https://docs.nestjs.com/discover/companies'],
            ['name' => 'Decathlon', 'usage' => 'Jaringan toko olahraga', 'source' => 'https://docs.nestjs.com/discover/companies'],
        ],
    ];

    public function render(): View
    {
        $frameworks = Framework::query()->with('expertValues.criterion')->orderBy('id')->get();

        return view('livewire.home', [
            'frameworks' => $frameworks,
            'ratings' => $frameworks->mapWithKeys(fn (Framework $framework): array => [
                $framework->id => $this->ratingsFor($framework),
            ]),
            'users' => self::FRAMEWORK_USERS,
            'criteria' => Criterion::query()->orderBy('sort_order')->get(),
            'options' => CfUserOption::query()->orderBy('sort_order')->get(),
            'explanations' => self::CRITERION_EXPLANATIONS,
            'logos' => self::FRAMEWORK_LOGOS,
        ]);
    }

    /**
     * Mengambil dua nilai pakar tertinggi dan dua terendah sebuah framework.
     * Kriteria yang nilainya sama dengan peringkat kedua ikut ditampilkan.
     *
     * @return array{strengths: Collection<int, ExpertValue>, weaknesses: Collection<int, ExpertValue>}
     */
    private function ratingsFor(Framework $framework): array
    {
        $ascending = $framework->expertValues
            ->sortBy(fn (ExpertValue $value): int => $value->criterion->sort_order)
            ->sortBy(fn (ExpertValue $value): float => (float) $value->cf_pakar)
            ->values();
        $descending = $ascending
            ->sortBy(fn (ExpertValue $value): int => $value->criterion->sort_order)
            ->sortByDesc(fn (ExpertValue $value): float => (float) $value->cf_pakar)
            ->values();

        $strengthLimit = (float) $descending->take(2)->last()?->cf_pakar;
        $weaknessLimit = (float) $ascending->take(2)->last()?->cf_pakar;

        $strengths = $descending->filter(fn (ExpertValue $value): bool => (float) $value->cf_pakar >= $strengthLimit)->values();
        $weaknesses = $ascending
            ->filter(fn (ExpertValue $value): bool => (float) $value->cf_pakar <= $weaknessLimit)
            ->diff($strengths)
            ->values();

        return ['strengths' => $strengths, 'weaknesses' => $weaknesses];
    }
}
