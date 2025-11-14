<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EventTabulationExport;

class EventController extends Controller
{
  private function currentSignupId(): ?int
  {
    return session('signup_id') ?? (auth()->user()->signup_id ?? null);
  }

  // Removed Google Form linkage; events now stand alone

  public function index(Request $request)
  {
    $signupId = $this->currentSignupId();
    $rows = (int) $request->input('rows', 6);
    $q = trim((string) $request->input('q', ''));

    if (!$signupId) {
      $events = Event::whereRaw('1=0')->paginate($rows)->withQueryString();
      return view('negosyo.events', compact('events', 'q', 'rows'))
        ->with('error', 'Please attach/select a Negosyo Center first (missing signup_id).');
    }

    $events = Event::where('signup_id', $signupId)
      ->when($q, function ($query) use ($q) {
        $query->where(function ($s) use ($q) {
          $s->where('title', 'like', "%{$q}%")
            ->orWhere('description', 'like', "%{$q}%")
            ->orWhere('event_code', 'like', "%{$q}%")
            ->orWhere('status', 'like', "%{$q}%")
            ->orWhere('remark', 'like', "%{$q}%");
        });
      })
      ->newFirst()
      ->paginate($rows)
      ->withQueryString();

    return view('negosyo.events', compact('events', 'q', 'rows'));
  }

  public function create()
  {
    $signupId = $this->currentSignupId();
    if (!$signupId) {
      return redirect()->route('negosyo.events.index')
        ->with('error', 'Please attach/select a Negosyo Center first (missing signup_id) before creating an event.');
    }

    $certs = \App\Models\Certificate::where('signup_id', $signupId)->get();
    return view('negosyo.events_create', compact('certs'));
  }

  public function store(Request $request)
  {
    $signupId = $this->currentSignupId();
    if (!$signupId) {
      return back()->withInput()->withErrors(['signup_id' => 'Missing Negosyo Center (signup_id).']);
    }

    // Support Dates TBD on create as well
    $datesTbd = (bool) $request->boolean('dates_tbd');
    $incomingRemark = (string) $request->input('remark', 'None');

    $rules = [
      'title'            => ['required', 'string', 'max:255'],
      'category'         => ['nullable', 'string', 'max:150'],
      'mode'             => ['required', 'in:On-site,Online,Hybrid'],
      'venue'            => ['required_if:mode,On-site', 'nullable', 'string', 'max:255'],
      'meeting_link'     => ['required_if:mode,Online', 'nullable', 'url', 'max:255'],
      'resource_speaker' => ['nullable', 'string', 'max:255'],
      'target_audience'  => ['nullable', 'string', 'max:255'],
      'budget'           => ['nullable', 'numeric'],
      'funding_source'   => ['nullable', 'string', 'max:150'],
      'description'      => ['nullable', 'string'],
      'certificate_id'   => ['nullable', 'integer'],
      'remark'           => ['nullable', 'in:None,Postponed,Canceled'],
      'remark_reason'    => ['nullable', 'string'],
    ];

    if ($datesTbd || $incomingRemark === 'Postponed') {
      $rules['start_at'] = ['nullable', 'date'];
      $rules['end_at']   = ['nullable', 'date'];
    } else {
      $rules['start_at'] = ['required', 'date'];
      $rules['end_at']   = ['required', 'date', 'after_or_equal:start_at'];
    }

    $data = $request->validate($rules);

    if (($data['mode'] ?? 'On-site') !== 'Online') {
      $data['meeting_link'] = $data['meeting_link'] ?? '';
    }

    $event = new Event();
    $event->signup_id        = $signupId;
    $event->title            = $data['title'];
    $event->category         = $data['category'] ?? null;
    $event->mode             = $data['mode'];
    $event->venue            = $data['venue'] ?? null;
    $event->meeting_link     = $data['meeting_link'] ?? null;
    $event->resource_speaker = $data['resource_speaker'] ?? null;
    $event->target_audience  = $data['target_audience'] ?? null;
    $event->budget           = $data['budget'] ?? null;
    $event->funding_source   = $data['funding_source'] ?? null;
    $event->description      = $data['description'] ?? null;
    $event->certificate_id   = $data['certificate_id'] ?? null;

    // Dates
    if ($datesTbd || $incomingRemark === 'Postponed') {
      $event->start_at = null;
      $event->end_at   = null;
    } else {
      $event->start_at = Carbon::parse($data['start_at']);
      $event->end_at   = Carbon::parse($data['end_at']);
    }

    // Status
    $event->status = $this->computeStatusSafe($event->start_at, $event->end_at);

    // Codes & remarks
    $event->event_code    = strtoupper(Str::random(8));
    $event->remark        = $data['remark'] ?? 'None';
    $event->remark_reason = $event->remark === 'None' ? null : ($data['remark_reason'] ?? null);
    $event->remark_set_at = $event->remark === 'None' ? null : now();

    $event->save();

    return redirect()->route('negosyo.events.index')
      ->with('success', 'Event successfully created!');
  }

  public function show($id)
  {
    $event = Event::findOrFail($id);
    return view('negosyo.events_show', compact('event'));
  }

  public function edit($id)
  {
    $event = Event::findOrFail($id);
    return view('negosyo.events_edit', compact('event'));
  }

  public function update(Request $request, $id)
  {
    $event = Event::findOrFail($id);

    $datesTbd = (bool) $request->boolean('dates_tbd');
    $incomingRemark = (string) $request->input('remark', $event->remark ?? 'None');

    $rules = [
      'title'            => ['required', 'string', 'max:255'],
      'category'         => ['nullable', 'string', 'max:150'],
      'mode'             => ['required', 'in:On-site,Online,Hybrid'],
      'venue'            => ['required_if:mode,On-site', 'nullable', 'string', 'max:255'],
      'meeting_link'     => ['required_if:mode,Online', 'nullable', 'url', 'max:255'],
      'resource_speaker' => ['nullable', 'string', 'max:255'],
      'target_audience'  => ['nullable', 'string', 'max:255'],
      'budget'           => ['nullable', 'numeric'],
      'funding_source'   => ['nullable', 'string', 'max:150'],
      'description'      => ['nullable', 'string'],
      'certificate_id'   => ['nullable', 'integer'],
      'remark'           => ['nullable', 'in:None,Postponed,Canceled'],
      'remark_reason'    => ['nullable', 'string'],
    ];

    if ($datesTbd || $incomingRemark === 'Postponed') {
      $rules['start_at'] = ['nullable', 'date'];
      $rules['end_at']   = ['nullable', 'date'];
    } else {
      $rules['start_at'] = ['required', 'date'];
      $rules['end_at']   = ['required', 'date', 'after_or_equal:start_at'];
    }

    $data = $request->validate($rules);

    if (($data['mode'] ?? 'On-site') !== 'Online') {
      $data['meeting_link'] = $data['meeting_link'] ?? '';
    }

    // Fill common fields
    $event->title            = $data['title'];
    $event->category         = $data['category'] ?? null;
    $event->mode             = $data['mode'];
    $event->venue            = $data['venue'] ?? null;
    $event->meeting_link     = $data['meeting_link'] ?? null;
    $event->resource_speaker = $data['resource_speaker'] ?? null;
    $event->target_audience  = $data['target_audience'] ?? null;
    $event->budget           = $data['budget'] ?? null;
    $event->funding_source   = $data['funding_source'] ?? null;
    $event->description      = $data['description'] ?? null;
    $event->certificate_id   = $data['certificate_id'] ?? null;

    // Dates
    if ($datesTbd || $incomingRemark === 'Postponed') {
      $event->start_at = null;
      $event->end_at   = null;
    } else {
      $event->start_at = Carbon::parse($data['start_at']);
      $event->end_at   = Carbon::parse($data['end_at']);
    }

    // Status
    $event->status = $this->computeStatusSafe($event->start_at, $event->end_at);

    // Remarks
    $prevRemark = $event->remark ?? 'None';
    $event->remark = $incomingRemark ?: 'None';
    $event->remark_reason = $event->remark === 'None' ? null : ($data['remark_reason'] ?? null);
    if ($event->remark !== $prevRemark) {
      $event->remark_set_at = $event->remark === 'None' ? null : now();
    }

    $event->save();

    return redirect()->route('negosyo.events.index')
      ->with('success', 'Event successfully updated!');
  }

  public function destroy($id)
  {
    $event = Event::findOrFail($id);
    $event->delete();

    return redirect()->route('negosyo.events.index')
      ->with('success', 'Event successfully deleted!');
  }

  private function getEventStatus($startAt, $endAt)
  {
    // kept for back-compat; assumes both dates are present
    $now = Carbon::now();
    if ($now->lt(Carbon::parse($startAt))) {
      return 'Implementation';
    }
    if ($now->between(Carbon::parse($startAt), Carbon::parse($endAt))) {
      return 'Ongoing';
    }
    return 'Implemented';
  }

  /**
   * Safe status computation even when dates are null.
   */
  private function computeStatusSafe($startAt, $endAt): string
  {
    if (!$startAt || !$endAt) {
      // neutral/planning status while dates are TBD
      return 'Implementation';
    }
    return $this->getEventStatus($startAt, $endAt);
  }

  // NEW: set/clear remark (quick endpoint, optional)
  public function setRemark(Request $request, int $eventId)
  {
    $event = Event::findOrFail($eventId);

    $data = $request->validate([
      'remark' => ['required', 'in:None,Postponed,Canceled'],
      'remark_reason' => ['nullable', 'string'],
    ]);

    if ($event->status === 'Implemented' && $data['remark'] !== 'None') {
      return back()->with('error', 'Cannot set remark on an Implemented event.');
    }

    $event->remark = $data['remark'];
    $event->remark_reason = $data['remark'] === 'None' ? null : ($data['remark_reason'] ?? null);
    $event->remark_set_at = $data['remark'] === 'None' ? null : now();

    // When marking Postponed without new dates, clear dates so list shows "To be Announced"
    if ($event->remark === 'Postponed' && (!$event->start_at || !$event->end_at)) {
      $event->start_at = null;
      $event->end_at = null;
      $event->status = $this->computeStatusSafe(null, null);
    }

    $event->save();

    return back()->with('success', 'Remark updated.');
  }

  // Tabulation
  public function viewTabulation(int $eventId)
  {
    $event = Event::findOrFail($eventId);
    $export = new EventTabulationExport($eventId);
    $headings = $export->headings();
    $rows = $export->collection();

    return view('negosyo.events_tabulation', compact('event', 'headings', 'rows'));
  }

  public function exportTabulation(int $eventId)
  {
    Event::findOrFail($eventId);
    $file = "event_{$eventId}_tabulation.xlsx";
    return Excel::download(new EventTabulationExport($eventId), $file);
  }
}
