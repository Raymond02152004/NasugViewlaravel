@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
  body {
    background-color: #d0e7cc;
    overflow-x: hidden;
  }
  .card-custom {
    max-width: 100%;
    margin: 3rem auto;
    padding: 3rem 2rem;
    border-radius: 32px;
    background-color: #ffffff;
    border: 2px solid #14532d;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    position: relative;
  }
  .card-custom h2 {
    font-family: 'Georgia', serif;
    font-weight: 700;
    color: #204020;
    font-size: 28px;
  }
  .search-box {
    max-width: 300px;
    font-family: 'Georgia', serif;
    font-size: 15px;
    padding: 8px 12px;
    border: 2px solid #14532d;
    border-radius: 8px;
    width: 100%;
  }
  .table th {
    background-color: #14532d !important;
    color: #ffffff;
    font-weight: 600;
    font-family: 'Georgia', serif;
    text-align: center;
    padding: 14px;
    font-size: 15px;
  }
  .table td {
    font-family: 'Georgia', serif;
    font-size: 14px;
    padding: 12px;
  }
  .table-hover tbody tr:hover {
    background-color: #f1f5f1;
  }

  /* === Pagination (NasugView style) === */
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
  <div class="card card-custom">

    <!-- 🔁 Header + Search -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
      <h2 class="mb-2 mb-md-0">Business List</h2>
      <input type="text" id="searchInput" class="search-box" placeholder="Search business...">
    </div>

    @if(!empty($businesses) && $businesses->count())
    <div class="table-responsive">
      <table class="table table-bordered table-hover" id="businessTable">
        <thead>
          <tr>
            <th>Business Name</th>
            <th>Business Type</th>
            <th>Business Address</th>
          </tr>
        </thead>
        <tbody>
          @foreach($businesses as $biz)
          <tr>
            <td>{{ $biz->business_name }}</td>
            <td>{{ $biz->business_line }}</td>
            <td>{{ $biz->business_address }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- ✅ Pagination toolbar -->
    <div class="d-flex align-items-center justify-content-between mt-3 flex-wrap gap-2">
      <div class="text-muted small">
        Showing {{ $businesses->firstItem() }} to {{ $businesses->lastItem() }} of {{ $businesses->total() }} results
      </div>

      @php
        $current = $businesses->currentPage();
        $last    = $businesses->lastPage();
        $start = max(1, $current - 1);
        $end   = min($last, $current + 1);
        if ($current === 1) { $end = min($last, 3); }
        if ($current === $last) { $start = max(1, $last - 2); }
      @endphp
      @if($last > 1)
        <ul class="nasug-pagination">
          {{-- First («) --}}
          <li class="page-item {{ $current === 1 ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $current === 1 ? '#' : $businesses->url(1) }}" aria-label="First">&laquo;</a>
          </li>
          {{-- Prev (‹) --}}
          <li class="page-item {{ $current === 1 ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $businesses->previousPageUrl() ?: '#' }}" aria-label="Previous">&lsaquo;</a>
          </li>

          {{-- page numbers --}}
          @for($i = $start; $i <= $end; $i++)
            @if($i === $current)
              <li class="page-item active" aria-current="page"><span class="page-link">{{ $i }}</span></li>
            @else
              <li class="page-item"><a class="page-link" href="{{ $businesses->url($i) }}">{{ $i }}</a></li>
            @endif
          @endfor

          {{-- Next (›) --}}
          <li class="page-item {{ $current === $last ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $businesses->nextPageUrl() ?: '#' }}" aria-label="Next">&rsaquo;</a>
          </li>
          {{-- Last (») --}}
          <li class="page-item {{ $current === $last ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $current === $last ? '#' : $businesses->url($last) }}" aria-label="Last">&raquo;</a>
          </li>
        </ul>
      @endif
    </div>
    @else
      <div class="alert alert-warning mt-3">No business records found.</div>
    @endif
  </div>
</div>

<script>
  $(document).ready(function () {
    $('#searchInput').on('input', function () {
      const value = $(this).val().toLowerCase().trim();
      $('#businessTable tbody tr').each(function () {
        const row = $(this).text().toLowerCase();
        $(this).toggle(row.includes(value));
      });
    });
  });
</script>
@endsection
  