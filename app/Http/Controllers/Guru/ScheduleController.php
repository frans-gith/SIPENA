<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\ExamRoom;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ScheduleController extends Controller
{
    /**
     * Mengambil data guru yang sedang login.
     */
    private function getTeacher()
    {
        return Teacher::where('user_id', Auth::id())->first();
    }

    /**
     * Memastikan jadwal merupakan milik guru yang login.
     */
    private function findTeacherSchedule($id, $teacher)
    {
        return ExamSchedule::with(['exam.subject', 'classRoom', 'examRoom'])
            ->where('id', $id)
            ->whereHas('exam', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->firstOrFail();
    }

    /**
     * Menampilkan daftar jadwal ujian.
     */
    public function index()
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedules = ExamSchedule::with([
                'exam.subject',
                'classRoom',
                'examRoom',
            ])
            ->whereHas('exam', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->orderBy('exam_date', 'desc')
            ->orderBy('start_time')
            ->paginate(10);

        return view('guru.schedules.index', compact('schedules'));
    }

    /**
     * Menampilkan form pembuatan jadwal.
     */
    public function create()
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $exams = Exam::with('subject')
            ->where('teacher_id', $teacher->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $classes = ClassRoom::with('academicYear')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        $examRooms = DB::table('exam_rooms')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('guru.schedules.create', compact(
            'exams',
            'classes',
            'examRooms'
        ));
    }

    /**
     * Menyimpan jadwal ujian.
     */
    public function store(Request $request)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $validated = $request->validate([
            'exam_id' => 'required|integer|exists:exams,id',
            'class_room_id' => 'required|integer|exists:class_rooms,id',
            'exam_room_id' => 'nullable|integer|exists:exam_rooms,id',
            'exam_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'token' => 'nullable|alpha_num|max:20',
            'token_required' => 'required|boolean',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
            'notes' => 'nullable|string|max:2000',
        ], [
            'exam_id.required' => 'Paket ujian wajib dipilih.',
            'class_room_id.required' => 'Kelas wajib dipilih.',
            'exam_date.required' => 'Tanggal ujian wajib diisi.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'token.alpha_num' => 'Token hanya boleh berisi huruf dan angka.',
        ]);

        $exam = Exam::where('id', $validated['exam_id'])
            ->where('teacher_id', $teacher->id)
            ->first();

        if (!$exam) {
            return back()
                ->withInput()
                ->withErrors(['exam_id' => 'Paket ujian tidak ditemukan atau bukan milik Anda.']);
        }

        $classRoom = ClassRoom::findOrFail($validated['class_room_id']);

        if ((int) $classRoom->academic_year_id !== (int) $exam->academic_year_id) {
            return back()
                ->withInput()
                ->withErrors([
                    'class_room_id' => 'Kelas harus berasal dari tahun ajaran yang sama dengan paket ujian.',
                ]);
        }

        if (!empty($validated['exam_room_id'])) {
            $roomExists = DB::table('exam_rooms')
                ->where('id', $validated['exam_room_id'])
                ->where('is_active', 1)
                ->exists();

            if (!$roomExists) {
                return back()
                    ->withInput()
                    ->withErrors(['exam_room_id' => 'Ruang ujian tidak tersedia.']);
            }
        }

        $tokenRequired = (bool) $validated['token_required'];
        $token = $validated['token'] ?? null;

        if ($tokenRequired && !$token) {
            $token = Str::upper(Str::random(6));
        }

        ExamSchedule::create([
            'exam_id' => $exam->id,
            'class_room_id' => $classRoom->id,
            'exam_room_id' => $validated['exam_room_id'] ?? null,
            'exam_date' => $validated['exam_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'token' => $tokenRequired ? $token : null,
            'token_required' => $tokenRequired,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('guru.schedules.index')
            ->with('success', 'Jadwal ujian berhasil dibuat.');
    }

    /**
     * Menampilkan form edit jadwal.
     */
    public function edit($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherSchedule($id, $teacher);

        $exams = Exam::with('subject')
            ->where('teacher_id', $teacher->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $classes = ClassRoom::with('academicYear')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        $examRooms = DB::table('exam_rooms')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('guru.schedules.edit', compact(
            'schedule',
            'exams',
            'classes',
            'examRooms'
        ));
    }

    /**
     * Memperbarui jadwal ujian.
     */
    public function update(Request $request, $id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherSchedule($id, $teacher);

        $validated = $request->validate([
            'exam_id' => 'required|integer|exists:exams,id',
            'class_room_id' => 'required|integer|exists:class_rooms,id',
            'exam_room_id' => 'nullable|integer|exists:exam_rooms,id',
            'exam_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'token' => 'nullable|alpha_num|max:20',
            'token_required' => 'required|boolean',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
            'notes' => 'nullable|string|max:2000',
        ], [
            'exam_id.required' => 'Paket ujian wajib dipilih.',
            'class_room_id.required' => 'Kelas wajib dipilih.',
            'exam_date.required' => 'Tanggal ujian wajib diisi.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'token.alpha_num' => 'Token hanya boleh berisi huruf dan angka.',
        ]);

        $exam = Exam::where('id', $validated['exam_id'])
            ->where('teacher_id', $teacher->id)
            ->first();

        if (!$exam) {
            return back()
                ->withInput()
                ->withErrors(['exam_id' => 'Paket ujian tidak ditemukan atau bukan milik Anda.']);
        }

        $classRoom = ClassRoom::findOrFail($validated['class_room_id']);

        if ((int) $classRoom->academic_year_id !== (int) $exam->academic_year_id) {
            return back()
                ->withInput()
                ->withErrors([
                    'class_room_id' => 'Kelas harus berasal dari tahun ajaran yang sama dengan paket ujian.',
                ]);
        }

        if (!empty($validated['exam_room_id'])) {
            $roomExists = DB::table('exam_rooms')
                ->where('id', $validated['exam_room_id'])
                ->where('is_active', 1)
                ->exists();

            if (!$roomExists) {
                return back()
                    ->withInput()
                    ->withErrors(['exam_room_id' => 'Ruang ujian tidak tersedia.']);
            }
        }

        $tokenRequired = (bool) $validated['token_required'];
        $token = $validated['token'] ?? null;

        if ($tokenRequired && !$token) {
            $token = $schedule->token ?: Str::upper(Str::random(6));
        }

        $schedule->update([
            'exam_id' => $exam->id,
            'class_room_id' => $classRoom->id,
            'exam_room_id' => $validated['exam_room_id'] ?? null,
            'exam_date' => $validated['exam_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'token' => $tokenRequired ? $token : null,
            'token_required' => $tokenRequired,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('guru.schedules.index')
            ->with('success', 'Jadwal ujian berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal ujian.
     */
    public function destroy($id)
    {
        $teacher = $this->getTeacher();

        if (!$teacher) {
            return redirect()->route('guru.dashboard')
                ->with('error', 'Data guru tidak ditemukan.');
        }

        $schedule = $this->findTeacherSchedule($id, $teacher);
        $schedule->delete();

        return redirect()->route('guru.schedules.index')
            ->with('success', 'Jadwal ujian berhasil dihapus.');
    }
}