<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TricycleDocumentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $submissions = TricycleDocumentSubmission::query()
            ->when($request->filled('driver_name'), fn ($q) =>
                $q->where('driver_name', 'like', '%' . $request->input('driver_name') . '%'))
            ->when($request->filled('status'), fn ($q) =>
                $q->where('status', $request->input('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $config = $this->pageConfig();

        if ($request->ajax()) {
            return view('admin.partials.document-submission-ajax-results', compact('submissions', 'config'));
        }

        return view('admin.document-submissions', compact('submissions', 'config'));
    }

    protected function pageConfig(): array
    {
        return [
            'title' => 'Tricycle Document Submissions',
            'sidebar' => 'tricycle-document-submissions',
            'indexRoute' => 'tricycle.document-submissions',
            'updateRoute' => 'tricycle.document-submissions.update-status',
            'destroyRoute' => 'tricycle.document-submissions.destroy',
            'showPlate' => true,
            'labels' => TricycleDocumentSubmission::DOCUMENT_LABELS,
            'shortLabels' => [
                'endorsement_letter_path' => 'Endorsement',
                'toda_certificate_path' => 'TODA Cert',
                'police_clearance_path' => 'Police',
                'or_cr_path' => 'OR/CR',
                'drivers_license_path' => 'License',
            ],
        ];
    }

    public function updateStatus(Request $request, TricycleDocumentSubmission $submission)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $submission->update($validated);

        return back()->with('success', 'Submission status updated.');
    }

    public function destroy(TricycleDocumentSubmission $submission)
    {
        foreach (['endorsement_letter_path', 'toda_certificate_path', 'police_clearance_path', 'or_cr_path', 'drivers_license_path'] as $field) {
            if ($submission->$field) {
                Storage::disk('public')->delete($submission->$field);
            }
        }

        $submission->delete();

        return back()->with('success', 'Submission removed.');
    }
}