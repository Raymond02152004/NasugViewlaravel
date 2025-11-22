@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
  :root{ --gold:#d4af37; --theme:#000; }
  body{ background:#eef6ee; }

  .card-designer{
    max-width:1200px; margin:16px auto; background:#fff;
    border:2px solid #14532d; border-radius:16px; box-shadow:0 6px 24px rgba(0,0,0,.06);
  }
  .card-designer .card-header{
    display:flex; align-items:center; justify-content:space-between; gap:12px;
    padding:14px 18px; border-bottom:1px solid #e7efe7;
  }
  .title{ margin:0; font:700 26px Georgia,serif; color:#204020; }

  .btn-green{ background:#14532d; color:#fff; border:none; border-radius:12px; padding:.55rem 1rem; font-weight:700 }
  .btn-green.btn-sm{ padding:.35rem .7rem; border-radius:10px; font-weight:700 }
  .btn-green:hover{ background:#0f3f24; color:#fff }
  .btn-green i{ color:#fff }

  .btn-outline-success, .btn-outline-secondary, .btn-outline-danger{
    background:#14532d !important; color:#fff !important; border-color:#14532d !important;
  }
  .btn-outline-success:hover, .btn-outline-secondary:hover, .btn-outline-danger:hover{
    background:#0f3f24 !important; color:#fff !important; border-color:#0f3f24 !important;
  }

  .card-body{ padding:16px; }
  .logo-row, .sig-row{ border:1px dashed #cbd5e1; border-radius:10px; padding:10px; margin-bottom:10px; }
  .section-title{ font-weight:700; color:#204020; margin:4px 0 10px }

  /* Preview box */
  .viewport{ background:#f8fcf8; border:1px solid #e5e7eb; border-radius:12px; padding:16px; overflow:auto; height:68vh }
  .scale{ transform-origin: top left; display:inline-block; }

  /* Certificate canvas */
  .outer{ width:1100px; background:#fff; border:10px solid var(--gold); padding:10px; border-radius:6px; }
  .inner{ border:4px var(--border-style, double) #333; padding:34px; border-radius:2px; }
  .logos{ display:flex; justify-content:space-between; align-items:center }
  .logo-box{ width:240px; height:110px; border:1px dashed #bbb; display:flex; align-items:center; justify-content:center; overflow:hidden; background:#fafafa }
  .logo-box.center{ width:300px; margin:0 auto; }
  .logo-box img{ max-width:100%; max-height:100%; object-fit:contain }

  .logo-dti-wrap{ text-align:center; margin-bottom:14px; }
  .logo-dti{ height:80px; max-width:260px; object-fit:contain; display:inline-block; }

  .title-main{ font-size:44px; font-weight:800; letter-spacing:2px; text-align:center; margin:6px 0; color:var(--theme) }
  .title-sub{ font-size:18px; font-weight:700; text-align:center; margin:-6px 0 12px; color:var(--theme) }
  .presented{ text-align:center; margin:12px 0; color:#333 }
  .desc-text{ text-align:center; margin-top:18px; color:#333 }

  .sigs{ display:flex; gap:24px; justify-content:space-between; align-items:flex-end; margin-top:26px; flex-wrap:wrap }
  .sig{ flex:1 1 0; text-align:center; min-width:230px }
  .sig .sig-img{ height:90px; object-fit:contain }
  .sig .line{ width:80%; border-top:2px solid #000; margin:8px auto 6px }
  .sig .nm{ font-weight:700 }
  .sig .ttl{ color:#333 }

  /* --- success popup (CENTERED) --- */
  .flash-overlay{
    position: fixed;
    inset: 0;
    display: none;              /* i-on via JS */
    place-items: center;        /* centers both axes */
    background: rgba(0,0,0,.08);
    z-index: 9999;
    padding: 16px;
    animation: fadeIn .25s ease;
  }
  .flash-card{
    background: #fff;
    border: 1px solid #111;
    border-radius: 16px;
    width: min(90vw, 420px);
    max-width: 420px;
    padding: 22px 24px;
    box-shadow: 0 10px 40px rgba(0,0,0,.12);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    transform: scale(.96);
    opacity: 0;
    animation: popupScale .22s ease .05s forwards;
  }
  .flash-card .icon{
    width: 48px; height: 48px; border-radius: 12px;
    display: grid; place-items: center;
    color: #fff; background: #14532d;
  }
  .flash-card .text{ font-weight: 700; color: #000; text-align: center; }

  @keyframes fadeIn {
    from { background: rgba(0,0,0,0); }
    to   { background: rgba(0,0,0,.08); }
  }
  @keyframes popupScale {
    from { transform: scale(.96); opacity: 0; }
    to   { transform: scale(1);   opacity: 1; }
  }
</style>

<div class="card card-designer">
  <div class="card-header">
    <h2 class="title">Certificate Designer</h2>
    <div class="d-flex gap-2">
      <a href="{{ route('negosyo.certificate') }}" class="btn btn-green">
        <i class="bi bi-arrow-left"></i> Back
      </a>
    </div>
  </div>

  <div class="card-body">
    {{-- CONTROLS --}}
    <div class="section-title">Details</div>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Theme Color</label>
        <input id="inpColor" type="color" class="form-control form-control-color p-0" value="#000000">
      </div>
      <div class="col-md-6">
        <label class="form-label">Border Color</label>
        <input id="inpGold" type="color" class="form-control form-control-color p-0" value="#d4af37">
      </div>
      <div class="col-12">
        <label class="form-label">Presented Line</label>
        <input id="inpPresented" class="form-control" value="This certificate is awarded to">
      </div>
      <div class="col-md-6">
        <label class="form-label">Border Style</label>
        <select id="inpBorder" class="form-select">
          <option value="double" selected>Double</option>
          <option value="solid">Solid</option>
          <option value="dashed">Dashed</option>
        </select>
      </div>
    </div>

    {{-- PREVIEW --}}
    <div class="section-title mt-4">Live Preview</div>
    <div class="viewport" id="viewport">
      <div class="scale" id="scale">
        <div id="certCanvas" class="outer" style="--gold:#d4af37">
          <div class="inner" id="innerBorder" style="--border-style:double">

            <div class="logo-dti-wrap">
              <img class="logo-dti" src="{{ asset('img/DTI LOGO.png') }}" alt="DTI Logo">
            </div>

            <div>
              <div class="title-main">CERTIFICATE</div>
              <div class="title-sub">OF PARTICIPATION</div>

              <div id="pPresented" class="presented">This certificate is awarded to</div>

              <div class="desc-text">for her active participation in cluster training activity entitled</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Hidden input for signup_id --}}
    <input type="hidden" id="signupId" value="{{ $signup->signup_id ?? '' }}">
    <div class="d-flex justify-content-end mt-3">
      <button id="btnSave" class="btn btn-green">
        <i class="bi bi-save2 me-1"></i> Save
      </button>
    </div>
  </div>
</div>

<!-- Success popup (centered) -->
<div id="save-flash" class="flash-overlay" role="status" aria-live="polite">
  <div class="flash-card">
    <div class="icon">
      <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
        <path d="M20.285 6.708a1 1 0 0 1 0 1.414l-9.192 9.192a1 1 0 0 1-1.414 0L3.715 10.54a1 1 0 1 1 1.414-1.414l5.263 5.263 8.485-8.485a1 1 0 0 1 1.408 0Z" fill="currentColor"/>
      </svg>
    </div>
    <div id="save-flash-text" class="text">Created Successfully!</div>
  </div>
</div>

<script>
(() => {
  const $ = s => document.querySelector(s);
  const setText = (sel, v) => $(sel).textContent = v;
  const setSrc  = (sel, v) => $(sel).setAttribute('src', v || '');

  /* Fit preview to width of viewport (maintain full certificate, allow vertical scroll if needed) */
  const scaleEl = $('#scale'), viewport = $('#viewport'), canvas = $('#certCanvas');
  const fit = () => {
    if (!canvas) return;

    const availableW = viewport.clientWidth - 24;
    const actualW    = canvas.offsetWidth  || 1;

    const z = Math.min(1, availableW / actualW);

    scaleEl.style.transform = `scale(${z})`;
  };
  new ResizeObserver(fit).observe(viewport);
  if (canvas) {
    new ResizeObserver(fit).observe(canvas); // re-fit when content height changes
  }
  window.addEventListener('load', () => setTimeout(fit, 0));

  /* Bind controls */
  $('#inpColor').addEventListener('input', e => {
    document.documentElement.style.setProperty('--theme', e.target.value);
    document.querySelector('.title-main').style.color = e.target.value;
    document.querySelector('.title-sub').style.color  = e.target.value;
  });
  $('#inpGold').addEventListener('input', e => {
    $('#certCanvas').style.setProperty('--gold', e.target.value);
  });
  $('#inpBorder').addEventListener('change', e => {
    $('#innerBorder').style.setProperty('--border-style', e.target.value);
  });
  const bind = (i, o) => { $(i).addEventListener('input', e => setText(o, e.target.value)); setText(o, $(i).value); };
  bind('#inpPresented', '#pPresented');

  /* SAVE */
  const payload = () => {
    return {
      presented:   $('#inpPresented').value,
      color:       $('#inpColor').value,
      gold:        $('#inpGold').value,
      border:      $('#inpBorder').value,
      signup_id:   $('#signupId').value
    };
  };

  document.getElementById('btnSave').addEventListener('click', async () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    try{
      const res = await fetch('{{ route('negosyo.certificate.save') }}', {
        method:'POST',
        headers:{
          'Content-Type':'application/json',
          'Accept':'application/json',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify(payload())
      });
      const data = await res.json().catch(() => ({}));
      if(!res.ok || !data.ok) {
        const msg = data.message || (data.errors ? JSON.stringify(data.errors) : `HTTP ${res.status}`);
        throw new Error(msg);
      }

      // Show success popup then redirect
      const overlay = document.getElementById('save-flash');
      const textEl  = document.getElementById('save-flash-text');
      textEl.textContent = 'Created Successfully!';
      overlay.style.display = 'grid';   // grid => centered

      setTimeout(() => {
        window.location.href = "{{ route('negosyo.certificate') }}";
      }, 1600);

    }catch(err){
      alert('Error: ' + err.message);
    }
  });
})();
</script>
@endsection
