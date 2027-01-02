    @props(['message'])

<div
    role="status"
    {{ $attributes->class('branded-loader fixed inset-0 z-50 hidden flex-col items-center justify-center gap-5 bg-slate-50/95 data-visible:flex') }}
>
    <div class="relative grid size-28 place-items-center">
        <span class="branded-loader-ring absolute inset-0 rounded-full" aria-hidden="true"></span>
        <img src="{{ asset('images/favicon.png') }}" alt="" width="192" height="192" class="size-16">
    </div>
    <p class="font-semibold text-slate-900">{{ $message }}</p>
</div>
