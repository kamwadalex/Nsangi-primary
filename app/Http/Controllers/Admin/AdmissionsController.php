<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrimaryApplication;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class AdmissionsController extends Controller
{
    public function index()
    {
        return view('admin.admissions.index', [
            'primaryApplications' => PrimaryApplication::latest()->limit(10)->get(),
            'stats' => [
                'primary_total' => PrimaryApplication::count(),
                'primary_unread' => PrimaryApplication::where('is_read', false)->count(),
            ],
        ]);
    }

    public function primary()
    {
        $applications = PrimaryApplication::latest()->paginate(20);

        return view('admin.admissions.primary', compact('applications'));
    }

    public function showPrimary(PrimaryApplication $primaryApplication)
    {
        $primaryApplication->update(['is_read' => true]);
        \App\Support\AdminUnreadCounts::forget();

        return view('admin.admissions.primary-show', ['application' => $primaryApplication]);
    }

    public function printPrimary(PrimaryApplication $primaryApplication)
    {
        return view('applications.primary-print', $this->primaryPrintViewData($primaryApplication) + [
            'isPdf' => false,
        ]);
    }

    public function downloadPrimary(PrimaryApplication $primaryApplication)
    {
        $filename = 'admission-'.str_pad((string) $primaryApplication->id, 5, '0', STR_PAD_LEFT)
            .'-'.Str::slug($primaryApplication->child_name).'.pdf';

        return Pdf::loadView(
            'applications.primary-print',
            $this->primaryPrintViewData($primaryApplication) + ['isPdf' => true]
        )->download($filename);
    }

    /**
     * @return array<string, mixed>
     */
    private function primaryPrintViewData(PrimaryApplication $primaryApplication): array
    {
        return [
            'application' => $primaryApplication,
            'school' => Setting::allCached(),
            'pdfEmbedImages' => true,
        ];
    }
}
