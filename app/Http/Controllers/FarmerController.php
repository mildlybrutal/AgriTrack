<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFarmerRequest;
use App\Http\Requests\UpdateFarmerRequest;
use App\Models\Farmer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class FarmerController extends Controller
{
    public function index(Request $request): Response
    {
        $farmers = Farmer::query()
            ->withCount(['landParcels', 'schemeApplications as active_applications_count' => fn ($query) => $query->whereIn('status', ['pending', 'under_review', 'approved'])])
            ->when($request->search, fn ($query, $search) => $query->where(fn ($query) => $query->where('full_name', 'ilike', "%{$search}%")->orWhere('farmer_code', 'ilike', "%{$search}%")->orWhere('mobile', 'ilike', "%{$search}%")->orWhere('aadhaar_number', 'ilike', "%{$search}%")))
            ->when($request->district, fn ($query, $district) => $query->where('address_district', $district))
            ->when($request->category, fn ($query, $category) => $query->where('category', $category))
            ->when($request->filled('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('farmers/index', [
            'farmers' => $farmers,
            'filters' => $request->only(['search', 'district', 'category', 'is_active']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('farmers/create');
    }

    public function store(StoreFarmerRequest $request): RedirectResponse
    {
        $data = $this->farmerData($request);

        Farmer::create([...$data, 'created_by' => $request->user()->id]);

        return to_route('farmers.index')->with('success', 'Farmer record created.');
    }

    public function show(Farmer $farmer): Response
    {
        return Inertia::render('farmers/show', [
            'farmer' => $farmer->load(['landParcels', 'schemeApplications.scheme', 'schemeApplications.landParcel']),
            'photo_url' => $farmer->photo ? Storage::url($farmer->photo) : null,
        ]);
    }

    public function edit(Farmer $farmer): Response
    {
        return Inertia::render('farmers/edit', ['farmer' => $farmer]);
    }

    public function update(UpdateFarmerRequest $request, Farmer $farmer): RedirectResponse
    {
        $farmer->update($this->farmerData($request));

        return to_route('farmers.show', $farmer)->with('success', 'Farmer record updated.');
    }

    public function destroy(Farmer $farmer): RedirectResponse
    {
        $farmer->delete();

        return to_route('farmers.index')->with('success', 'Farmer record deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function farmerData(StoreFarmerRequest|UpdateFarmerRequest $request): array
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('farmers/photos', 'public');
        }

        return $data;
    }
}
