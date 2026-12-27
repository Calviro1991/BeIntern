<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;

use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function __invoke(): View
    {
        $today = now()->toDateString();

        $partners = collect(config('public_portal.partners', []))
            ->filter(fn ($item) =>
                ($item['approved'] ?? false) === true
                && ($item['status'] ?? null) === 'active'
                && !empty($item['valid_from'])
                && !empty($item['valid_until'])
                && $item['valid_from'] <= $today
                && $item['valid_until'] >= $today
            )
            ->values();

        $opportunities = collect(config('public_portal.opportunities', []))
            ->filter(fn ($item) =>
                ($item['approved'] ?? false) === true
                && ($item['status'] ?? null) === 'open'
                && !empty($item['starts_on'])
                && !empty($item['ends_on'])
                && $item['starts_on'] <= $today
                && $item['ends_on'] >= $today
            )
            ->values();

        $publications = collect(config('public_portal.publications', []))
            ->filter(fn ($item) =>
                ($item['approved'] ?? false) === true
                && !empty($item['published_on'])
                && $item['published_on'] <= $today
            )
            ->sortByDesc('published_on')
            ->map(function ($item) {
                $item['image_url'] = $this->publicImage(
                    $item['image'] ?? null
                );

                return $item;
            })
            ->values();

        $heroImage = $this->publicImage(
            config('public_portal.hero_image')
        );

        $brandLogo = $this->publicImage(
            config('public_portal.logo')
        );

        return view('portal.index', compact(
            'partners',
            'opportunities',
            'publications',
            'heroImage',
            'brandLogo'
        ));
    }

    private function publicImage(?string $path): ?string
    {
        if (
            !$path
            || !str_starts_with($path, 'images/portal/')
            || str_contains($path, '..')
            || !is_file(public_path($path))
        ) {
            return null;
        }

        return asset($path);
    }
}
