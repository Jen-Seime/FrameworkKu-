@props(['name'])

@php
    $logo = [
        'Spring Boot' => 'spring-boot.svg',
        'ASP.NET Core' => 'aspnet-core.svg',
        'Django' => 'django.svg',
        'Laravel' => 'laravel.svg',
        'NestJS' => 'nestjs.svg',
    ][$name] ?? null;
@endphp

@if ($logo)
    <img
        src="{{ asset('images/frameworks/'.$logo) }}"
        alt=""
        width="56"
        height="56"
        {{ $attributes->class('object-contain') }}
    >
@endif
