<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Signup;
use App\Models\BusinessOwnerAccount;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        // Get current user's signup_id from session
        $signupId = session('signup_id');

        $consumerCount      = Signup::where('role', 'consumer')->count();
        $businessOwnerCount = BusinessOwnerAccount::count();

        $businessTypeCounts = BusinessOwnerAccount::select('business_line', DB::raw('count(*) as count'))
            ->groupBy('business_line')
            ->pluck('count', 'business_line');

        // Filters
        $selectedYear  = (int) ($request->query('year') ?? now()->year);
        $selectedMonth = $this->normalizeMonth($request->query('month')); // null | 1..12

        // Event Count (by year + optional month) using date range (timezone-safe) - FILTERED BY signup_id
        if (!is_null($selectedMonth)) {
            $start = Carbon::create($selectedYear, $selectedMonth, 1)->startOfDay();
            $end   = (clone $start)->endOfMonth()->endOfDay();
        } else {
            $start = Carbon::create($selectedYear, 1, 1)->startOfDay();
            $end   = Carbon::create($selectedYear, 12, 31)->endOfDay();
        }

        $eventCount = (int) \App\Models\Event::where('signup_id', $signupId)
            ->whereBetween('created_at', [
                $start->toDateTimeString(), $end->toDateTimeString()
            ])->count();

        // For now, set attendee count to 0 since Response model is removed
        $attendeeCount = 0;

        // Line chart monthly data by year - FILTERED BY signup_id
        $monthlyEvents = \App\Models\Event::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('signup_id', $signupId)
            ->whereYear('created_at', $selectedYear)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $eventMonthlyData = collect(range(1, 12))->mapWithKeys(fn($m) => [$m => (int) ($monthlyEvents[$m] ?? 0)]);

        // Year dropdown options - FILTERED BY signup_id
        $availableYears = \App\Models\Event::selectRaw('YEAR(created_at) as year')
            ->where('signup_id', $signupId)
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $activeMonthLabel = $this->monthLabel($selectedMonth);

        return view('negosyo.dashboard', compact(
            'consumerCount',
            'businessOwnerCount',
            'businessTypeCounts',
            'eventCount',
            'attendeeCount',
            'eventMonthlyData',
            'selectedYear',
            'availableYears',
            'selectedMonth',
            'activeMonthLabel'
        ));
    }

    // GET /negosyo/events/filter?month=08&year=2025
    public function filterEvents(Request $request)
    {
        $signupId = session('signup_id');
        $year  = (int) ($request->query('year') ?? now()->year);
        $month = $this->normalizeMonth($request->query('month')); // null | 1..12

        if (!is_null($month)) {
            $start = Carbon::create($year, $month, 1)->startOfDay();
            $end   = (clone $start)->endOfMonth()->endOfDay();
        } else {
            $start = Carbon::create($year, 1, 1)->startOfDay();
            $end   = Carbon::create($year, 12, 31)->endOfDay();
        }

        $count = \App\Models\Event::where('signup_id', $signupId)
            ->whereBetween('created_at', [
                $start->toDateTimeString(), $end->toDateTimeString()
            ])->count();

        return response()->json([
            'count'      => (int) $count,
            'year'       => $year,
            'month'      => is_null($month) ? null : str_pad((string) $month, 2, '0', STR_PAD_LEFT),
            'monthLabel' => $this->monthLabel($month),
        ]);
    }

    // GET /negosyo/attendees/filter?title=...
    public function filterAttendees(Request $request)
    {
        // For now, return 0 since Response model is removed
        return response()->json(['count' => 0]);
    }

    private function normalizeMonth($m): ?int
    {
        if (is_null($m)) return null;
        $s = strtolower(trim((string) $m));
        if ($s === '' || $s === 'all') return null;
        $val = (int) ltrim($s, '0');
        if ($val < 1 || $val > 12) return null;
        return $val;
    }

    private function monthLabel(?int $m): string
    {
        $map = [
            1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
            7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'
        ];
        return is_null($m) ? 'All months' : $map[$m];
    }
}
