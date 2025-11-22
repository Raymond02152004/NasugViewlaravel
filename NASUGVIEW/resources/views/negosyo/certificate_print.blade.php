@php
  $fontFamily = "'DejaVu Serif', serif";
  $theme  = $color ?? '#000000';
  $gold   = $gold  ?? '#d4af37';
  $border = $border ?? 'double';
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Certificate</title>
<style>
  @page { size: A4 landscape; margin: 0; }
  html, body { margin:0; padding:0; }
  * { box-sizing: border-box; page-break-inside: avoid; }

  .page {
    width: 842pt;  /* 297mm */
    height: 595pt; /* 210mm */
    position: relative;
    overflow: hidden;
    font-family: {{ $fontFamily }};
  }

  .outer {
    position: absolute;
    inset: 4pt;                /* even margin on all sides */
    padding: 0;
    border: 4pt solid {{ $gold }};
    background: #fff;
    overflow: hidden;
  }
  .inner{
    position: absolute;
    top: 8pt;
    left: 8pt;
    right: 8pt;
    bottom: 14pt;              /* extra gap from bottom gold border */
    border: 4pt {{ $border }} #333;
    padding: 24pt;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-sizing: border-box;
  }

  .logo-dti-wrap{
    text-align: center;
    margin-bottom: 14pt;
  }
  .logo-dti{
    height: 105pt;
    max-width: 280pt;
    object-fit: contain;
    display: inline-block;
  }

  .title-main{ text-align:center; font-size:28pt; font-weight:800; letter-spacing:2pt; color:{{ $theme }}; margin: 8pt 0 0; }
  .title-sub { text-align:center; font-size:14pt; font-weight:700; color:{{ $theme }}; margin: 2pt 0 10pt; }
  .presented { text-align:center; font-size:12pt; margin: 10pt 0 4pt; color:#333; }

  .desc-text {
    text-align:center;
    font-size:12pt;
    margin-top:10pt;
    color:#333;
  }

  .sigs{ display:flex; justify-content:space-between; align-items:flex-end; gap:18pt; margin-top:10pt; flex-wrap:nowrap; }
  .sig{ flex:1 1 0; text-align:center; min-width: 0; }
  .sig .sig-img{ height:54pt; object-fit:contain; display:block; margin:0 auto; }
  .sig .line{ width:80%; border-top:1.3pt solid #000; margin:6pt auto 4pt; }
  .sig .name{ font-weight:700; font-size:10.5pt; margin:0; }
  .sig .title{ font-size:10pt; margin:0; color:#333; }

  img { max-width: 100%; height: auto; }
</style>
</head>
<body>
  <div class="page">
    <div class="outer">
      <div class="inner">

        {{-- DTI Logo at the top --}}
        <div class="logo-dti-wrap">
          @if(!empty($dti_logo_src))
            <img class="logo-dti" src="{{ $dti_logo_src }}" alt="DTI Logo">
          @else
            <span>DTI Logo</span>
          @endif
        </div>

        <div>
          <div class="title-main">CERTIFICATE</div>
          <div class="title-sub">OF PARTICIPATION</div>

          <div class="presented">{{ $presented }}</div>

          <div class="desc-text">
            for her active participation in cluster training activity entitled
          </div>
        </div>

        {{-- Removed signature block in the middle --}}

        {{-- Signature block fixed at the bottom (auto from database) --}}
        <div style="position: absolute; bottom: 40pt; left: 0; width: 100%; text-align: center;">
          <div style="font-weight: bold; font-size: 14pt;">
            {{ $provincial_director ?? 'Provincial Director' }}
          </div>
          <div style="font-size: 11pt;">Provincial Director</div>
          <div style="font-size: 10pt;">DTI Batangas</div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>
