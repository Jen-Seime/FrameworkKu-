<?php

test('halaman tentang menjelaskan metode, sumber data, dan asal konversi skor', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('CF pakar = MB − MD')
        ->assertSee('CF gabungan = CF1 + CF2 × (1 − CF1)')
        ->assertSee('Arnomo dkk. (2026), Tabel 2, halaman A.136')
        ->assertSee('Rohman dan Sulianta (2023), halaman 792')
        ->assertSee('Konversi skor adalah usulan kelompok');
});
