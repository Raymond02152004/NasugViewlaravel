@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  body { background: #d0e7cc; overflow-x: hidden; min-height:100vh; margin:0; padding:0 }
  .card-custom {
    max-width: 100%;
    margin: 3rem auto; padding: 2rem;
    border-radius: 32px; background: #fff;
    border: 2px solid #14532d; box-shadow: 0 8px 30px rgba(0,0,0,.12);
  }
  .title { font-family: Georgia, serif; font-weight: 700; color: #204020; font-size: 28px; margin: 0 0 12px }
  .sub { color: #466; margin-bottom: 20px }
  .grid { display: grid; gap: 14px }
  @media (min-width: 900px) { .grid-2 { grid-template-columns: 1fr 1fr } }
  .form-label { font-weight: 600; color: #14532d; margin-bottom: 6px }
  .form-control, .form-select {
    border: 1px solid #b7cfc0; border-radius: 12px; padding: 10px 12px; background: #fff
  }
  .hint { font-size:12px; color:#6b7280 }
  .btn-green {
    background:#14532d; color:#fff; border:1px solid #14532d;
    padding:12px 16px; border-radius:12px; text-decoration:none;
    display:inline-flex; gap:8px; align-items:center;
  }
  .btn-green:hover { filter: brightness(.95) }
  .btns-row { display:flex; gap:10px; justify-content:flex-end; margin-top:14px }
  .error { color:#b91c1c; font-size:13px }
  .hidden { display:none }
</style>

<div class="card-custom">
  <h2 class="title">Edit Event</h2>
  <div class="sub">Update the details of the event below.</div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul style="margin:0; padding-left:18px">
        @foreach ($errors->all() as $error)
          <li class="error">{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('negosyo.events.update', $event->event_id) }}" method="POST" id="eventForm">
    @csrf
    @method('PUT')

    <div class="grid grid-2">
      <div>
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $event->title) }}" required>
      </div>

      <div>
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" value="{{ old('category', $event->category) }}">
      </div>

      <div>
        <label class="form-label">Mode</label>
        <select name="mode" id="mode" class="form-select" required>
          <option value="On-site" {{ old('mode', $event->mode)=='On-site' ? 'selected' : '' }}>On-site</option>
          <option value="Online"  {{ old('mode', $event->mode)=='Online'  ? 'selected' : '' }}>Online</option>
          <option value="Hybrid"  {{ old('mode', $event->mode)=='Hybrid'  ? 'selected' : '' }}>Hybrid</option>
        </select>
      </div>

      <div id="venueWrap">
        <label class="form-label">Address / Venue</label>
        <input type="text" name="venue" id="venue" class="form-control" value="{{ old('venue', $event->venue) }}">
      </div>

      <div id="linkWrap" class="hidden">
        <label class="form-label">Meeting Link</label>
        <input type="url" name="meeting_link" id="meeting_link" class="form-control" value="{{ old('meeting_link', $event->meeting_link) }}">
      </div>

      {{-- Dates + TBD toggle --}}
      <div>
        <label class="form-label">Start Date & Time</label>
        <input
          type="datetime-local"
          name="start_at"
          id="start_at"
          class="form-control"
          value="{{ old('start_at', optional($event->start_at)->format('Y-m-d\TH:i')) }}"
          {{ old('dates_tbd', empty($event->start_at) || empty($event->end_at) ? '1' : '') ? 'disabled' : 'required' }}
        >
        <div class="form-check mt-2">
          <input type="checkbox" class="form-check-input" id="dates_tbd" name="dates_tbd"
                 value="1"
                 {{ old('dates_tbd', ( $event->remark === 'Postponed' && (empty($event->start_at) || empty($event->end_at)) ) ? '1' : '' ) ? 'checked' : '' }}>
          <label for="dates_tbd" class="form-check-label">Dates TBD (To be Announced)</label>
        </div>
        <div class="hint">Tick this if the event is postponed and new dates are not yet known.</div>
      </div>

      <div>
        <label class="form-label">End Date & Time</label>
        <input
          type="datetime-local"
          name="end_at"
          id="end_at"
          class="form-control"
          value="{{ old('end_at', optional($event->end_at)->format('Y-m-d\TH:i')) }}"
          {{ old('dates_tbd', empty($event->start_at) || empty($event->end_at) ? '1' : '') ? 'disabled' : 'required' }}
        >
      </div>

      <div>
        <label class="form-label">Resource Speaker</label>
        <input type="text" name="resource_speaker" class="form-control" value="{{ old('resource_speaker', $event->resource_speaker) }}">
      </div>

      <div>
        <label class="form-label">Target Audience</label>
        <input type="text" name="target_audience" class="form-control" value="{{ old('target_audience', $event->target_audience) }}">
      </div>

      <div>
        <label class="form-label">Budget</label>
        <input type="text" name="budget" class="form-control" value="{{ old('budget', $event->budget) }}">
      </div>

      <div>
        <label class="form-label">Funding Source</label>
        <input type="text" name="funding_source" class="form-control" value="{{ old('funding_source', $event->funding_source) }}">
      </div>

      <div class="grid" style="grid-column: 1/-1">
        <label class="form-label">Description</label>
        <textarea name="description" rows="5" class="form-control">{{ old('description', $event->description) }}</textarea>
      </div>

      {{-- NEW: Remarks --}}
      <div>
        <label class="form-label">Remark</label>
        <select name="remark" id="remark" class="form-select">
          <option value="None"      {{ old('remark', $event->remark ?? 'None') === 'None' ? 'selected' : '' }}>None</option>
          <option value="Postponed" {{ old('remark', $event->remark ?? 'None') === 'Postponed' ? 'selected' : '' }}>Postponed</option>
          <option value="Canceled"  {{ old('remark', $event->remark ?? 'None') === 'Canceled' ? 'selected' : '' }}>Canceled</option>
        </select>
      </div>

      <div>
        <label class="form-label">Remark Reason </label>
        <textarea name="remark_reason" id="remark_reason" rows="3" class="form-control"
          placeholder="Why postponed / canceled?">{{ old('remark_reason', $event->remark_reason) }}</textarea>
      </div>
    </div>

    <div class="btns-row">
      <a href="{{ route('negosyo.events.index') }}" class="btn-green">
        <i class="bi bi-arrow-left"></i> Back to Events
      </a>
      <button type="submit" class="btn-green">
        <i class="bi bi-check2-circle"></i> Update Event
      </button>
    </div>
  </form>
</div>

<script>
  (function(){
    const modeSel = document.getElementById('mode');
    const venueWrap = document.getElementById('venueWrap');
    const linkWrap  = document.getElementById('linkWrap');
    const venueInput = document.getElementById('venue');
    const linkInput  = document.getElementById('meeting_link');

    function syncFields(){
      if(modeSel.value === 'Online'){
        venueWrap.classList.add('hidden');
        linkWrap.classList.remove('hidden');
        venueInput.removeAttribute('required');
        linkInput.setAttribute('required','required');
      } else {
        linkWrap.classList.add('hidden');
        venueWrap.classList.remove('hidden');
        linkInput.removeAttribute('required');
        venueInput.setAttribute('required','required');
      }
    }
    modeSel.addEventListener('change', syncFields);
    syncFields();
  })();

  // Toggle TBD dates
  (function(){
    const tbd = document.getElementById('dates_tbd');
    const start = document.getElementById('start_at');
    const end = document.getElementById('end_at');
    function toggleDates(){
      if(tbd.checked){
        start.value = '';
        end.value = '';
        start.setAttribute('disabled','disabled');
        end.setAttribute('disabled','disabled');
        start.removeAttribute('required');
        end.removeAttribute('required');
      }else{
        start.removeAttribute('disabled');
        end.removeAttribute('disabled');
        start.setAttribute('required','required');
        end.setAttribute('required','required');
      }
    }
    tbd.addEventListener('change', toggleDates);
    toggleDates();
  })();

  // Optional: when remark = Canceled, also allow dates to be cleared/disabled quickly
  (function(){
    const remark = document.getElementById('remark');
    const tbd = document.getElementById('dates_tbd');
    remark.addEventListener('change', () => {
      if(remark.value === 'Postponed'){
        // user may mark TBD
      }
      if(remark.value === 'Canceled'){
        // It’s fine to keep dates or clear them. No hard rule; leave as-is.
      }
    });
  })();
</script>
@endsection
