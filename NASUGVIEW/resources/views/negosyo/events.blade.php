@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style> 
  body { background-color:#d0e7cc; overflow-x:hidden; }
  .card-custom {
    max-width:100%; margin:3rem auto; padding:3rem 2rem;
    border-radius:32px; background:#fff; border:2px solid #14532d;
    box-shadow:0 8px 30px rgba(0,0,0,.12);
  }
  .card-custom h2 { font-family:'Georgia',serif; font-weight:700; color:#204020; font-size:28px; }

  .header-section { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; margin-bottom:20px; }
  .search-box {
    width:320px; max-width:100%;
    font-family:'Georgia',serif; font-size:15px;
    padding:8px 12px; border:2px solid #14532d; border-radius:8px;
  }
  .btn-main {
    background:#14532d; color:#fff; border:none; padding:10px 16px;
    border-radius:12px; text-decoration:none; display:inline-flex; gap:8px; align-items:center;
    box-shadow:0 2px 0 rgba(0,0,0,.08);
  }
  .btn-main i { font-size:18px; }
  .btn-main:hover { background:#0f3f24; color:#fff; }

  .table { margin-top:12px; }
  .table th {
    background:#14532d !important; color:#fff; font-weight:600;
    font-family:'Georgia',serif; text-align:center; padding:14px; font-size:15px;
    vertical-align:middle;
  }
  .table td { font-family:'Georgia',serif; font-size:14px; padding:12px; vertical-align:middle; }
  .table-hover tbody tr:hover { background:#f1f5f1; }
  .muted { font-size:12px; color:#6b7280; }

  /* ===== ACTION BUTTON STYLES (all green) ===== */
  .col-actions{ width:160px; min-width:160px; text-align:center; }
  .actions{ display:flex; gap:10px; justify-content:center; align-items:center; }

  .action-btn{
    width:38px; height:38px; display:inline-flex; align-items:center; justify-content:center;
    border-radius:12px; border:2px solid transparent; background:#fff; color:#14532d;
    transition:.15s ease;
  }
  .action-btn .bi{ font-size:18px; line-height:1; }

  /* View/Edit = green outline */
  .action-btn.is-view,
  .action-btn.is-edit{ border-color:#14532d; background:#fff; color:#14532d; }
  .action-btn.is-view:hover,
  .action-btn.is-edit:hover{ background:#eaf3ea; }

  /* Delete = solid green */
  .action-btn.is-delete{ border-color:#14532d; background:#14532d; color:#fff; }
  .action-btn.is-delete:hover{ background:#0f3f24; border-color:#0f3f24; color:#fff; }

  .empty-row{ text-align:center; color:#4b5563; padding:22px !important; font-style:italic; }

  .col-empty{ width:55px; min-width:40px; text-align:center; position:relative; }
  .dot-btn{
    display:inline-flex; align-items:center; justify-content:center;
    width:34px; height:34px; border-radius:9999px;
    border:1.5px solid #14532d; background:#fff; color:#14532d; cursor:pointer;
  }
  .dot-btn:hover{ background:#14532d; color:#fff; }

  .more-menu{
    display:none; position:absolute; right:8px; top:38px; background:#fff;
    border:1px solid #cfe3d5; border-radius:10px; z-index:5; min-width:220px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
  }
  .more-menu a{ color:#14532d; font-family:Georgia, serif; font-weight:700; }
  .more-menu a:hover{ background:#f3faf4; border-radius:10px; }

  @media (max-width:992px){
    .col-actions{ width:100%; min-width:0; }
    .actions{ gap:6px; justify-content:flex-start; }
  }

  .pagination .page-item.active .page-link{
    background-color:#14532d !important;border-color:#14532d !important;color:#fff !important;
  }
  .pagination .page-link{color:#14532d;border-radius:6px}
  .pagination .page-link:hover{background-color:#eaf3ea;color:#14532d}
  .pagination .page-item.disabled .page-link{
    color:#9ca3af !important;background-color:#f3f4f6 !important;border-color:#e5e7eb !important;
  }

  .overlay { position: fixed; inset: 0; background: rgba(0,0,0,.20); display:none; align-items:center; justify-content:center; z-index: 9999; }
  .popup {
    width: 420px; max-width: calc(100% - 32px);
    background: #fff; border:2px solid #000; border-radius:24px;
    box-shadow: 0 12px 40px rgba(0,0,0,.20);
    padding: 26px 24px; text-align: center; font-family: Georgia, serif;
  }
  .popup .title { font-size:18px; color:#111; margin: 6px 0 18px; }
  .popup .row-btns { display:flex; gap:12px; justify-content:center; }
  .btn-pill { border-radius: 20px; padding:10px 20px; border:2px solid #000; font-weight:600; font-family: inherit; cursor:pointer; }
  .btn-cancel { background:#c1cbd3; color:#fff; }
  .btn-delete { background:#2f5f35; color:#fff; }
  .icon-check { display:inline-flex; width:42px; height:42px; border-radius:10px; background:#1f4d28; color:#fff; align-items:center; justify-content:center; font-size:22px; margin-bottom:10px; }
</style>

<div class="container-fluid px-3">
  <div class="card card-custom">

    {{-- Header --}}
    <div class="header-section">
      <h2 class="mb-2 mb-md-0">Events</h2>
      <div class="d-flex gap-2 align-items-center ms-md-auto">
        <input type="text" id="searchInput" class="search-box" placeholder="Search events...">
        <a href="{{ route('negosyo.events.create') }}" class="btn-main">
          <i class="bi bi-plus-circle"></i> Create Event
        </a>
      </div>
    </div>

    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="table-responsive">
      <table class="table table-bordered table-hover" id="eventsTable">
        <thead>
          <tr>
            <th>Event Title</th>
            <th>Schedule (Start & End Date)</th>
            <th>Duration</th>
            <th>Event Code</th>
            <th>Status</th>
            <th>Remarks</th>
            <th class="col-actions">Actions</th>
            <th class="col-empty"></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($events as $ev)
            <tr>
              <td>{{ $ev->title }}</td>
              <td>
                @if(($ev->remark === 'Postponed') && (empty($ev->start_at) || empty($ev->end_at)))
                  <strong>To be Announced</strong>
                @else
                  {{ $ev->start_at ? \Carbon\Carbon::parse($ev->start_at)->format('m/d/Y') : '—' }}
                  -
                  {{ $ev->end_at ? \Carbon\Carbon::parse($ev->end_at)->format('m/d/Y') : '—' }}
                  @if($ev->start_at && $ev->end_at)
                    <div class="muted">
                      {{ \Carbon\Carbon::parse($ev->start_at)->format('g:i A') }} – {{ \Carbon\Carbon::parse($ev->end_at)->format('g:i A') }}
                    </div>
                  @endif
                @endif
              </td>

              {{-- Duration --}}
              <td class="text-center">
                @php
                  $durationLabel = '—';
                  if (!empty($ev->start_at) && !empty($ev->end_at)) {
                    $s = \Carbon\Carbon::parse($ev->start_at)->startOfDay();
                    $e = \Carbon\Carbon::parse($ev->end_at)->startOfDay();
                    $days = $s->diffInDays($e) + 1;
                    $durationLabel = $days.' day'.($days>1?'s':'');
                  }
                @endphp
                {{ $durationLabel }}
              </td>

              <td>{{ $ev->event_code }}</td>
              <td class="text-center">{{ $ev->status }}</td>

              <td class="text-center">
                @if($ev->remark === 'Postponed')
                  <span class="badge text-bg-warning text-dark">Postponed</span>
                @elseif($ev->remark === 'Canceled')
                  <span class="badge text-bg-danger">Canceled</span>
                @else
                  <span class="badge text-bg-success">None</span>
                @endif
              </td>

              {{-- ACTION ICONS (all green) --}}
              <td class="col-actions">
                <div class="actions">
                  @if(Route::has('negosyo.events.show'))
                    <a href="{{ route('negosyo.events.show', $ev->event_id) }}"
                       class="action-btn is-view" data-bs-toggle="tooltip" data-bs-placement="top" title="View">
                      <i class="bi bi-eye"></i>
                    </a>
                  @endif
                  @if(Route::has('negosyo.events.edit'))
                    <a href="{{ route('negosyo.events.edit', $ev->event_id) }}"
                       class="action-btn is-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                  @endif
                  @if(Route::has('negosyo.events.destroy'))
                    <form action="{{ route('negosyo.events.destroy', $ev->event_id) }}"
                          method="POST" class="js-delete-form d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="action-btn is-delete"
                              data-bs-toggle="tooltip" data-bs-placement="top" title="Delete">
                        <i class="bi bi-trash3"></i>
                      </button>
                    </form>
                  @endif
                </div>
              </td>

              {{-- Three dots menu --}}
              <td class="col-empty position-relative">
                <button type="button" class="dot-btn more-btn" title="More" data-event-id="{{ $ev->event_id }}">
                  <i class="bi bi-three-dots"></i>
                </button>
                <div class="more-menu shadow-sm">
                  <a href="{{ route('negosyo.events.export.tabulation', $ev->event_id) }}"
                     class="d-block px-3 py-2 text-decoration-none">
                    <i class="bi bi-file-earmark-excel me-1"></i> Download Excel
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="empty-row">No events yet. Click <strong>Create Event</strong> to add one.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
      <small class="text-muted">
        Showing {{ $events->firstItem() ?? 0 }} to {{ $events->lastItem() ?? 0 }} of {{ $events->total() }} results
      </small>
      {{ $events->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
  </div>
</div>

{{-- ======= POPUPS ======= --}}
<div class="overlay" id="confirmOverlay" aria-hidden="true">
  <div class="popup" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
    <div class="title" id="confirmTitle">Are you sure you want to delete this event?</div>
    <div class="row-btns">
      <button type="button" class="btn-pill btn-cancel" id="btnCancel">Cancel</button>
      <button type="button" class="btn-pill btn-delete" id="btnDelete">Delete</button>
    </div>
  </div>
</div>

<div class="overlay" id="successOverlay" aria-hidden="true">
  <div class="popup" role="dialog" aria-modal="true" aria-labelledby="successTitle">
    <div class="icon-check"><i class="bi bi-check-lg"></i></div>
    <div class="title" id="successTitle">
      {{ session('success') ?: 'Deleted Successfully!' }}
    </div>
  </div>
</div>

<script>
  // Search filter
  (function(){
    const input = document.getElementById('searchInput');
    const rows = () => Array.from(document.querySelectorAll('#eventsTable tbody tr'));
    input?.addEventListener('input', function(){
      const q = this.value.trim().toLowerCase();
      let any = false;
      rows().forEach(tr => {
        const show = tr.innerText.toLowerCase().includes(q);
        tr.style.display = show ? '' : 'none';
        if (show) any = true;
      });
      const tbody = document.querySelector('#eventsTable tbody');
      const placeholder = tbody.querySelector('tr.empty-placeholder');
      if (!any) {
        if (!placeholder) {
          const tr = document.createElement('tr');
          tr.className = 'empty-placeholder';
          tr.innerHTML = '<td colspan="8" class="empty-row">No matching results.</td>';
          tbody.appendChild(tr);
        }
      } else if (placeholder) {
        placeholder.remove();
      }
    });
  })();

  // Three-dot menu
  (function(){
    document.addEventListener('click', function(e){
      document.querySelectorAll('.more-menu').forEach(m => m.style.display = 'none');
      const btn = e.target.closest('.more-btn');
      if (btn) {
        const cell = btn.closest('td');
        const menu = cell.querySelector('.more-menu');
        if (menu) {
          e.stopPropagation();
          menu.style.display = (menu.style.display === 'none' || !menu.style.display) ? 'block' : 'none';
        }
      }
    }, false);
  })();

  // Confirm delete popup
  (function(){
    let pendingForm = null;
    const confirmOverlay = document.getElementById('confirmOverlay');
    const successOverlay = document.getElementById('successOverlay');
    const btnCancel = document.getElementById('btnCancel');
    const btnDelete = document.getElementById('btnDelete');

    document.addEventListener('submit', function(e){
      const form = e.target.closest('form.js-delete-form');
      if (!form) return;
      e.preventDefault();
      pendingForm = form;
      confirmOverlay.style.display = 'flex';
    });

    btnCancel.addEventListener('click', ()=> confirmOverlay.style.display='none');
    btnDelete.addEventListener('click', function(){
      if (pendingForm) {
        pendingForm.submit();
        pendingForm = null;
        confirmOverlay.style.display = 'none';
      }
    });

    @if(session('success'))
      successOverlay.style.display = 'flex';
      setTimeout(() => { successOverlay.style.display = 'none'; }, 1500);
    @endif
  })();

  // Bootstrap Tooltip init
  document.addEventListener('DOMContentLoaded', function () {
    if (window.bootstrap && bootstrap.Tooltip) {
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el);
      });
    }
  });
</script>
@endsection
