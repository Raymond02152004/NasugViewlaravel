@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
  body { background:#d0e7cc; }
  .card-custom{
    max-width: 100%; margin: 2rem auto; padding: 2rem;
    border-radius: 32px; background:#fff; border:2px solid #14532d;
    box-shadow:0 8px 30px rgba(0,0,0,.12);
  }
  .title { font-family: Georgia, serif; font-weight: 700; color:#204020; font-size: 24px; }
  .btn-main{
    background:#14532d; color:#fff; border:none; border-radius:12px; padding:10px 16px;
    text-decoration:none; display:inline-flex; align-items:center; gap:8px;
  }
  .btn-main:hover{ background:#0f3f24; color:#fff; }
  .table th{
    background:#14532d !important; color:#fff; text-align:center; vertical-align:middle;
    font-family: Georgia, serif; font-weight:600;
  }
  .table td{ vertical-align:middle; }
  .t-center{ text-align:center; }
  .muted { color:#6b7280; font-size:12px; }
</style>

<div class="container-fluid px-3">
  <div class="card-custom">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
      <div>
        <div class="title">Tabulation — {{ $event->title }}</div>
        <div class="muted">
          {{ \Carbon\Carbon::parse($event->start_at)->format('M d, Y g:i A') }}
          —
          {{ \Carbon\Carbon::parse($event->end_at)->format('M d, Y g:i A') }}
          • Code: {{ $event->event_code }}
        </div>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('negosyo.events.index') }}" class="btn-main">
          <i class="bi bi-arrow-left"></i> Back to Events
        </a>
        <a href="{{ route('negosyo.events.export.tabulation', $event->event_id) }}" class="btn-main">
          <i class="bi bi-file-earmark-excel"></i> Download Excel
        </a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            @foreach ($headings as $h)
              <th>{{ $h }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @php $i = 0; @endphp
          @forelse ($rows as $r)
            @php $i++; @endphp
            <tr>
              <td class="t-center">{{ $i }}</td>
              <td>{{ $r->name ?? '' }}</td>
              <td class="t-center">{{ $r->age_group ?? '' }}</td>
              <td class="t-center">{{ $r->sex ?? '' }}</td>
              <td class="t-center">{{ $r->client_type ?? '' }}</td>
              <td class="t-center">{{ $r->cc1 ?? '' }}</td>
              <td class="t-center">{{ $r->cc2 ?? '' }}</td>
              <td class="t-center">{{ $r->cc3 ?? '' }}</td>
              <td class="t-center">{{ $r->overall ?? '' }}</td>
              <td class="t-center">{{ $r->responsiveness ?? '' }}</td>
              <td class="t-center">{{ $r->reliability ?? '' }}</td>
              <td class="t-center">{{ $r->access_facilities ?? '' }}</td>
              <td class="t-center">{{ $r->communication ?? '' }}</td>
              <td class="t-center">{{ $r->costs ?? '' }}</td>
              <td class="t-center">{{ $r->integrity ?? '' }}</td>
              <td class="t-center">{{ $r->assurance ?? '' }}</td>
              <td class="t-center">{{ $r->outcome ?? '' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="{{ count($headings) }}" class="text-center">No data.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
