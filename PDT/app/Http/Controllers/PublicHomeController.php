<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Book;
use App\Models\CourseSubject;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class PublicHomeController extends Controller
{
    public function index(Request $request)
    {
        $settings = SystemSetting::allSettings();
        $schoolName = $settings['school_name'] ?? 'PDT New Generation School';
        $schoolNameEn = $settings['school_name_en'] ?? 'PDT New Generation School';
        $schoolPhone = $settings['school_phone'] ?? null;
        $schoolEmail = $settings['school_email'] ?? null;
        $schoolAddress = $settings['school_address'] ?? null;
        $schoolFacebook = $settings['school_facebook'] ?? null;

        $studentCount = Student::where('status', 'active')->count();
        $bookCount = Book::where('is_broken_link', false)->count();

        $stats = [
            'students' => $studentCount,
            'students_formatted' => self::formatStat($studentCount),
            'teachers' => Teacher::count(),
            'classes' => SchoolClass::count(),
            'books' => $bookCount,
            'books_formatted' => self::formatStat($bookCount),
        ];

        $recentAnnouncements = Announcement::where(function ($q) {
            $q->where('is_active', true)->orWhereNull('is_active');
        })->latest('id')->take(6)->get()->map(function ($a) {
            return [
                'id' => $a->id,
                'title' => $a->title,
                'content' => $a->content,
                'category' => $a->category,
                'target_audience' => $a->target_audience,
                'time' => $a->created_at ? $a->created_at->diffForHumans() : 'ថ្មីៗ',
                'link' => '/announcements',
            ];
        });

        $featuredBooks = Book::where('is_broken_link', false)
            ->where('allow_download', true)
            ->whereNotNull('cover_image')
            ->where('cover_image', '!=', '')
            ->where('cover_image', 'not like', '%REPLACE_WITH%')
            ->where('title', 'not like', '%PENDING%')
            ->latest('id')
            ->take(10)
            ->get()
            ->filter(function ($b) {
                $cover = trim($b->cover_image ?? '');
                if ($cover === '') {
                    return false;
                }
                if (str_contains(strtoupper($cover), 'PENDING') || str_contains(strtoupper($cover), 'REPLACE_WITH')) {
                    return false;
                }
                return true;
            })
            ->map(function ($b) {
                return [
                    'id' => $b->id,
                    'title' => $b->title,
                    'author' => $b->author,
                    'grade' => $b->grade,
                    'cover_image' => $b->cover_image,
                    'views_count' => $b->views_count,
                    'link' => '/library',
                ];
            });

        $featuredSubjects = CourseSubject::whereNotNull('name')
            ->where('name', '!=', '')
            ->latest('id')
            ->take(6)
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'code' => $s->code,
                    'name' => $s->name,
                    'description' => $s->description,
                    'grade_level' => $s->grade_level,
                    'credit_hours' => $s->credit_hours,
                    'subject_type' => $s->subject_type,
                    'max_score' => $s->max_score,
                    'link' => '/course-subjects',
                ];
            });

        $data = [
            'school_name' => $schoolName,
            'school_name_en' => $schoolNameEn,
            'school_phone' => $schoolPhone,
            'school_email' => $schoolEmail,
            'school_address' => $schoolAddress,
            'school_facebook' => $schoolFacebook,
            'stats' => $stats,
            'recent_announcements' => $recentAnnouncements,
            'featured_books' => $featuredBooks,
            'featured_subjects' => $featuredSubjects,
            'current_year' => 2026,
        ];

        $cacheHeader = app()->environment('local')
            ? 'no-store, no-cache, must-revalidate'
            : 'public, max-age=300, s-maxage=300';

        return response()->view('public.home', $data)
            ->header('Cache-Control', $cacheHeader)
            ->header('X-Robots-Tag', 'index, follow');
    }

    /**
     * Round down a real count and append a milestone "+" sign.
     *
     * Rules:
     *  - count >= 1000: round down to nearest 100  (e.g. 1245 -> "1,200+")
     *  - count >= 100 : round down to nearest 50   (e.g. 144  -> "100+")
     *  - count >= 10  : round down to nearest 10   (e.g. 90   -> "90+")
     *  - count <  10  : exact number, no "+"       (e.g. 8    -> "8")
     */
    protected static function formatStat(int $count): string
    {
        if ($count < 10) {
            return (string) $count;
        }
        if ($count < 100) {
            return number_format(floor($count / 10) * 10) . '+';
        }
        if ($count < 1000) {
            return number_format(floor($count / 50) * 50) . '+';
        }
        return number_format(floor($count / 100) * 100) . '+';
    }
}
