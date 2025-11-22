@extends('admin.adminlayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  body{overflow-x:hidden;min-height:100vh;margin:0;padding:0}
  .card-custom{max-width:100%;margin:3rem auto;padding:3rem 2rem;border-radius:32px;background:#fff;border:2px solid #14532d;box-shadow:0 8px 30px rgba(0,0,0,.12)}
  .header-section{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;margin-bottom:20px}
  .header-section h2{font-family:'Georgia',serif;font-weight:700;color:#204020;font-size:28px;margin:0}
  .search-box{width:100%;max-width:300px;font-family:'Georgia',serif;font-size:15px;padding:.45rem .9rem;border:2px solid #14532d;border-radius:8px;line-height:1.2}
  .table th{background:#14532d !important;color:#fff;font-weight:600;font-family:'Georgia',serif;text-align:center;padding:14px;font-size:15px}
  .table td{font-family:'Georgia',serif;font-size:14px;padding:12px;vertical-align:middle}
  .table-hover tbody tr:nth-child(even){background:#fbfbfb}
  .table-hover tbody tr:hover{background:#f1f5f1}
  .table-container{display:block;overflow-x:auto}
  .no-row{text-align:center;font-family:'Georgia',serif;font-size:16px;font-weight:bold;color:#4b604b;background:#f9f9f9;padding:20px}
  .btn-green{background:#14532d;color:#fff;border:2px solid #14532d;padding:.32rem .75rem;border-radius:8px;font-size:14px;font-family:'Georgia',serif;line-height:1.2;display:inline-flex;align-items:center;gap:.35rem}
  .btn-green:hover{background:#0f3f24;color:#fff;border-color:#0f3f24}
  .btn-green:active{transform:translateY(1px)}
  .btn-green i{font-size:1rem;line-height:1}
  .pagination .page-item.active .page-link{background-color:#14532d !important;border-color:#14532d !important;color:#fff !important}
  .pagination .page-link{color:#14532d;border-radius:6px}
  .pagination .page-link:hover{background-color:#eaf3ea;color:#14532d}
  .pagination .page-item.disabled .page-link{color:#9ca3af !important;background-color:#f3f4f6 !important;border-color:#e5e7eb !important}
  .modal-wide .modal-dialog{ max-width:980px; }
  .modal-wide .modal-content{ border-radius:14px;overflow:hidden }
  .modal-wide .modal-header{padding:.9rem 1.25rem;border-bottom:1px solid #eef2f1}
  .modal-wide .modal-title{font-weight:800;color:#0f3f24}
  .modal-wide .modal-body{padding:.9rem 1.25rem;max-height:calc(100vh - 240px);overflow:auto}
  .modal-wide .modal-footer{padding:.8rem 1.25rem;border-top:1px solid #eef2f1}
  @media (min-width: 1200px){ #addNegosyoCenterModal.show .modal-dialog{ margin-left:auto;margin-right: 3rem; } }
  @media (min-width: 1400px){ #addNegosyoCenterModal.show .modal-dialog{ margin-right: 10rem; } }
</style>

<div class="container-fluid px-3">
  <div class="card card-custom">
    <div class="header-section">
      <h2>Region List</h2>
      <div class="d-flex align-items-center gap-2">
        <input type="text" id="regionSearch" class="search-box" placeholder="Search regions...">
        <button type="button" class="btn btn-green" data-bs-toggle="modal" data-bs-target="#addNegosyoCenterModal">
          <i class="bi bi-plus-circle"></i>
          <span>Add Negosyo Center</span>
        </button>
      </div>
    </div>

    <div class="table-container">
      <table class="table table-bordered table-hover" id="regionsTable">
        <thead>
          <tr>
            <th style="width:120px">#</th>
            <th style="width:420px">Region Description</th>
            <th>Region Name</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($regions as $region)
            <tr class="row-clickable" role="button"
                data-href="{{ route('admin.provinces.index', ['region_id' => $region->region_id]) }}">
              <td class="text-center">
                {{ $loop->iteration + ($regions->currentPage()-1) * $regions->perPage() }}
              </td>
              <td class="fw-semibold">{{ $region->region_description }}</td>
              <td>{{ $region->region_name }}</td>
            </tr>
          @empty
            <tr class="no-row"><td colspan="3">No regions found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3 d-flex justify-content-between align-items-center">
      <small class="text-muted">
        Showing {{ $regions->firstItem() ?? 0 }} to {{ $regions->lastItem() ?? 0 }} of {{ $regions->total() }} results
      </small>
      {{ $regions->links('pagination::bootstrap-5') }}
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
      <div class="alert alert-danger mt-3">
        <ul class="mb-0">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif
  </div>
</div>

{{-- ============ ADD NEGOSYO CENTER MODAL ============ --}}
<div class="modal fade modal-wide" id="addNegosyoCenterModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('admin.negosyo-centers.store') }}">
      @csrf

      <div class="modal-header">
        <h5 class="modal-title">Add Negosyo Center</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        {{-- TOP ROW: Region / Province / Municipality --}}
        <div class="row g-3">
          <div class="col-12 col-lg-4">
            <label class="form-label">Region</label>
            <select id="regionDropdown" class="form-select" required>
              <option value="">-- Select Region --</option>
              @foreach($regions as $r)
                <option value="{{ $r->region_id }}">{{ $r->region_name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12 col-lg-4">
            <label class="form-label">Province</label>
            <select id="provinceDropdown" class="form-select" required>
              <option value="">-- Select Province --</option>
            </select>
          </div>
          <div class="col-12 col-lg-4">
            <label class="form-label">Municipality</label>
            <select name="municipality_id" id="municipalityDropdown" class="form-select" required>
              <option value="">-- Select Municipality --</option>
            </select>
          </div>
        </div>

        <div class="mt-3">
          <label class="form-label">Center Name</label>
          <input type="text" name="center_name" class="form-control" placeholder="e.g., Nasugbu Negosyo Center" required>
        </div>

        <div class="mt-3">
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control" placeholder="Street, Barangay, Municipality, Province" required>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-12 col-lg-6">
            <label class="form-label">Negosyo Center Business Councilors</label>
            <input type="text" name="business_councilors" class="form-control" placeholder="e.g., Juan Dela Cruz">
          </div>
          <div class="col-12 col-lg-6">
            <label class="form-label">Provincial Director</label>
            <input type="text" name="provincial_director" class="form-control" placeholder="e.g., Provincial Director Name">
          </div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-12 col-lg-6">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact_number" class="form-control" placeholder="e.g., 09XX-XXX-XXXX">
          </div>
          <div class="col-12 col-lg-6">
          <label class="form-label">Email Address</label>
          <input type="email" name="email_address" class="form-control" placeholder="name@example.com">
          </div>
        </div>
      </div>

      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-green">
          <i class="bi bi-check-circle"></i> Save
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ✅ SUCCESS MODAL --}}
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px">
      <div class="modal-header" style="border-bottom:0">
        <h5 class="modal-title">
          <i class="bi bi-check-circle-fill" style="font-size:1.25rem;color:#16a34a"></i>
          <span class="ms-2">Added successfully!</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-0">
        The Negosyo Center record has been saved and the email has been sent.
      </div>
      <div class="modal-footer" style="border-top:0">
        <button type="button" class="btn btn-green" data-bs-dismiss="modal">
          <i class="bi bi-check2"></i> OK
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  // Row click → go to provinces page
  document.querySelectorAll('#regionsTable tbody tr.row-clickable').forEach(tr=>{
    tr.addEventListener('click',e=>{
      if(e.target.closest('a,button,.btn,i')) return;
      const href=tr.getAttribute('data-href');
      if(href) window.location.href=href;
    });
  });

  // Search filter
  const searchInput=document.getElementById('regionSearch');
  const rows=[...document.querySelectorAll('#regionsTable tbody tr')];
  function filterRows(v){
    const q=v.trim().toLowerCase();
    rows.forEach(row=>{
      const text=row.innerText.toLowerCase();
      row.style.display=text.indexOf(q)>-1?'':'none';
    });
  }
  searchInput?.addEventListener('input',e=>filterRows(e.target.value));
  window.addEventListener('DOMContentLoaded',()=>filterRows(searchInput?.value||''));

  // Cascading Region → Province → Municipality
  const regionDropdown=document.getElementById('regionDropdown');
  const provinceDropdown=document.getElementById('provinceDropdown');
  const municipalityDropdown=document.getElementById('municipalityDropdown');

  const apiProvincesURL = "{{ route('admin.api.provinces') }}";
  const apiMunicipalitiesURL = "{{ route('admin.api.municipalities') }}";

  regionDropdown?.addEventListener('change', async function(){
    const regionId=this.value;
    provinceDropdown.innerHTML='<option value="">-- Select Province --</option>';
    municipalityDropdown.innerHTML='<option value="">-- Select Municipality --</option>';
    if(regionId){
      const res=await fetch(`${apiProvincesURL}?region_id=${regionId}`);
      const provinces=await res.json();
      provinces.forEach(p=>{
        provinceDropdown.insertAdjacentHTML('beforeend',
          `<option value="${p.province_id}">${p.province_name}</option>`);
      });
    }
  });

  provinceDropdown?.addEventListener('change', async function(){
    const provinceId=this.value;
    municipalityDropdown.innerHTML='<option value="">-- Select Municipality --</option>';
    if(provinceId){
      const res=await fetch(`${apiMunicipalitiesURL}?province_id=${provinceId}`);
      const mun=await res.json();
      mun.forEach(m=>{
        municipalityDropdown.insertAdjacentHTML('beforeend',
          `<option value="${m.municipality_id}">${m.municipality_name}</option>`);
      });
    }
  });

  // ✅ Show success modal on flash
  @if(session('success'))
    document.addEventListener('DOMContentLoaded', function () {
      const m = new bootstrap.Modal(document.getElementById('successModal'));
      m.show();
    });
  @endif
</script>
@endsection
