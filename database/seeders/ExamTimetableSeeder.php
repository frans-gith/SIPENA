<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ExamTimetableSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Ambil kelas yang sudah tersedia di database.
            $classes = DB::table('class_rooms')
                ->pluck('id', 'name')
                ->toArray();

            $requiredClasses = [
                'X A', 'X B', 'X C', 'X D',
                'XI A', 'XI B', 'XI C', 'XI D',
                'XII A', 'XII B', 'XII C',
            ];

            foreach ($requiredClasses as $class) {
                if (!isset($classes[$class])) {
                    throw new \RuntimeException(
                        "Kelas {$class} belum tersedia di tabel class_rooms."
                    );
                }
            }

            // Cari mapel berdasarkan nama yang sudah ada.
            $findSubject = function (string $name) {
                $subject = DB::table('subjects')
                    ->whereRaw('UPPER(name) = ?', [strtoupper($name)])
                    ->first();

                if (!$subject) {
                    throw new \RuntimeException(
                        "Mata pelajaran {$name} belum ditemukan di tabel subjects."
                    );
                }

                return $subject->id;
            };

            // Mapel tingkat lanjut dibuat terpisah jika belum tersedia.
            $findAdvancedSubject = function (string $name) {
                $subject = DB::table('subjects')
                    ->whereRaw('UPPER(name) = ?', [strtoupper($name)])
                    ->first();

                if ($subject) {
                    return $subject->id;
                }

                $code = 'MAPEL-' . strtoupper(
                    substr(md5($name), 0, 10)
                );

                return DB::table('subjects')->insertGetId([
                    'code' => $code,
                    'name' => $name,
                    'description' => 'Mata pelajaran tingkat lanjut',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            };

            // Pilih nama mapel sesuai tingkat kelas.
            $subjectId = function (
                string $name,
                string $grade
            ) use ($findSubject, $findAdvancedSubject) {

                $gradeSubjects = [
                    'EKONOMI' => [
                        'X' => 'EKONOMI X',
                        'XI' => 'EKONOMI XI',
                        'XII' => 'EKONOMI XII',
                    ],
                    'BAHASA INDONESIA' => [
                        'X' => 'BHS.INDONESIA X',
                        'XI' => 'BHS.INDONESIA XI',
                        'XII' => 'BHS.INDONESIA XII',
                    ],
                    'MATEMATIKA' => [
                        'X' => 'MATEMATIKA X',
                        'XI' => 'MATEMATIKA XI',
                        'XII' => 'MATEMATIKA XII',
                    ],
                    'BAHASA INGGRIS' => [
                        'X' => 'BHS INGGRIS X',
                        'XI' => 'BHS INGGRIS XI',
                        'XII' => 'BHS INGGRIS XII',
                    ],
                    'FISIKA' => [
                        'X' => 'FISIKA X',
                        'XI' => 'FISIKA XI',
                        'XII' => 'FISIKA XII',
                    ],
                    'GEOGRAFI' => [
                        'X' => 'GEOGRAFI X',
                        'XI' => 'GEOGRAFI XI',
                        'XII' => 'GEOGRAFI XII',
                    ],
                    'SOSIOLOGI' => [
                        'X' => 'SOSIOLOGI X',
                        'XI' => 'SOSIOLOGI XI',
                        'XII' => 'SOSIOLOGI XII',
                    ],
                ];

                if ($name === 'MATEMATIKA TL') {
                    return $findAdvancedSubject('MATEMATIKA TL');
                }

                if ($name === 'INGGRIS TL') {
                    return $findAdvancedSubject('INGGRIS TL');
                }

                if ($name === 'INDONESIA TL') {
                    return $findAdvancedSubject('INDONESIA TL');
                }

                if (isset($gradeSubjects[$name][$grade])) {
                    return $findSubject(
                        $gradeSubjects[$name][$grade]
                    );
                }

                $aliases = [
                    'PENDIDIKAN PANCASILA' => 'PPKN',
                    'PKN' => 'PPKN',
                    'PENDIDIKAN AGAMA' => 'AGAMA KATOLIK',
                    'PENJASORKES' => 'PJOK',
                    'SENI BUDAYA' => 'KESENIAN/SENI LUKIS',
                ];

                return $findSubject(
                    $aliases[$name] ?? $name
                );
            };

            $gradeClasses = [
                'X' => ['X A', 'X B', 'X C', 'X D'],
                'XI' => ['XI A', 'XI B', 'XI C', 'XI D'],
                'XII' => ['XII A', 'XII B', 'XII C'],
            ];

            $rows = [];

            $add = function (
                string $date,
                string $start,
                string $end,
                string $grade,
                string $subject,
                ?array $selectedClasses = null
            ) use (&$rows, $gradeClasses) {

                $targetClasses = $selectedClasses
                    ?? $gradeClasses[$grade];

                foreach ($targetClasses as $class) {
                    $rows[] = [
                        'date' => $date,
                        'start' => $start,
                        'end' => $end,
                        'grade' => $grade,
                        'subject' => $subject,
                        'class' => $class,
                    ];
                }
            };

            // =========================================
            // RABU, 25 NOVEMBER 2026
            // =========================================

            $add('2026-11-25', '07:30', '09:00', 'X', 'EKONOMI');
            $add('2026-11-25', '07:30', '09:00', 'XI', 'BAHASA INDONESIA');
            $add('2026-11-25', '07:30', '09:00', 'XII', 'MATEMATIKA');

            $add('2026-11-25', '09:30', '11:00', 'X', 'SOSIOLOGI');
            $add('2026-11-25', '09:30', '11:00', 'XI', 'PENDIDIKAN PANCASILA');
            $add('2026-11-25', '09:30', '11:00', 'XII', 'SEJARAH');

            // =========================================
            // KAMIS, 26 NOVEMBER 2026
            // =========================================

            $add('2026-11-26', '07:30', '09:00', 'X', 'KIMIA');
            $add('2026-11-26', '07:30', '09:00', 'XI', 'BAHASA INGGRIS');

            $add('2026-11-26', '07:30', '09:00', 'XII', 'EKONOMI', ['XII A']);
            $add('2026-11-26', '07:30', '09:00', 'XII', 'BIOLOGI', ['XII B']);
            $add('2026-11-26', '07:30', '09:00', 'XII', 'MATEMATIKA TL', ['XII C']);

            $add('2026-11-26', '09:30', '11:00', 'X', 'PENJASORKES');
            $add('2026-11-26', '09:30', '11:00', 'XI', 'PENDIDIKAN AGAMA');
            $add('2026-11-26', '09:30', '11:00', 'XII', 'BAHASA JAWA', ['XII A', 'XII B']);

            // =========================================
            // JUMAT, 27 NOVEMBER 2026
            // =========================================

            $add('2026-11-27', '07:30', '09:00', 'X', 'MATEMATIKA');

            $add('2026-11-27', '07:30', '09:00', 'XI', 'FISIKA', ['XI A', 'XI B']);
            $add('2026-11-27', '07:30', '09:00', 'XI', 'GEOGRAFI', ['XI C', 'XI D']);

            $add('2026-11-27', '07:30', '09:00', 'XII', 'SOSIOLOGI', ['XII A']);
            $add('2026-11-27', '07:30', '09:00', 'XII', 'INGGRIS TL', ['XII B', 'XII C']);

            $add('2026-11-27', '09:30', '11:00', 'X', 'SENI BUDAYA');
            $add('2026-11-27', '09:30', '11:00', 'XII', 'PENDIDIKAN AGAMA');

            // =========================================
            // SENIN, 30 NOVEMBER 2026
            // =========================================

            $add('2026-11-30', '07:30', '09:00', 'X', 'FISIKA');
            $add('2026-11-30', '07:30', '09:00', 'XI', 'MATEMATIKA');

            $add('2026-11-30', '07:30', '09:00', 'XII', 'GEOGRAFI', ['XII A', 'XII B']);
            $add('2026-11-30', '07:30', '09:00', 'XII', 'FISIKA', ['XII C']);

            $add('2026-11-30', '09:30', '11:00', 'X', 'PENDIDIKAN PANCASILA');
            $add('2026-11-30', '09:30', '11:00', 'XI', 'PENJASORKES');
            $add('2026-11-30', '09:30', '11:00', 'XII', 'SENI BUDAYA');

            // =========================================
            // SELASA, 1 DESEMBER 2026
            // =========================================

            $add('2026-12-01', '07:30', '09:00', 'X', 'BAHASA INGGRIS');

            $add('2026-12-01', '07:30', '09:00', 'XI', 'MATEMATIKA TL', ['XI A']);
            $add('2026-12-01', '07:30', '09:00', 'XI', 'EKONOMI', ['XI B', 'XI C']);
            $add('2026-12-01', '07:30', '09:00', 'XI', 'SOSIOLOGI', ['XI D']);

            $add('2026-12-01', '07:30', '09:00', 'XII', 'BAHASA INDONESIA');

            $add('2026-12-01', '09:30', '11:00', 'X', 'INFORMATIKA');
            $add('2026-12-01', '09:30', '11:00', 'XI', 'SEJARAH');
            $add('2026-12-01', '09:30', '11:00', 'XII', 'PKN');

            // =========================================
            // RABU, 2 DESEMBER 2026
            // =========================================

            $add('2026-12-02', '07:30', '09:00', 'X', 'BIOLOGI');

            $add('2026-12-02', '07:30', '09:00', 'XI', 'INFORMATIKA', ['XI A', 'XI D']);
            $add('2026-12-02', '07:30', '09:00', 'XI', 'KIMIA', ['XI B']);
            $add('2026-12-02', '07:30', '09:00', 'XI', 'INDONESIA TL', ['XI C']);

            $add('2026-12-02', '07:30', '09:00', 'XII', 'BAHASA INGGRIS');

            $add('2026-12-02', '09:30', '11:00', 'X', 'SEJARAH');
            $add('2026-12-02', '09:30', '11:00', 'XI', 'SENI BUDAYA');
            $add('2026-12-02', '09:30', '11:00', 'XII', 'PENJASORKES');

            // =========================================
            // KAMIS, 3 DESEMBER 2026
            // =========================================

            $add('2026-12-03', '07:30', '09:00', 'X', 'BAHASA INDONESIA');

            $add('2026-12-03', '07:30', '09:00', 'XI', 'INGGRIS TL', ['XI A', 'XI C']);
            $add('2026-12-03', '07:30', '09:00', 'XI', 'BIOLOGI', ['XI B', 'XI D']);

            $add('2026-12-03', '07:30', '09:00', 'XII', 'INFORMATIKA', ['XII A', 'XII C']);
            $add('2026-12-03', '07:30', '09:00', 'XII', 'KIMIA', ['XII B']);

            $add('2026-12-03', '09:30', '11:00', 'X', 'PENDIDIKAN AGAMA');
            $add('2026-12-03', '09:30', '11:00', 'XI', 'BAHASA JAWA');

            // =========================================
            // JUMAT, 4 DESEMBER 2026
            // =========================================

            $add('2026-12-04', '07:30', '09:00', 'X', 'GEOGRAFI');
            $add('2026-12-04', '09:30', '11:00', 'X', 'BAHASA JAWA');

            // =========================================
            // SIMPAN KE DATABASE
            // =========================================

            foreach ($rows as $row) {
                $classId = $classes[$row['class']];

                $subject = $subjectId(
                    $row['subject'],
                    $row['grade']
                );

                $date = Carbon::parse($row['date']);

                DB::table('exam_timetables')->updateOrInsert(
                    [
                        'class_room_id' => $classId,
                        'exam_date' => $row['date'],
                        'start_time' => $row['start'] . ':00',
                        'end_time' => $row['end'] . ':00',
                    ],
                    [
                        'subject_id' => $subject,
                        'day_name' => $date->locale('id')->dayName,
                        'source' => 'ASAS Gasal 2026/2027',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });
    }
}
