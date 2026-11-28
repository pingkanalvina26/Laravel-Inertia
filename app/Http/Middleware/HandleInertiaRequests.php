<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * Menentukan template root yang dimuat saat kunjungan halaman pertama.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Menentukan versi aset frontend yang sedang digunakan.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Menentukan props bersama yang tersedia pada setiap halaman Inertia.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
            ],
        ];
    }
}
