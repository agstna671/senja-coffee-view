<?php

if (! function_exists('senja_gallery_media')) {
    function senja_gallery_media(?string $title, ?string $imagePath, int $index = 0, bool $isHero = false): array
    {
        $titleLower = strtolower((string) $title);
        $cleanPath  = ltrim((string) $imagePath, '/');
        $basename   = $cleanPath !== '' ? basename($cleanPath) : '';

        $heroImage       = asset('images/FouFqPWe00FuurqbZdykHuSNR1CJR3Jl2a54YTmh.jpg');
        $pecelImage      = asset('images/pecel-pakis.jpg');
        $hirukPikukImage = asset('images/hiruk pikuk-senja.jpg');
        $nyemilImage     = asset('images/nyemil-senja.jpg');
        $ngemieImage     = asset('images/ngemie-with-view.jpg');

        $pool = [
            $ngemieImage,
            $nyemilImage,
            $hirukPikukImage,
            $pecelImage,
        ];

        $isSenja      = $isHero || str_contains($titleLower, 'senja dikala menjelang malam');
        $isPecel      = str_contains($titleLower, 'pecel');
        $isHirukPikuk = str_contains($titleLower, 'hiruk pikuk');
        $isNgemie     = str_contains($titleLower, 'ngemie');
        $isNyemil     = str_contains($titleLower, 'nyemil');
        $isCitylight  = str_contains($titleLower, 'citylight');

        if ($isSenja) {
            $fallback = $heroImage;
        } elseif ($isPecel) {
            $fallback = $pecelImage;
        } elseif ($isHirukPikuk) {
            $fallback = $hirukPikukImage;
        } elseif ($isNgemie) {
            $fallback = $ngemieImage;
        } elseif ($isNyemil) {
            $fallback = $nyemilImage;
        } elseif ($isCitylight) {
            $fallback = $nyemilImage;
        } else {
            $fallback = $pool[abs($index) % count($pool)];
        }

        if ($isSenja) {
            $src = $heroImage;
        } elseif ($isPecel) {
            $src = $pecelImage;
        } elseif ($isHirukPikuk && is_file(public_path('images/hiruk pikuk-senja.jpg'))) {
            $src = $hirukPikukImage;
        } elseif ($isNgemie && is_file(public_path('images/ngemie-with-view.jpg'))) {
            $src = $ngemieImage;
        } elseif ($isNyemil && is_file(public_path('images/nyemil-senja.jpg'))) {
            $src = $nyemilImage;
        } elseif ($isCitylight) {
            $src = $fallback;
        } elseif ($cleanPath !== '' && is_file(public_path($cleanPath))) {
            $src = asset($cleanPath);
        } elseif ($basename !== '' && is_file(public_path('images/' . $basename))) {
            $src = asset('images/' . $basename);
        } elseif ($cleanPath !== '') {
            $src = asset('storage/' . $cleanPath);
        } else {
            $src = $fallback;
        }

        return [
            'src'      => $src,
            'fallback' => $fallback,
        ];
    }
}