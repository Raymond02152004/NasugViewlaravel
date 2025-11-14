{{-- resources/views/negosyo/events_create.blade.php --}}
@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  body { background:#d0e7cc; overflow-x:hidden; min-height:100vh; margin:0; padding:0 }
  .card-custom{ max-width:100%; margin:3rem auto; padding:2rem; border-radius:32px; background:#fff;
    border:2px solid #14532d; box-shadow:0 8px 30px rgba(0,0,0,.12); }
  .title{ font-family:Georgia,serif; font-weight:700; color:#204020; font-size:28px; margin:0 0 12px }
  .sub{ color:#466; margin-bottom:20px }
  .grid{ display:grid; gap:14px }
  @media (min-width:900px){ .grid-2{ grid-template-columns:1fr 1fr } }
  .form-label{ font-weight:600; color:#14532d; margin-bottom:6px }
  .form-control,.form-select{ border:1px solid #b7cfc0; border-radius:12px; padding:10px 12px; background:#fff }
  .btn-green{ background:#14532d; color:#fff; border:1px solid #14532d; padding:12px 16px; border-radius:12px;
    text-decoration:none; display:inline-flex; gap:8px; align-items:center }
  .btn-green:hover{ filter:brightness(.95) }
  .btns-row{ display:flex; gap:10px; justify-content:flex-end; margin-top:14px }
  .error{ color:#b91c1c; font-size:13px }
  .hidden{ display:none }

  .modal-wide .modal-dialog{ max-width:980px; }
  .modal-wide .modal-content{ border-radius:14px; overflow:hidden }

  :root{ --sidebar-w:250px; }
  @media (min-width:992px){
    #certificateModal .modal-dialog{
      margin-left:calc(var(--sidebar-w) + 20px) !important;
      margin-right:20px !important;
      max-width:calc(100vw - var(--sidebar-w) - 40px) !important;
    }
  }
  #certificateModal .modal-body{ max-height:80vh; overflow:auto; padding:1rem 1.25rem; }
  .cert-chooser .row{ --bs-gutter-x:1rem; --bs-gutter-y:1rem; }
  .cert-chooser .card{ border:1px solid #dbe7d6; border-radius:14px; box-shadow:0 6px 22px rgba(0,0,0,.06) }
  .cert-chooser .thumb{ position:relative; width:100%; max-width:520px; aspect-ratio:842/595;
    background:#fff; border:1px solid #e5e7eb; overflow:hidden; border-radius:12px; margin:0 auto; }
  .cert-chooser .thumb img,
  .cert-chooser .thumb iframe{ position:absolute; inset:0; width:100%; height:100%; object-fit:contain; border:0; background:#fff; }
  .cert-chooser .thumb iframe{ pointer-events:none; }
  .cert-chooser .thumb iframe::-webkit-scrollbar{ display:none; }
  .cert-chooser .thumb iframe{ scrollbar-width:none; }
  .cert-chooser .card .btn{ border-radius:10px; padding:.55rem 1rem; }
  .cert-pager-bar { border-top:1px solid #e5e7eb; padding-top:.75rem; margin-top:.5rem; }
  .cert-pager-bar .btn { border-radius:10px; }
</style>

<div class="card-custom">
  <h2 class="title">Create Event</h2>
  <div class="sub">Fill the details below. Choose the mode of delivery. Status is automatic based on the schedule.</div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul style="margin:0; padding-left:18px">
        @foreach ($errors->all() as $error)
          <li class="error">{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('negosyo.events.store') }}" method="POST" id="eventForm">
    @csrf

    <div class="grid grid-2">
      <div>
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
      </div>

      <div>
        <label class="form-label">Category</label>
        <select name="category" id="category" class="form-select" required>
          <option value="" disabled {{ old('category') ? '' : 'selected' }}>Choose category</option>
          <option value="Seminar"  {{ old('category')==='Seminar'  ? 'selected' : '' }}>Seminar</option>
          <option value="Training" {{ old('category')==='Training' ? 'selected' : '' }}>Training</option>
          <option value="Workshop" {{ old('category')==='Workshop' ? 'selected' : '' }}>Workshop</option>
        </select>
      </div>

      {{-- ▼ Mode of Delivery (starts blank) --}}
      <div>
        <label class="form-label">Mode of Delivery</label>
        <select name="mode" id="mode" class="form-select" required>
          <option value="" disabled {{ old('mode') ? '' : 'selected' }}>Select mode</option>
          <option value="On-site" {{ old('mode')=='On-site' ? 'selected' : '' }}>Face to face</option>
          <option value="Online"  {{ old('mode')=='Online'  ? 'selected' : '' }}>Virtual</option>
        </select>
      </div>

      <div id="venueWrap" class="hidden">
        <label class="form-label">Address / Venue</label>
        <input type="text" name="venue" id="venue" class="form-control" value="{{ old('venue') }}" placeholder="Building / Street / City">
      </div>

      <div id="linkWrap" class="hidden">
        <label class="form-label">Meeting Link</label>
        <input type="url" name="meeting_link" id="meeting_link" class="form-control" value="{{ old('meeting_link') }}" placeholder="https://zoom.us/...">
      </div>

      <div>
        <label class="form-label">Start Date & Time</label>
        <input type="datetime-local" name="start_at" class="form-control" value="{{ old('start_at') }}" required>
      </div>

      <div>
        <label class="form-label">End Date & Time</label>
        <input type="datetime-local" name="end_at" class="form-control" value="{{ old('end_at') }}" required>
      </div>

      <div>
        <label class="form-label">Resource Speaker</label>
        <input type="text" name="resource_speaker" class="form-control" value="{{ old('resource_speaker') }}" placeholder="Name of speaker">
      </div>

      <div>
        <label class="form-label">Target Audience</label>
        <input type="text" name="target_audience" class="form-control" value="{{ old('target_audience') }}" placeholder="Target audience for the event">
      </div>

      <div>
        <label class="form-label">Budget</label>
        <input type="text" name="budget" class="form-control" value="{{ old('budget') }}" placeholder="Enter event budget">
      </div>

      <div>
        <label class="form-label">Funding Source</label>
        <input type="text" name="funding_source" class="form-control" value="{{ old('funding_source') }}" placeholder="Funding source">
      </div>

      <div class="grid" style="grid-column:1/-1">
        <label class="form-label">Description</label>
        <textarea name="description" rows="5" class="form-control">{{ old('description') }}</textarea>
      </div>
    </div>

    <div class="btns-row">
      <a href="{{ route('negosyo.events.index') }}" class="btn-green">
        <i class="bi bi-arrow-left"></i> Back to Events
      </a>
      <button type="button" id="btnShowCertModal" class="btn-green">
        <i class="bi bi-check2-circle"></i> Save Event
      </button>
    </div>

    <input type="hidden" name="certificate_id" id="certificate_id">

    {{-- ===== Select a Certificate Modal ===== --}}
    <div class="modal fade" id="certificateModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Select a Certificate</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body cert-chooser">
            <div id="certList" class="row">
              @foreach($certs as $cert)
                @php
                  $imgPreview = null;
                  if ($cert->pdf_path) {
                    $imgPath = 'cert_previews/'.$cert->certificate_id.'.jpg';
                    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($imgPath)) {
                      $imgPreview = asset('storage/'.$imgPath);
                    }
                  }
                @endphp

                <div class="col-12 col-md-6 col-lg-4 cert-item d-none">
                  <div class="card text-center p-3 h-100">
                    <div class="thumb mb-2">
                      @if($imgPreview)
                        <img loading="lazy" src="{{ $imgPreview }}" alt="Certificate Preview">
                      @elseif($cert->pdf_path)
                        <iframe class="pdf-thumb" title="Preview" loading="lazy" scrolling="no"
                                src="{{ asset('storage/'.$cert->pdf_path) }}#page=1&view=FitH&zoom=page-fit&pagemode=none&toolbar=0&navpanes=0&scrollbar=0">
                        </iframe>
                      @endif
                    </div>
                    <div class="mt-1 mb-2 fw-bold">{{ strtoupper($cert->title_sub ?? 'CERTIFICATE OF PARTICIPATION') }}</div>
                    <button type="button" class="btn btn-success select-cert-btn" data-cert="{{ $cert->certificate_id }}">
                      Select
                    </button>
                  </div>
                </div>
              @endforeach
            </div>

            <div id="certPagerWrap" class="cert-pager-bar d-flex justify-content-between align-items-center d-none">
              <button id="certPrev" type="button" class="btn btn-outline-secondary">
                <i class="bi bi-chevron-left"></i> Previous
              </button>
              <small class="text-muted">
                Page <span id="certCur">1</span> of <span id="certTotal">1</span>
              </small>
              <button id="certNext" type="button" class="btn btn-outline-secondary">
                Next <i class="bi bi-chevron-right"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

{{-- ✅ Success Modal --}}
<div class="modal fade modal-wide" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-check-circle-fill" style="font-size:1.25rem;color:#16a34a"></i>
          <span class="ms-2">Event successfully created!</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">Your event has been saved. You can add more events or go back to the Events list.</div>
      <div class="modal-footer justify-content-between">
        <a href="{{ route('negosyo.events.index') }}" class="btn btn-outline-secondary"><i class="bi bi-list"></i> Back to Events</a>
        <button type="button" class="btn btn-green" data-bs-dismiss="modal"><i class="bi bi-check2"></i> OK</button>
      </div>
    </div>
  </div>
</div>

<script>
(() => {
  // Toggle venue/link visibility
  const modeSel   = document.getElementById('mode');
  const venueWrap = document.getElementById('venueWrap');
  const linkWrap  = document.getElementById('linkWrap');
  const venueIn   = document.getElementById('venue');
  const linkIn    = document.getElementById('meeting_link');

  function syncFields() {
    const v = modeSel.value;

    if (!v) { // nothing selected
      venueWrap.classList.add('hidden');
      linkWrap.classList.add('hidden');
      venueIn.removeAttribute('required');
      linkIn.removeAttribute('required');
      return;
    }

    if (v === 'Online') {
      venueWrap.classList.add('hidden');
      linkWrap.classList.remove('hidden');
      venueIn.removeAttribute('required');
      linkIn.setAttribute('required', 'required');
    } else {
      linkWrap.classList.add('hidden');
      venueWrap.classList.remove('hidden');
      linkIn.removeAttribute('required');
      venueIn.setAttribute('required', 'required');
    }
  }

  modeSel.addEventListener('change', syncFields);
  syncFields(); // initialize

  let certModal=null;
  document.getElementById('btnShowCertModal')?.addEventListener('click',e=>{
    e.preventDefault();
    certModal=new bootstrap.Modal(document.getElementById('certificateModal'));
    certModal.show();
    initCertPagination();
  });

  document.addEventListener('click',e=>{
    const btn=e.target.closest('.select-cert-btn');
    if(!btn) return;
    document.getElementById('certificate_id').value=btn.dataset.cert;
    certModal?.hide();
    document.getElementById('eventForm').submit();
  });

  function initCertPagination(){
    const items=[...document.querySelectorAll('#certList .cert-item')];
    const perPage=3;
    const totalItems=items.length;
    const totalPages=Math.max(1, Math.ceil(totalItems/perPage));
    const pagerWrap=document.getElementById('certPagerWrap');
    const btnPrev=document.getElementById('certPrev');
    const btnNext=document.getElementById('certNext');
    const curSpan=document.getElementById('certCur');
    const totSpan=document.getElementById('certTotal');
    let cur=1;

    items.forEach(el=>el.classList.add('d-none'));

    if(totalItems===0){
      pagerWrap.classList.add('d-none');
      return;
    }

    totSpan.textContent=String(totalPages);
    pagerWrap.classList.toggle('d-none', totalPages<=1);

    function renderPage(n){
      if(n<1||n>totalPages) return;
      items.forEach((el,i)=>{
        const page=Math.floor(i/perPage)+1;
        el.classList.toggle('d-none', page!==n);
      });
      cur=n;
      curSpan.textContent=String(n);
      btnPrev.disabled=(cur===1);
      btnNext.disabled=(cur===totalPages);
    }

    btnPrev.onclick=()=>{ if(cur>1) renderPage(cur-1); };
    btnNext.onclick=()=>{ if(cur<totalPages) renderPage(cur+1); };
    renderPage(1);
  }

  @if(session('success'))
    document.addEventListener('DOMContentLoaded',()=>{ new bootstrap.Modal(document.getElementById('successModal')).show(); });
  @endif
})();
</script>
@endsection
