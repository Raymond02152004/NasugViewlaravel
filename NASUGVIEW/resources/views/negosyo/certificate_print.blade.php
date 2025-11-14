@php
  $fontFamily = "'DejaVu Serif', serif";
  $theme  = $color ?? '#000000';
  $gold   = $gold  ?? '#d4af37';
  $border = $border ?? 'double';
  $sigs   = $signatories ?? [];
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
    position: absolute; left: 0; top: 0;
    width: calc(100% - 8pt); height: calc(100% - 8pt);
    padding: 0; border: 4pt solid {{ $gold }};
    background: #fff; overflow: hidden;
  }
  .inner{
    height: 100%;
    border: 4pt {{ $border }} #333;
    padding: 26pt;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .logos{ display:flex; justify-content:space-between; align-items:center; gap: 10pt; }
  .logo{ height: 62pt; max-width: 210pt; object-fit: contain; display:block; }
  .logo.center{ height: 68pt; max-width: 260pt; margin:0 auto; }

  .title-main{ text-align:center; font-size:28pt; font-weight:800; letter-spacing:2pt; color:{{ $theme }}; margin: 8pt 0 0; }
  .title-sub { text-align:center; font-size:14pt; font-weight:700; color:{{ $theme }}; margin: 2pt 0 10pt; }
  .presented { text-align:center; font-size:12pt; margin: 10pt 0 4pt; color:#333; }
  .name-line{ width:60%; border-top:1.6pt solid #000; margin:10pt auto 0; }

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

        {{-- Logos: center if only one, left/right if both --}}
        <div class="logos">
          @php
            $hasLeft = !empty($logo_left_url);
            $hasRight = !empty($logo_right_url);
            $hasCenter = !empty($logo_center_url);
          @endphp
          @if($hasCenter || ($hasLeft xor $hasRight))
            <img class="logo center" src="{{ $logo_center_url ?? $logo_left_url ?? $logo_right_url }}" alt="Logo">
          @else
            @if($hasLeft)
              <img class="logo" src="{{ $logo_left_url }}" alt="Left Logo">
            @endif
            @if($hasRight)
              <img class="logo" src="{{ $logo_right_url }}" alt="Right Logo">
            @endif
          @endif
        </div>

        <div>
          <div class="title-main">CERTIFICATE</div>
          <div class="title-sub">OF PARTICIPATION</div>

          <div class="presented">{{ $presented }}</div>
          <div class="name-line"></div>

          <div class="desc-text">
            for her active participation in cluster training activity entitled
          </div>
        </div>

        {{-- Removed signature block in the middle --}}

        {{-- Signature block fixed at the bottom --}}
        <div style="position: absolute; bottom: 40pt; left: 0; width: 100%; text-align: center;">
          <div style="border-top: 2px solid #222; width: 60%; margin: 0 auto 2px auto;"></div>
          <div style="font-weight: bold; font-size: 12pt;">John Raymond N. Matalog</div>
          <div style="font-size: 10pt;">Provincial</div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>
