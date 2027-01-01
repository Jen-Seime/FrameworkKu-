<?php

test('halaman publik dapat dibuka', function (string $path) {
    $this->get($path)->assertOk();
})->with([
    'beranda' => '/',
    'rekomendasi' => '/rekomendasi',
    'tentang' => '/tentang',
]);
