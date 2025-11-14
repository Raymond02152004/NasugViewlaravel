@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  /* --- same styles as events_edit.blade.php --- */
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
  /* use the same look as inputs but readonly */
  .display-field, .form-control, .form-select, .display-textarea {
    border: 1px solid #b7cfc0; border-radius: 12px; padding: 10px 12px; background: #fff;
    width: 100%; font-size: 14px; font-family: inherit;
  }
  .display-field[readonly],
  .display-textarea[readonly] {
    background: #f9faf9;
    cursor: default;
  }
  .display-textarea { min-height: 140px; resize: vertical }
  .btn-green {
    background:#14532d; color:#fff; border:1px solid #14532d;
    padding:12px 16px; border-radius:12px; text-decoration:none;
    display:inline-flex; gap:8px; align-items:center;
  }
  .btn-green:hover { filter: brightness(.95) }
  .btns-row { display:flex; gap:10px; justify-content:flex-start; margin-top:14px } /* left align */
  .hidden { display:none }
</style>

<div class="card-custom">
  <h2 class="title">View Event</h2>
  <div class="sub">Details of the event shown using the same layout as the edit page.</div>

  <div class="grid grid-2">
    <div>
      <label class="form-label">Title</label>
      <input class="display-field" type="text" value="{{ $event->title }}" readonly>
    </div>

    <div>
      <label class="form-label">Category</label>
      <input class="display-field" type="text" value="{{ $event->category }}" readonly>
    </div>

    <div>
      <label class="form-label">Mode</label>
      <input class="display-field" type="text" value="{{ $event->mode }}" readonly>
    </div>

    {{-- Venue / Meeting Link (same conditional visibility feel) --}}
    @php $isOnline = ($event->mode === 'Online'); @endphp

    <div id="venueWrap" class="{{ $isOnline ? 'hidden' : '' }}">
      <label class="form-label">Address / Venue</label>
      <input class="display-field" type="text" value="{{ $event->venue }}" readonly>
    </div>

    <div id="linkWrap" class="{{ $isOnline ? '' : 'hidden' }}">
      <label class="form-label">Meeting Link</label>
      @if($event->meeting_link)
        <a href="{{ $event->meeting_link }}" target="_blank" class="display-field" style="display:inline-block; text-decoration:none; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
          {{ $event->meeting_link }}
        </a>
      @else
        <input class="display-field" type="text" value="" readonly>
      @endif
    </div>

    <div>
      <label class="form-label">Start Date &amp; Time</label>
      <input class="display-field" type="text" value="{{ $event->start_at?->format('m/d/Y g:i A') }}" readonly>
    </div>

    <div>
      <label class="form-label">End Date &amp; Time</label>
      <input class="display-field" type="text" value="{{ $event->end_at?->format('m/d/Y g:i A') }}" readonly>
    </div>

    <div>
      <label class="form-label">Resource Speaker</label>
      <input class="display-field" type="text" value="{{ $event->resource_speaker }}" readonly>
    </div>

    <div>
      <label class="form-label">Target Audience</label>
      <input class="display-field" type="text" value="{{ $event->target_audience }}" readonly>
    </div>

    <div>
      <label class="form-label">Budget</label>
      <input class="display-field" type="text" value="{{ $event->budget }}" readonly>
    </div>

    <div>
      <label class="form-label">Funding Source</label>
      <input class="display-field" type="text" value="{{ $event->funding_source }}" readonly>
    </div>

    <div>
      <label class="form-label">Event Code</label>
      <input class="display-field" type="text" value="{{ $event->event_code }}" readonly>
    </div>

    <div>
      <label class="form-label">Status</label>
      <input class="display-field" type="text" value="{{ $event->status }}" readonly>
    </div>

    <div class="grid" style="grid-column: 1/-1">
      <label class="form-label">Description</label>
      <textarea class="display-textarea" readonly>{{ $event->description }}</textarea>
    </div>
  </div>

  <div class="btns-row">
    <a href="{{ route('negosyo.events.index') }}" class="btn-green">
      <i class="bi bi-arrow-left"></i> Back to Events
    </a>
  </div>
</div>

<script>
  // Keep the same Online/On-site toggle feel (visual only for show page)
  (function(){
    const mode = @json($event->mode);
    const venueWrap = document.getElementById('venueWrap');
    const linkWrap  = document.getElementById('linkWrap');
    function sync(){
      if(mode === 'Online'){
        venueWrap?.classList.add('hidden');
        linkWrap?.classList.remove('hidden');
      } else {
        linkWrap?.classList.add('hidden');
        venueWrap?.classList.remove('hidden');
      }
    }
    sync();
  })();
</script>
@endsection
