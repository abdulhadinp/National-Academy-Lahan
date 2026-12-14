<?php

namespace App\Http\Controllers;

use App\Data\SchoolData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicController extends Controller
{
    public function home()
    {
        $allAchievers = SchoolData::achievers();
        $featuredAchievers = $allAchievers
            ->where('featured_on_home', true)
            ->sortByDesc('id')
            ->values();

        $totalAchievers = $allAchievers->count();
        $tickerNotices = SchoolData::notices()
            ->where('pinned_to_ticker', true)
            ->sortByDesc('id')
            ->values();

        return view('public.home', [
            'featuredAchievers' => $featuredAchievers,
            'totalAchievers' => $totalAchievers,
            'tickerNotices' => $tickerNotices,
            'levels' => config('school.academic_levels'),
        ]);
    }

    public function about()
    {
        return view('public.about', [
            'milestones' => config('school.milestones'),
            'leadership' => config('school.leadership'),
        ]);
    }

    public function academics(Request $request)
    {
        $tabs = config('school.academic_tabs');
        $activeTabId = $request->query('tab', $tabs[0]['id']);
        $currentTab = collect($tabs)->firstWhere('id', $activeTabId) ?? $tabs[0];

        return view('public.academics', [
            'tabs' => $tabs,
            'currentTab' => $currentTab,
            'classSubjects' => SchoolData::classSubjects(),
        ]);
    }

    public function wallOfFame(Request $request)
    {
        $category = $request->query('category', 'All');
        $q = trim((string) $request->query('q', ''));

        $allAchievers = SchoolData::achievers()->sortByDesc('id');
        $filtered = $allAchievers;

        if ($category !== 'All' && in_array($category, config('school.achiever_categories'), true)) {
            $filtered = $filtered->where('category', $category);
        }

        if ($q !== '') {
            $needle = mb_strtolower($q);
            $filtered = $filtered->filter(function ($item) use ($needle) {
                return str_contains(mb_strtolower($item->name), $needle)
                    || str_contains(mb_strtolower($item->achievement_title), $needle)
                    || str_contains(mb_strtolower($item->institution), $needle)
                    || str_contains(mb_strtolower($item->batch_year), $needle);
            });
        }

        return view('public.wall-of-fame', [
            'achievers' => $filtered->values(),
            'totalCount' => $allAchievers->count(),
            'featuredCount' => $allAchievers->where('featured_on_home', true)->count(),
            'selectedCategory' => $category,
            'searchQuery' => $q,
            'categories' => array_merge(['All'], config('school.achiever_categories')),
        ]);
    }

    public function facilities()
    {
        $busRoutes = SchoolData::busRoutes()->sortBy('sort_order')->values();

        return view('public.facilities', [
            'busRoutes' => $busRoutes,
        ]);
    }

    public function notices(Request $request)
    {
        $noticeCategory = $request->query('notice_category', 'All');
        $galleryCategory = $request->query('gallery_category', 'All');

        $notices = SchoolData::notices()->sortByDesc('id');
        if ($noticeCategory !== 'All' && in_array($noticeCategory, config('school.notice_categories'), true)) {
            $notices = $notices->where('category', $noticeCategory);
        }

        $photos = SchoolData::galleryPhotos()->sortBy('sort_order');
        $galleryCategories = ['Campus', 'Laboratories', 'Academic Life', 'Events'];
        if ($galleryCategory !== 'All' && in_array($galleryCategory, $galleryCategories, true)) {
            $photos = $photos->where('category', $galleryCategory);
        }

        return view('public.notices', [
            'notices' => $notices->values(),
            'latestNotices' => SchoolData::notices()->sortByDesc('id')->take(2)->values(),
            'seeStudents' => SchoolData::seePassedStudents(),
            'plusTwoStudents' => SchoolData::plusTwoPassedStudents(),
            'photos' => $photos->values(),
            'noticeFilter' => $noticeCategory,
            'galleryFilter' => $galleryCategory,
            'noticeCategories' => array_merge(['All'], config('school.notice_categories')),
            'galleryCategories' => array_merge(['All'], $galleryCategories),
        ]);
    }

    public function calendar()
    {
        return view('public.calendar', [
            'events' => SchoolData::calendarEvents(),
        ]);
    }

    public function downloadNotice(int|string $notice)
    {
        $noticeItem = SchoolData::notices()->firstWhere('id', (int) $notice);
        if (!$noticeItem) {
            abort(404);
        }

        $info = config('school.info');
        $content = implode("\n", [
            strtoupper($info['name']),
            $info['address'],
            "Phone: {$info['phone_primary']} | Email: {$info['email']}",
            str_repeat('-', 60),
            'OFFICIAL NOTICE · ' . strtoupper($noticeItem->category),
            "Published: {$noticeItem->published_date_bs} ({$noticeItem->published_date_ad})",
            '',
            $noticeItem->title,
            '',
            $noticeItem->body,
            '',
            "Office of the Principal, {$info['name']}",
        ]);

        $filename = preg_replace('/\.pdf$/i', '', $noticeItem->attachment_label) . '.txt';

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:32', function ($attribute, $value, $fail) {
                if (strlen(preg_replace('/\D/', '', $value)) < 7) {
                    $fail('Please enter a valid contact phone or mobile number.');
                }
            }],
            'email' => ['nullable', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $ref = 'INQ-' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

        return redirect()
            ->route('contact')
            ->with('inquiry_ref', $ref)
            ->with('toast_success', 'Your message has been received by our Lahan office.');
    }

    public function apply(Request $request)
    {
        $busRoutes = SchoolData::busRoutes()->sortBy('sort_order')->values();
        $prefillGrade = $request->query('grade', 'Class 11 (+2)');
        if (!in_array($prefillGrade, config('school.grades'), true)) {
            $prefillGrade = 'Class 11 (+2)';
        }
        $prefillStream = $request->query('stream', 'Science');
        if (!in_array($prefillStream, ['Science', 'Management', 'Humanities', ''], true)) {
            $prefillStream = 'Science';
        }

        return view('public.apply', [
            'grades' => config('school.grades'),
            'busRoutes' => $busRoutes,
            'prefillGrade' => $prefillGrade,
            'prefillStream' => $prefillStream,
        ]);
    }

    public function submitApplication(Request $request)
    {
        $grades = config('school.grades');
        $applyingGrade = (string) $request->input('applying_grade');
        $isPlusTwo = str_contains($applyingGrade, 'Class 11') || str_contains($applyingGrade, 'Class 12');
        $isEntryNursery = $applyingGrade === 'Nursery';

        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'dob_bs' => ['nullable', 'string', 'max:32'],
            'dob_ad' => ['nullable', 'string', 'max:32'],
            'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'applying_grade' => ['required', Rule::in($grades)],
            'stream' => [$isPlusTwo ? 'required' : 'nullable', Rule::in(['Science', 'Management', 'Humanities', ''])],
            'previous_school' => [$isEntryNursery ? 'nullable' : 'required', 'string', 'max:255'],
            'last_score' => [$isEntryNursery ? 'nullable' : 'required', 'string', 'max:80'],
            'guardian_name' => ['required', 'string', 'max:150'],
            'guardian_relation' => ['required', Rule::in(['Father', 'Mother', 'Local Guardian'])],
            'mobile' => ['required', 'string', 'max:32', function ($attribute, $value, $fail) {
                if (strlen(preg_replace('/\D/', '', $value)) < 10) {
                    $fail('Please enter a valid 10-digit Nepali mobile number (e.g., 98XXXXXXXX).');
                }
            }],
            'address_ward' => ['required', 'string', 'max:255'],
            'bus_required' => ['nullable', 'boolean'],
            'bus_route' => ['nullable', 'string', 'max:255'],
        ]);

        if (empty(trim((string) ($validated['dob_bs'] ?? ''))) && empty(trim((string) ($validated['dob_ad'] ?? '')))) {
            return back()
                ->withErrors(['dob_bs' => 'Please provide the student’s date of birth (BS or AD).'])
                ->withInput();
        }

        $referenceId = 'NA-2082-' . random_int(1050, 9999);
        $busRequired = $request->boolean('bus_required');

        $application = (object) [
            'reference_id' => $referenceId,
            'submitted_at_label' => now()->format('Y-m-d · h:i A'),
            'status' => 'Pending',
            'student_name' => trim($validated['student_name']),
            'dob_bs' => trim((string) (($validated['dob_bs'] ?? null) ?: 'N/A')),
            'dob_ad' => trim((string) (($validated['dob_ad'] ?? null) ?: 'N/A')),
            'gender' => $validated['gender'],
            'photo_path' => null,
            'photo_url' => null,
            'applying_grade' => $validated['applying_grade'],
            'stream' => $isPlusTwo ? (string) ($validated['stream'] ?? '') : '',
            'previous_school' => trim((string) (($validated['previous_school'] ?? null) ?: 'First-Time Enrollment')),
            'last_score' => trim((string) (($validated['last_score'] ?? null) ?: 'N/A')),
            'guardian_name' => trim($validated['guardian_name']),
            'guardian_relation' => $validated['guardian_relation'],
            'mobile' => trim($validated['mobile']),
            'address_ward' => trim($validated['address_ward']),
            'bus_required' => $busRequired,
            'bus_route' => $busRequired ? trim((string) ($validated['bus_route'] ?? '')) : '',
        ];

        session(["application_{$referenceId}" => $application]);

        return redirect()
            ->route('apply.confirmation', $application->reference_id)
            ->with('toast_success', "Application {$application->reference_id} submitted successfully.");
    }

    public function applicationConfirmation(string $referenceId)
    {
        $application = session("application_{$referenceId}");
        if (!$application) {
            abort(404);
        }

        return view('public.application-confirmation', [
            'application' => $application,
        ]);
    }
}
