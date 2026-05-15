<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\LandParcel;
use App\Models\Scheme;
use App\Models\SchemeApplication;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('dashboard', [
            'stats' => [
                'total_farmers' => Farmer::count(),
                'total_land_acres' => LandParcel::sum('area_acres'),
                'total_schemes' => Scheme::active()->count(),
                'total_applications' => SchemeApplication::count(),
                'applications_by_status' => SchemeApplication::query()->selectRaw('status, count(*) as count')->groupBy('status')->pluck('count', 'status'),
                'recent_applications' => SchemeApplication::with(['farmer', 'scheme'])->latest()->take(5)->get(),
                'farmers_by_category' => Farmer::query()->selectRaw('category, count(*) as count')->groupBy('category')->pluck('count', 'category'),
                'district_coverage' => Farmer::query()->selectRaw('address_district, count(*) as count')->groupBy('address_district')->orderByDesc('count')->take(8)->pluck('count', 'address_district'),
            ],
        ]);
    }
}
