<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSchemeDocumentRequest;
use App\Models\SchemeApplication;
use App\Models\SchemeDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class SchemeDocumentController extends Controller
{
    public function store(StoreSchemeDocumentRequest $request, SchemeApplication $application): RedirectResponse
    {
        $path = $request->file('document')->store("documents/{$application->id}", 'public');

        $application->documents()->create([
            'document_type' => $request->validated('document_type'),
            'file_path' => $path,
            'uploaded_by' => $request->user()->id,
        ]);

        return to_route('applications.show', $application)->with('success', 'Document uploaded.');
    }

    public function destroy(SchemeDocument $document): RedirectResponse
    {
        $application = $document->schemeApplication;

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return to_route('applications.show', $application)->with('success', 'Document deleted.');
    }
}
