@extends('admin.adminlayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  .card-custom {
    max-width: 100%;
    margin: 3rem auto;
    padding: 2rem;
    border-radius: 20px;
    background: #fff;
    border: 2px solid #14532d;
    box-shadow: 0 6px 20px rgba(0,0,0,.08);
  }
  .header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }
  .header-section h2 {
    font-family: 'Georgia', serif;
    font-weight: 700;
    color: #204020;
    font-size: 24px;
    margin: 0;
  }
  .table th {
    background: #14532d !important;
    color: #fff;
    font-weight: 600;
    text-align: center;
  }
  .table td {
    text-align: center;
  }

  /* ✅ Pagination override (green style) */
  .pagination .page-item.active .page-link {
    background-color: #14532d !important;
    border-color: #14532d !important;
    color: #fff !important;
  }
  .pagination .page-link {
    color: #14532d;
    border-radius: 6px;
  }
  .pagination .page-link:hover {
    background-color: #eaf3ea;
    color: #14532d;
  }
  .pagination .page-item.disabled .page-link {
    color: #9ca3af !important;
    background-color: #f3f4f6 !important;
    border-color: #e5e7eb !important;
  }

  /* Make municipality rows clickable */
  #municipalitiesTable tbody tr.row-clickable {
    cursor: pointer;
  }
  #municipalitiesTable tbody tr.row-clickable:active {
    filter: brightness(0.95);
  }

  /* ✅ Green button style (same as screenshot) */
  .btn-green {
    background: #14532d;
    color: #fff !important;
    border: none;
    border-radius: 20px;
    padding: .45rem 1rem;
    font-size: 14px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    text-decoration: none !important;
  }
  .btn-green:hover {
    background: #0f3f24;
    color: #fff !important;
    text-decoration: none;
  }
</style>

<div class="container-fluid px-3">
  <div class="card card-custom">
    <div class="header-section">
      <h2>
        Municipality List
        @isset($province) — {{ $province->province_name }} @endisset
      </h2>

      {{-- ✅ Back to Provinces button (green style) --}}
      @isset($province)
        <a href="{{ route('admin.provinces.index', ['region_id' => $province->region_id]) }}" class="btn-green">
          <i class="bi bi-arrow-left"></i> Back to Provinces
        </a>
      @else
        <a href="{{ route('admin.provinces.index') }}" class="btn-green">
          <i class="bi bi-arrow-left"></i> Back to Provinces
        </a>
      @endisset
    </div>

    <div class="table-container">
      <table class="table table-bordered table-hover" id="municipalitiesTable">
        <thead>
          <tr>
            <th style="width:120px">#</th>
            <th>Municipality Name</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($municipalities as $mun)
            <tr class="row-clickable"
                role="button"
                data-href="{{ route('admin.negosyocenters.index', $mun->municipality_id) }}">
              <td>{{ $loop->iteration + ($municipalities->currentPage()-1)*$municipalities->perPage() }}</td>
              <td>{{ $mun->municipality_name }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="2">No municipalities found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3 d-flex justify-content-between align-items-center">
      <small class="text-muted">
        Showing {{ $municipalities->firstItem() ?? 0 }} to {{ $municipalities->lastItem() ?? 0 }} of {{ $municipalities->total() }} results
      </small>
      {{ $municipalities->links('pagination::bootstrap-5') }}
    </div>
  </div>
</div>

{{-- Make table rows clickable (navigate to Negosyo Centers) --}}
<script>
  document.querySelectorAll('#municipalitiesTable tbody tr.row-clickable').forEach(tr => {
    tr.addEventListener('click', (e) => {
      if (e.target.closest('a, button, .btn, i')) return;
      const href = tr.getAttribute('data-href');
      if (href) window.location.href = href;
    });
  });
</script>
@endsection
