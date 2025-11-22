<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Certificate;
use App\Models\NegosyoCenter;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $rows = (int) $request->input('rows', 3);
        $rows = max(1, min(24, $rows));

        $signupId = session('signup_id');

        $certs = Certificate::where('signup_id', $signupId)
            ->latest()
            ->paginate($rows)
            ->withQueryString();

        return view('negosyo.certificate', compact('certs', 'rows'));
    }

    public function designer(Request $request)
    {
        $certs = Certificate::latest()->take(10)->get();
        $signup_id = $request->input('signup_id') ?? session('signup_id');
        $signup = $signup_id ? \App\Models\Signup::find($signup_id) : null;

        return view('negosyo.certificate_designer', compact('certs', 'signup'));
    }

    /** Create + render PDF (no logo/signature uploads) */
    public function store(Request $request)
    {
        $data = $request->validate([
            'presented'   => 'nullable|string|max:200',
            'color'       => 'nullable|string|max:20',
            'gold'        => 'nullable|string|max:20',
            'border'      => 'nullable|in:double,solid,dashed',
            'signup_id'   => 'required|integer',
        ]);

        // defaults
        $data = array_replace([
            'presented'   => 'This certificate is awarded to',
            'color'       => '#000000',
            'gold'        => '#d4af37',
            'border'      => 'double',
        ], $data);

        // provincial director (optional)
        $directorName = null;
        $signupId = $data['signup_id'] ?? null;

        if ($signupId) {
            $center = NegosyoCenter::where('signup_id', $signupId)->first();
            if ($center) {
                $directorName = $center->provincial_director ?: null;
            }
        }

        // DTI logo as embedded data URI
        $dtiLogoSrc = null;
        $dtiPath = public_path('img/DTI LOGO.png');
        if (is_file($dtiPath)) {
            $dtiLogoSrc = 'data:image/png;base64,' . base64_encode(file_get_contents($dtiPath));
        }

        $viewData = [
            'title_main'   => 'CERTIFICATE',
            'title_sub'    => 'OF PARTICIPATION',
            'presented'    => $data['presented'],
            'color'        => $data['color'],
            'gold'         => $data['gold'],
            'border'       => $data['border'],
            'date_pretty'  => null,
            'provincial_director' => $directorName,
            'dti_logo_src' => $dtiLogoSrc,
        ];

        $pdf = Pdf::loadView('negosyo.certificate_print', $viewData)
            ->setPaper([0, 0, 842, 595], 'landscape')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'defaultFont' => 'Arial',
                'dpi' => 96,
                'zoom' => 1.0,
                'margin-top' => 10, 'margin-bottom' => 10,
                'margin-left' => 10, 'margin-right' => 10,
            ]);

        $bytes    = $pdf->output();
        $fileName = 'certificate-' . now()->format('Ymd_His') . '-' . Str::random(6) . '.pdf';

        // ✅ relative path lang, walang "storage/" prefix
        $relativePath = 'certificates/' . $fileName;

        // ✅ write using the "public" disk (root = public_path('storage'))
        $disk = Storage::disk('public');
        $disk->put($relativePath, $bytes);

        $row = Certificate::create([
            'signup_id'        => $data['signup_id'],
            'title_main'       => 'CERTIFICATE',
            'title_sub'        => 'OF PARTICIPATION',
            'presented'        => $data['presented'],
            'issue_date'       => null,
            'color'            => $data['color'],
            'gold'             => $data['gold'],
            'border'           => $data['border'],
            'font'             => 'f-georgia',
            // ✅ DB value = "certificates/xxx.pdf" only
            'pdf_path'         => $relativePath,
        ]);

        return response()->json([
            'ok'      => true,
            'id'      => $row->certificate_id,
            // ✅ URL galing sa disk config (APP_URL + /storage/...)
            'pdf_url' => $disk->url($relativePath),
            'created' => optional($row->created_at)->toDateTimeString(),
        ]);
    }

    public function destroy($certificate_id)
    {
        $cert = Certificate::findOrFail($certificate_id);
        $disk = Storage::disk('public');

        if ($cert->pdf_path && $disk->exists($cert->pdf_path)) {
            $disk->delete($cert->pdf_path);
        }

        $imgPath = 'cert_previews/' . $cert->certificate_id . '.jpg';
        if ($disk->exists($imgPath)) {
            $disk->delete($imgPath);
        }

        $cert->delete();

        return redirect()
            ->route('negosyo.certificate')
            ->with('success', 'Deleted Sucessfully!');
    }
}
