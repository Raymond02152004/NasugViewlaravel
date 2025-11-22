@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  html, body{ height:100%; overflow-y:auto; overflow-x:hidden; }
  body { background: #d0e7cc; }

  .btn-green, .btn-primary, .btn-outline-success, .btn-success {
    background: #14532d!important; border-color: #14532d!important; color: #fff!important;
    border-radius: 14px; font-weight: 700;
  }
  .btn-green:hover, .btn-primary:hover, .btn-outline-success:hover, .btn-success:hover {
    background: #0f3f24!important; border-color: #0f3f24!important; color: #fff!important;
  }

  .page-card { margin: 22px auto; padding: 18px; border: 2px solid #14532d; border-radius: 20px;
    background: #fff; box-shadow: 0 8px 30px rgba(0, 0, 0, .08); }
  .page-title { font: 700 26px Georgia, serif; color: #204020; margin: 0; }

  .cert-grid { display: grid; gap: 18px; margin-top: 14px; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); }
  .cert-card { background: #fff; border: 1px solid #dbe7d6; border-radius: 14px; overflow: hidden;
    box-shadow: 0 6px 22px rgba(0,0,0,.06); display: flex; flex-direction: column; }

  .pill {
    align-self: flex-start; margin: 12px; display: inline-flex; align-items: center; gap: 8px;
    padding: 6px 10px; font-size: 12px; font-weight: 800; color: #2f855a; background: #f6fff7;
    border: 1px solid #bfe8c7; border-radius: 7px;
  }
  .pill:before { content:""; width: 6px; height: 16px; background:#2f855a; border-radius:3px; }

  .thumb { position: relative; width: 100%; aspect-ratio: 842 / 595; background: #f5faf5;
    border-top: 1px solid #edf5ea; border-bottom: 1px solid #edf5ea; overflow: hidden; }
  .thumb img{ position:absolute; inset:0; width:100%; height:100%; object-fit:contain; }
  .thumb iframe{ position:absolute; inset:0; width:100%; height:100%; border:0; background:#fff; }
  .pdf-thumb{ pointer-events:none; }

  .meta { padding: 12px 14px; text-align: center; }
  .meta .main { font-weight: 800; letter-spacing: .5px; }
  .meta .sub { font-weight: 700; margin-top: -2px; }
  .actions { padding: 12px 14px; }

  /* ====== success popup ====== */
  .flash-overlay{ position: fixed; inset: 0; display:flex; align-items:center; justify-content:center;
    background: rgba(0,0,0,.08); z-index: 9999; padding: 16px; animation: flashFadeIn .12s ease-out; }
  .flash-card{ position: relative; background:#fff; border-radius:20px; min-width:280px; max-width:96vw;
    padding:22px 28px; box-shadow:0 10px 40px rgba(0,0,0,.12); border:1px solid #000; display:flex;
    flex-direction:column; align-items:center; gap:12px; transform:scale(.96); animation: flashPopIn .12s ease-out forwards; }
  .flash-card .icon{ width:44px; height:44px; border-radius:10px; display:grid; place-items:center; color:#fff; background:#14532d; }
  .flash-card .text{ font-weight:700; color:#000; text-align:center; }
  .flash-card .close-btn{ position:absolute; top:6px; right:10px; border:0; background:transparent; font-size:26px; line-height:1; color:#6b7280; cursor:pointer; }
  @keyframes flashPopIn { to { transform: scale(1) } }
  @keyframes flashPopOut { to { transform: scale(.96); opacity:0 } }
  @keyframes flashFadeIn { from { opacity:0 } to { opacity:1 } }
  @keyframes flashFadeOut { to { opacity:0 } }

  /* ====== confirm dialog ====== */
  .confirm-overlay{ position: fixed; inset: 0; display:none; align-items:center; justify-content:center;
    background: rgba(0,0,0,.12); z-index: 10000; padding: 16px; }
  .confirm-card{ background:#fff; border-radius:20px; border:1px solid #000; width: min(92vw, 420px);
    padding: 26px 28px; box-shadow: 0 12px 44px rgba(0,0,0,.18); text-align:center; }
  .confirm-text{ font-weight:700; color:#000; margin: 2px 0 18px; }
  .confirm-actions{ display:flex; gap:14px; justify-content:center; }
  .btn-cancel{
    min-width:120px; border-radius:9999px; padding:10px 16px;
    border:1px solid #cbd5e1; background:#9aa3ad; color:#fff; font-weight:700;
  }
  .btn-delete{
    min-width:120px; border-radius:9999px; padding:10px 16px;
    border:1px solid #14532d; background:#14532d; color:#fff; font-weight:700;
  }

  /* ====== numbered pagination (inline; no new file) ====== */
  .nasug-pagination { margin:0; display:flex; align-items:center; list-style:none; padding-left:0; }
  .nasug-pagination .page-item { margin: 0 .125rem; }
  .nasug-pagination .page-link {
    display:inline-block;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #14532d;
    border-radius: .5rem;
    padding: .375rem .6rem;
    line-height: 1;
    min-width: 36px;
    text-align: center;
    box-shadow: 0 2px 6px rgba(0,0,0,.04);
    text-decoration: none;
  }
  .nasug-pagination .page-link:hover {
    background: #f2f8f3;
    border-color: #cfe3d2;
  }
  .nasug-pagination .active .page-link {
    color: #fff;
    background: #14532d;
    border-color: #14532d;
    box-shadow: 0 2px 8px rgba(20,83,45,.25);
  }
  .nasug-pagination .disabled .page-link {
    color: #94a3b8;
    background: #fff;
    pointer-events: none;
    opacity: .7;
  }
</style>

<div class="container-fluid px-3">
  <div class="page-card">
    <div class="d-flex justify-content-between align-items-center">
      <h2 class="page-title">Certificates</h2>
      <a class="btn btn-green" href="{{ route('negosyo.certificate.designer') }}">
        <i class="bi bi-magic me-1"></i> Open Designer
      </a>
    </div>

    {{-- success / error popup --}}
    @php
      $flashType = session('error') ? 'error' : (session('success') ? 'success' : null);
      $flashMsg  = session('success') ?? session('error') ?? session('status') ?? session('message');
      if(!$flashMsg && $flashType === 'success'){ $flashMsg = 'Success!'; }
    @endphp
    @if($flashType && $flashMsg)
      <div id="flash-popup-overlay" class="flash-overlay">
        <div class="flash-card {{ $flashType }}">
          <button type="button" class="close-btn">&times;</button>
          <div class="icon">
            <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
              <path d="M20.285 6.708a1 1 0 0 1 0 1.414l-9.192 9.192a1 1 0 0 1-1.414 0L3.715 10.54a1 1 0 1 1 1.414-1.414l5.263 5.263 8.485-8.485a1 1 0 0 1 1.408 0Z" fill="currentColor"/>
            </svg>
          </div>
          <div class="text">{{ $flashMsg }}</div>
        </div>
      </div>
      <script>
        (function(){
          const overlay = document.getElementById('flash-popup-overlay'); if(!overlay) return;
          const card = overlay.querySelector('.flash-card'); const btn = overlay.querySelector('.close-btn');
          const closePopup = () => {
            overlay.style.animation='flashFadeOut .12s ease-in forwards';
            card.style.animation='flashPopOut .12s ease-in forwards';
            setTimeout(()=>overlay.remove(),140);
          };
          const t = setTimeout(closePopup, 2200);
          btn?.addEventListener('click', ()=>{ clearTimeout(t); closePopup(); });
          document.addEventListener('keydown', e => { if(e.key==='Escape'){ clearTimeout(t); closePopup(); }} );
        })();
      </script>
    @endif

    @if(($certs ?? collect())->count())
      <div class="cert-grid">
        @foreach($certs as $c)
          @php
            $imgPreview = null;
            $pdfUrl     = null;

            if ($c->pdf_path) {
                $disk = \Illuminate\Support\Facades\Storage::disk('public');

                // just in case, tanggalin leading "storage/" kung meron
                $normalizedPath = ltrim(preg_replace('#^storage/#', '', $c->pdf_path), '/');

                // full URL for the PDF (APP_URL + /storage/...)
                $pdfUrl = $disk->url($normalizedPath);

                // optional preview image
                $imgPath = 'cert_previews/' . $c->certificate_id . '.jpg';
                if ($disk->exists($imgPath)) {
                    $imgPreview = $disk->url($imgPath);
                }
            }
          @endphp

          <div class="cert-card">
            <span class="pill">Certificate</span>

            <div class="thumb">
              @if($imgPreview)
                <img loading="lazy" src="{{ $imgPreview }}" alt="Certificate Preview">
              @elseif($pdfUrl)
                <iframe class="pdf-thumb" title="Preview" loading="lazy" scrolling="no"
                        src="{{ $pdfUrl }}#page=1&view=FitH,0&zoom=page-fit&toolbar=0&navpanes=0&scrollbar=0">
                </iframe>
              @endif
            </div>

            <div class="meta">
              <div class="main">{{ strtoupper($c->title_main ?? 'CERTIFICATE') }}</div>
              <div class="sub">{{ strtoupper($c->title_sub ?? 'OF PARTICIPATION') }}</div>
            </div>

            <div class="actions">
              @if($pdfUrl)
                <a class="btn btn-green w-100 mb-2" target="_blank"
                   href="{{ $pdfUrl }}#page=1&view=Fit&zoom=page-fit">
                  <i class="bi bi-box-arrow-up-right me-1"></i> View PDF
                </a>
              @endif

              <form id="delete-form-{{ $c->certificate_id }}" method="POST" action="{{ route('negosyo.certificate.destroy', $c->certificate_id) }}">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-green w-100 btn-open-confirm"
                        data-target="delete-form-{{ $c->certificate_id }}">
                  <i class="bi bi-trash3 me-1"></i> Delete
                </button>
              </form>
            </div>
          </div>
        @endforeach
      </div>

      {{-- ===== Bottom toolbar: count + numbered pagination ===== --}}
      <div class="d-flex align-items-center justify-content-between mt-3 flex-wrap gap-2">
        <div class="text-muted small">
          Showing {{ $certs->firstItem() }} to {{ $certs->lastItem() }} of {{ $certs->total() }} results
        </div>

        @php
          $current = $certs->currentPage();
          $last    = $certs->lastPage();
          $start   = max(1, $current - 1);
          $end     = min($last, $current + 1);
          if ($current === 1) { $end = min($last, 3); }
          if ($current === $last) { $start = max(1, $last - 2); }
        @endphp
        @if($last > 1)
          <ul class="nasug-pagination">
            {{-- First («) --}}
            <li class="page-item {{ $current === 1 ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $current === 1 ? '#' : $certs->url(1) }}" aria-label="First">&laquo;</a>
            </li>
            {{-- Prev (‹) --}}
            <li class="page-item {{ $current === 1 ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $certs->previousPageUrl() ?: '#' }}" aria-label="Previous">&lsaquo;</a>
            </li>

            {{-- page numbers --}}
            @for($i = $start; $i <= $end; $i++)
              @if($i === $current)
                <li class="page-item active" aria-current="page"><span class="page-link">{{ $i }}</span></li>
              @else
                <li class="page-item"><a class="page-link" href="{{ $certs->url($i) }}">{{ $i }}</a></li>
              @endif
            @endfor

            {{-- Next (›) --}}
            <li class="page-item {{ $current === $last ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $certs->nextPageUrl() ?: '#' }}" aria-label="Next">&rsaquo;</a>
            </li>
            {{-- Last (») --}}
            <li class="page-item {{ $current === $last ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $current === $last ? '#' : $certs->url($last) }}" aria-label="Last">&raquo;</a>
            </li>
          </ul>
        @endif

        <div class="text-muted small">
          Showing {{ $certs->firstItem() }} to {{ $certs->lastItem() }} of {{ $certs->total() }} results
        </div>
      </div>
    @else
      <div class="alert alert-light border mt-3">No saved certificates yet.</div>
    @endif
  </div>
</div>

{{-- Confirm dialog --}}
<div id="confirm-overlay" class="confirm-overlay">
  <div class="confirm-card">
    <div class="confirm-text">Are you sure you want to detele this post?</div>
    <div class="confirm-actions">
      <button type="button" class="btn-cancel">Cancel</button>
      <button type="button" class="btn-delete">Delete</button>
    </div>
  </div>
</div>

<script>
(() => {
  const overlay = document.getElementById('confirm-overlay');
  const btnCancel = overlay.querySelector('.btn-cancel');
  const btnDelete = overlay.querySelector('.btn-delete');
  let pendingFormId = null;

  function openConfirm(formId){
    pendingFormId = formId;
    overlay.style.display = 'flex';
    document.body.dataset.scrollLock = '1';
    document.body.style.overflow = 'hidden';
  }
  function closeConfirm(){
    overlay.style.display = 'none';
    pendingFormId = null;
    if (document.body.dataset.scrollLock) {
      document.body.style.overflow = '';
      delete document.body.dataset.scrollLock;
    }
  }

  document.querySelectorAll('.btn-open-confirm').forEach(btn => {
    btn.addEventListener('click', () => openConfirm(btn.dataset.target));
  });
  btnCancel.addEventListener('click', closeConfirm);
  overlay.addEventListener('click', (e) => { if(e.target === overlay) closeConfirm(); });
  document.addEventListener('keydown', (e)=>{ if(e.key === 'Escape') closeConfirm(); });

  btnDelete.addEventListener('click', () => {
    if (!pendingFormId) return closeConfirm();
    const form = document.getElementById(pendingFormId);
    closeConfirm();
    form?.submit();
  });
})();
</script>
@endsection
