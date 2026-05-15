<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLandParcelRequest;
use App\Http\Requests\UpdateLandParcelRequest;
use App\Models\Farmer;
use App\Models\LandParcel;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class LandParcelController extends Controller
{
    public function create(Farmer $farmer): Response
    {
        return Inertia::render('land-parcels/create', ['farmer' => $farmer]);
    }

    public function store(StoreLandParcelRequest $request, Farmer $farmer): RedirectResponse
    {
        $farmer->landParcels()->create([...$request->validated(), 'created_by' => $request->user()->id]);

        return to_route('farmers.show', $farmer)->with('success', 'Land parcel created.');
    }

    public function edit(LandParcel $landParcel): Response
    {
        return Inertia::render('land-parcels/edit', [
            'landParcel' => $landParcel->load('farmer'),
        ]);
    }

    public function update(UpdateLandParcelRequest $request, LandParcel $landParcel): RedirectResponse
    {
        $landParcel->update($request->validated());

        return to_route('farmers.show', $landParcel->farmer)->with('success', 'Land parcel updated.');
    }

    public function destroy(LandParcel $landParcel): RedirectResponse
    {
        $farmer = $landParcel->farmer;

        $landParcel->delete();

        return to_route('farmers.show', $farmer)->with('success', 'Land parcel deleted.');
    }
}
