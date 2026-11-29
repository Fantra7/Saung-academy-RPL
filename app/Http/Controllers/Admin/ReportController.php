<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\SessionNote;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reportData = $this->buildReportData($request);

        return view('admin.reports.index', $reportData);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $filename = 'rekap-kehadiran-saung-academy-' . $data['startDate'] . '-sd-' . $data['endDate'] . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar karakter & kolom terbaca rapi di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['LAPORAN REKAPITULASI KEHADIRAN & CAPAIAN SISWA - SAUNG ACADEMY']);
            fputcsv($handle, [
                'Periode: ' . Carbon::parse($data['startDate'])->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($data['endDate'])->translatedFormat('d M Y'),
                'Filter Kelas: ' . ($data['selectedCourse']?->name ?? 'Semua Kelas'),
            ]);
            fputcsv($handle, []);

            // Bagian 1: Rekap Per Kelas
            fputcsv($handle, ['A. REKAPITULASI PER KELAS']);
            fputcsv($handle, [
                'Nama Kelas',
                'Mata Pelajaran',
                'Mentor',
                'Siswa Aktif',
                'Jumlah Sesi',
                'Total Hadir',
                'Terlambat',
                'Izin',
                'Persentase Kehadiran (%)',
                'Rata-rata Skor',
                'Catatan Remedial',
            ]);

            foreach ($data['classSummaries'] as $row) {
                fputcsv($handle, [
                    $row->course_name,
                    $row->subject_name,
                    $row->mentor_name,
                    $row->active_students,
                    $row->sessions_count,
                    $row->present_count,
                    $row->late_count,
                    $row->excused_count,
                    $row->attendance_rate . '%',
                    $row->average_score !== null ? $row->average_score : '-',
                    $row->remedial_count,
                ]);
            }

            fputcsv($handle, []);

            // Bagian 2: Rekap Per Siswa
            fputcsv($handle, ['B. REKAPITULASI PER SISWA']);
            fputcsv($handle, [
                'NIS',
                'Nama Lengkap Siswa',
                'Jenjang / Kelas',
                'Total Pertemuan Kelas',
                'Hadir Tepat Waktu',
                'Terlambat',
                'Izin',
                'Persentase Kehadiran (%)',
                'Rata-rata Skor Pemahaman',
                'Jumlah Rekomendasi Remedial',
            ]);

            foreach ($data['studentSummaries'] as $student) {
                fputcsv($handle, [
                    $student->nis,
                    $student->full_name,
                    trim($student->education_level . ' ' . ($student->grade ? 'Kelas ' . $student->grade : '')),
                    $student->total_sessions,
                    $student->present_count,
                    $student->late_count,
                    $student->excused_count,
                    $student->attendance_rate . '%',
                    $student->average_score !== null ? $student->average_score : '-',
                    $student->remedial_count,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildReportData(Request $request): array
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $courseId = $request->integer('course_id') ?: null;

        $courses = Course::query()
            ->with([
                'subject',
                'mentor',
                'enrollments' => fn ($q) => $q->where('status', 'active'),
            ])
            ->orderBy('name')
            ->get();

        $selectedCourse = $courseId ? $courses->firstWhere('id', $courseId) : null;

        $sessionsQuery = ClassSession::query()
            ->with(['course.subject', 'course.mentor'])
            ->whereDate('session_date', '>=', $startDate)
            ->whereDate('session_date', '<=', $endDate);

        if ($courseId) {
            $sessionsQuery->where('course_id', $courseId);
        }

        $sessions = $sessionsQuery->orderBy('session_date')->get();
        $sessionIds = $sessions->pluck('id');

        $attendances = Attendance::query()
            ->whereIn('class_session_id', $sessionIds)
            ->get();

        $notes = SessionNote::query()
            ->whereIn('class_session_id', $sessionIds)
            ->get();

        // Ringkasan Statistik Utama
        $totalSessions = $sessions->count();
        $totalPresentAndLate = $attendances->whereIn('status', ['present', 'late'])->count();
        $totalLate = $attendances->where('status', 'late')->count();
        $studentsNeedRemedial = $notes->where('need_remedial', true)->pluck('student_id')->unique()->count();
        $overallAverageScore = $notes->count() > 0 ? round($notes->avg('skor_pemahaman'), 1) : null;

        // Rekap Per Kelas
        $filteredCourses = $courseId ? $courses->where('id', $courseId) : $courses;
        $classSummaries = $filteredCourses->map(function (Course $course) use ($sessions, $attendances, $notes) {
            $courseSessions = $sessions->where('course_id', $course->id);
            $courseSessionIds = $courseSessions->pluck('id');

            $courseAttendances = $attendances->whereIn('class_session_id', $courseSessionIds);
            $courseNotes = $notes->whereIn('class_session_id', $courseSessionIds);

            $activeStudents = $course->enrollments->count();
            $sessionsCount = $courseSessions->count();
            $presentCount = $courseAttendances->where('status', 'present')->count();
            $lateCount = $courseAttendances->where('status', 'late')->count();
            $excusedCount = $courseAttendances->where('status', 'excused')->count();

            $expectedSlots = $activeStudents * $sessionsCount;
            $attendedTotal = $presentCount + $lateCount;
            $attendanceRate = $expectedSlots > 0
                ? min(100, round(($attendedTotal / $expectedSlots) * 100, 1))
                : 0;

            return (object) [
                'course_id' => $course->id,
                'course_name' => $course->name,
                'subject_name' => $course->subject?->name ?? '-',
                'mentor_name' => $course->mentor?->full_name ?? '-',
                'active_students' => $activeStudents,
                'sessions_count' => $sessionsCount,
                'present_count' => $presentCount,
                'late_count' => $lateCount,
                'excused_count' => $excusedCount,
                'attendance_rate' => $attendanceRate,
                'average_score' => $courseNotes->count() > 0 ? round($courseNotes->avg('skor_pemahaman'), 1) : null,
                'remedial_count' => $courseNotes->where('need_remedial', true)->count(),
            ];
        })->values();

        // Rekap Per Siswa
        $studentsQuery = Student::query()
            ->with(['enrollments' => fn ($q) => $q->where('status', 'active')])
            ->orderBy('full_name');

        if ($courseId) {
            $studentsQuery->whereHas('enrollments', fn ($q) => $q->where('course_id', $courseId)->where('status', 'active'));
        }

        $studentSummaries = $studentsQuery->get()->map(function (Student $student) use ($sessions, $attendances, $notes) {
            $enrolledCourseIds = $student->enrollments->pluck('course_id');
            $studentCourseSessionsCount = $sessions->whereIn('course_id', $enrolledCourseIds)->count();

            $studentAttendances = $attendances->where('student_id', $student->id);
            $studentNotes = $notes->where('student_id', $student->id);

            $presentCount = $studentAttendances->where('status', 'present')->count();
            $lateCount = $studentAttendances->where('status', 'late')->count();
            $excusedCount = $studentAttendances->where('status', 'excused')->count();
            $attendedTotal = $presentCount + $lateCount;

            $denominator = max($studentCourseSessionsCount, $attendedTotal + $excusedCount);
            $attendanceRate = $denominator > 0
                ? min(100, round(($attendedTotal / $denominator) * 100, 1))
                : 0;

            return (object) [
                'id' => $student->id,
                'nis' => $student->nis,
                'full_name' => $student->full_name,
                'education_level' => $student->education_level,
                'grade' => $student->grade,
                'total_sessions' => $denominator,
                'present_count' => $presentCount,
                'late_count' => $lateCount,
                'excused_count' => $excusedCount,
                'attendance_rate' => $attendanceRate,
                'average_score' => $studentNotes->count() > 0 ? round($studentNotes->avg('skor_pemahaman'), 1) : null,
                'remedial_count' => $studentNotes->where('need_remedial', true)->count(),
            ];
        })->values();

        return compact(
            'courses',
            'selectedCourse',
            'startDate',
            'endDate',
            'courseId',
            'totalSessions',
            'totalPresentAndLate',
            'totalLate',
            'studentsNeedRemedial',
            'overallAverageScore',
            'classSummaries',
            'studentSummaries',
        );
    }
}