<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSchemeApplicationRequest;
use App\Http\Requests\UpdateSchemeApplicationStatusRequest;
use App\Models\Farmer;
use App\Models\Scheme;
use App\Models\SchemeApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SchemeApplicationController extends Controller
{
    public function index(Request $request): Response
    {
        $applications = SchemeApplication::query()
            ->with(['farmer', 'scheme', 'landParcel'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->scheme_id, fn ($query, $schemeId) => $query->where('scheme_id', $schemeId))
            ->when($request->district, fn ($query, $district) => $query->whereHas('farmer', fn ($query) => $query->where('address_district', $district)))
            ->when($request->date_from, fn ($query, $date) => $query->whereDate('applied_date', '>=', $date))
            ->when($request->date_to, fn ($query, $date) => $query->whereDate('applied_date', '<=', $date))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('applications/index', [
            'applications' => $applications,
            'schemes' => Scheme::active()->orderBy('name')->get(['id', 'name', 'scheme_code']),
            'filters' => $request->only(['status', 'scheme_id', 'district', 'date_from', 'date_to']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('applications/create', [
            'farmers' => Farmer::with('landParcels')->active()->orderBy('full_name')->get(),
            'schemes' => Scheme::active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreSchemeApplicationRequest $request): RedirectResponse
    {
        $application = SchemeApplication::create([...$request->validated(), 'created_by' => $request->user()->id]);

        return to_route('applications.show', $application)->with('success', 'Scheme application created.');
    }

    public function show(SchemeApplication $application): Response
    {
        return Inertia::render('applications/show', [
            'application' => $application->load(['farmer.landParcels', 'scheme', 'landParcel', 'documents.uploader', 'processor']),
        ]);
    }

    public function updateStatus(UpdateSchemeApplicationStatusRequest $request, SchemeApplication $application): RedirectResponse
    {
        $application->update([...$request->validated(), 'processed_by' => $request->user()->id]);

        return to_route('applications.show', $application)->with('success', 'Application status updated.');
    }

    public function destroy(SchemeApplication $application): RedirectResponse
    {
        $application->delete();

        return to_route('applications.index')->with('success', 'Scheme application deleted.');
    }
}
