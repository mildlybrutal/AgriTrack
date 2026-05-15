<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSchemeRequest;
use App\Http\Requests\UpdateSchemeRequest;
use App\Models\Scheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SchemeController extends Controller
{
    public function index(Request $request): Response
    {
        $schemes = Scheme::query()
            ->withCount('schemeApplications')
            ->when($request->search, fn ($query, $search) => $query->where(fn ($query) => $query->where('scheme_code', 'ilike', "%{$search}%")->orWhere('name', 'ilike', "%{$search}%")->orWhere('department', 'ilike', "%{$search}%")))
            ->when($request->filled('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('schemes/index', [
            'schemes' => $schemes,
            'filters' => $request->only(['search', 'is_active']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('schemes/create');
    }

    public function store(StoreSchemeRequest $request): RedirectResponse
    {
        Scheme::create([...$request->validated(), 'created_by' => $request->user()->id]);

        return to_route('schemes.index')->with('success', 'Scheme created.');
    }

    public function show(Scheme $scheme): Response
    {
        return Inertia::render('schemes/show', [
            'scheme' => $scheme->load(['schemeApplications.farmer', 'schemeApplications.landParcel']),
        ]);
    }

    public function edit(Scheme $scheme): Response
    {
        return Inertia::render('schemes/edit', ['scheme' => $scheme]);
    }

    public function update(UpdateSchemeRequest $request, Scheme $scheme): RedirectResponse
    {
        $scheme->update($request->validated());

        return to_route('schemes.show', $scheme)->with('success', 'Scheme updated.');
    }

    public function destroy(Scheme $scheme): RedirectResponse
    {
        $scheme->delete();

        return to_route('schemes.index')->with('success', 'Scheme deleted.');
    }
}
