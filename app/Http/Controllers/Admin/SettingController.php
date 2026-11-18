<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );
    }

    public function index()
    {
        $this->authorizeAdmin();

        $settings = Setting::pluck('value', 'key')->toArray();

        $academicYears = DB::table('academic_years')
            ->orderByDesc('start_date')
            ->get();

        return view('admin.settings.index', compact(
            'settings',
            'academicYears'
        ));
    }

    public function update(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            // PROFIL SEKOLAH
            'school_name' => ['nullable', 'string', 'max:150'],
            'school_npsn' => ['nullable', 'string', 'max:30'],
            'school_address' => ['nullable', 'string', 'max:1000'],
            'school_email' => ['nullable', 'email', 'max:150'],
            'school_phone' => ['nullable', 'string', 'max:30'],

            // IDENTITAS APLIKASI
            'app_name' => ['nullable', 'string', 'max:100'],

            // PENGATURAN UJIAN
            'default_exam_duration' => [
                'required',
                'integer',
                'min:1',
                'max:300',
            ],

            'violation_limit' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],

            // TAHUN PELAJARAN
            'active_academic_year' => [
                'nullable',
                'integer',
                Rule::exists('academic_years', 'id'),
            ],

            // LOGO
            'school_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'app_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        DB::transaction(function () use ($request, $validated) {

            $groups = [
                'school_name' => 'school',
                'school_npsn' => 'school',
                'school_address' => 'school',
                'school_email' => 'school',
                'school_phone' => 'school',
                'app_name' => 'general',
                'default_exam_duration' => 'exam',
                'violation_limit' => 'security',
            ];

            foreach ($groups as $key => $group) {
                Setting::setValue(
                    $key,
                    $validated[$key] ?? '',
                    $group
                );
            }

            // LOGO SEKOLAH
            if ($request->hasFile('school_logo')) {
                $oldLogo = Setting::getValue('school_logo');

                $path = $request->file('school_logo')
                    ->store('settings', 'public');

                Setting::setValue('school_logo', $path, 'school');

                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
            }

            // LOGO APLIKASI
            if ($request->hasFile('app_logo')) {
                $oldLogo = Setting::getValue('app_logo');

                $path = $request->file('app_logo')
                    ->store('settings', 'public');

                Setting::setValue('app_logo', $path, 'general');

                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
            }

            // TAHUN PELAJARAN AKTIF
            if (!empty($validated['active_academic_year'])) {
                DB::table('academic_years')->update([
                    'is_active' => 0,
                ]);

                DB::table('academic_years')
                    ->where('id', $validated['active_academic_year'])
                    ->update([
                        'is_active' => 1,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan SIPENA berhasil disimpan.');
    }
}
