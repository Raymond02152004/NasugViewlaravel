@extends('admin.adminlayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  .card-custom {
    max-width: 100%;
    margin: 3rem auto;
    padding: 2rem;
    border-radius: 32px;
    background: #fff;
    border: 2px solid #14532d;
    box-shadow: 0 8px 30px rgba(0,0,0,.12);
  }
  .header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: .75rem;
    margin-bottom: 18px;
  }
  .header-section h2 {
    font-family: 'Georgia', serif;
    font-weight: 700;
    color: #204020;
    font-size: 28px;
    margin: 0;
  }
  .btn-green {
    background: #14532d;
    color: #fff !important;
    border: none;
    border-radius: 20px;
    padding: .45rem 1rem;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Georgia', serif;
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    text-decoration: none !important;
    transition: all .2s ease-in-out;
  }
  .btn-green:hover {
    background: #0f3f24;
    color: #fff !important;
    text-decoration: none;
  }
  .btn-green.btn-sm {
    padding: .3rem .7rem;
    font-size: 13px;
  }
  .form-label {
    margin-bottom: 4px;
    font-size: 14px;
    color: #204020;
    font-weight: 600;
  }
  .form-control, .form-select {
    border-radius: 10px;
    border: 1px solid #cfd8cf;
    padding: .65rem .9rem;
    font-size: 15px;
  }
  .form-control[readonly], .form-control:disabled {
    background: #f6faf6;
    color: #37483a;
    border-color: #dfe7df;
    cursor: not-allowed;
  }
  .table thead th {
    background: #14532d !important;
    color: #fff;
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
    vertical-align: middle;
  }
  .table-hover tbody tr:nth-child(even) { background: #fbfbfb }
  .table-hover tbody tr:hover { background: #f1f5f1 }
  .table th:nth-child(1), .table td:nth-child(1) { width: 80px }
  .table th:nth-child(2), .table td:nth-child(2) { width: 42% }
  .table th:nth-child(3), .table td:nth-child(3) { width: 33% }
  .table th:nth-child(4), .table td:nth-child(4) { width: 200px }
  .pagination .page-item.active .page-link {
    background-color: #14532d !important;
    border-color: #14532d !important;
    color: #fff !important;
  }
  .pagination .page-link {
    color: #14532d;
    border-radius: 8px;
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
  a, a:hover, a:focus { text-decoration: none }
</style>

<div class="container-fluid px-3">
  <div class="card card-custom">

    @if (isset($center))
      {{-- Single center view --}}
      <div class="header-section">
        <h2>{{ $center->center_name }}</h2>
        <a href="{{ route('admin.negosyocenters.index', $center->municipality_id) }}" class="btn-green">
          <i class="bi bi-arrow-left"></i> Back to List
        </a>
      </div>
      <div class="text-muted mb-2">
        Negosyo Center – {{ optional($center->municipality)->municipality_name ?? 'Municipality: N/A' }}
      </div>
      <hr class="my-3">

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Address</label>
          <input class="form-control" value="{{ $center->address ?: '—' }}" readonly>
        </div>
        <div class="col-lg-6">
          <label class="form-label">Negosyo Center Business Councilors</label>
          <input class="form-control" value="{{ $center->business_councilors ?: '—' }}" readonly>
        </div>
        <div class="col-lg-6">
          <label class="form-label">Provincial Director</label>
          <input class="form-control" value="{{ $center->provincial_director ?: '—' }}" readonly>
        </div>
        <div class="col-lg-6">
          <label class="form-label">Contact Number</label>
          <input class="form-control" value="{{ $center->contact_number ?: '—' }}" readonly>
        </div>
        <div class="col-lg-6">
          <label class="form-label">Email Address</label>
          <input class="form-control" value="{{ $center->email_address ?: '—' }}" readonly>
        </div>
      </div>

    @else
      {{-- List view --}}
      <div class="header-section">
        <h2>Negosyo Centers – {{ $municipality->municipality_name }}</h2>
        <a href="{{ route('admin.municipalities.index', ['province_id' => $municipality->province_id]) }}" class="btn-green">
          <i class="bi bi-arrow-left"></i> Back to Municipalities
        </a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle" id="centersTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Negosyo Center Name</th>
              <th>Negosyo Center Business Councilors</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($centers as $c)
              <tr>
                <td class="text-center">{{ $loop->iteration + ($centers->currentPage()-1) * $centers->perPage() }}</td>
                <td class="fw-semibold text-truncate" style="max-width:420px">{{ $c->center_name }}</td>
                <td class="text-truncate" style="max-width:360px">{{ $c->business_councilors ?: '—' }}</td>
                <td class="text-center d-flex gap-2 justify-content-center">
                  <a href="{{ route('admin.negosyo-centers.show', $c->negosyo_center_id) }}" class="btn-green btn-sm">
                    <i class="bi bi-eye"></i> View
                  </a>
                  <button type="button"
                          class="btn-green btn-sm"
                          data-bs-toggle="modal"
                          data-bs-target="#editCenterModal-{{ $c->negosyo_center_id }}">
                    <i class="bi bi-pencil-square"></i> Update
                  </button>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center py-4">No centers found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-2 d-flex justify-content-between align-items-center">
        <small class="text-muted">
          Showing {{ $centers->firstItem() ?? 0 }} to {{ $centers->lastItem() ?? 0 }} of {{ $centers->total() }} results
        </small>
        {{ $centers->links('pagination::bootstrap-5') }}
      </div>

      {{-- Edit modals --}}
      @foreach ($centers as $c)
        <div class="modal fade" id="editCenterModal-{{ $c->negosyo_center_id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <form class="modal-content" method="POST" action="{{ route('admin.negosyo-centers.update', $c->negosyo_center_id) }}">
              @csrf
              @method('PUT')

              <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Negosyo Center</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label">Center Name</label>
                    <input type="text" name="center_name" class="form-control"
                           value="{{ old('center_name', $c->center_name) }}"
                           placeholder="e.g., Nasugbu Negosyo Center">
                  </div>

                  <div class="col-12">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control"
                           value="{{ old('address', $c->address) }}"
                           placeholder="Street, Barangay, Municipality, Province" required>
                  </div>

                  <div class="col-lg-6">
                    <label class="form-label">Negosyo Center Business Councilors</label>
                    <input type="text" name="business_councilors" class="form-control"
                           value="{{ old('business_councilors', $c->business_councilors) }}"
                           placeholder="e.g., Juan Dela Cruz">
                  </div>

                  <div class="col-lg-6">
                    <label class="form-label">Provincial Director</label>
                    <input type="text" name="provincial_director" class="form-control"
                           value="{{ old('provincial_director', $c->provincial_director) }}"
                           placeholder="e.g., Provincial Director Name">
                  </div>

                  <div class="col-lg-6">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" class="form-control"
                           value="{{ old('contact_number', $c->contact_number) }}"
                           placeholder="e.g., 09XX-XXX-XXXX">
                  </div>

                  <div class="col-lg-6">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email_address" class="form-control"
                           value="{{ old('email_address', $c->email_address) }}"
                           placeholder="name@example.com" required>
                  </div>
                </div>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn-green">
                  <i class="bi bi-check-circle"></i> Save changes
                </button>
              </div>
            </form>
          </div>
        </div>
      @endforeach
    @endif
  </div>
</div>

{{-- Success modal --}}
<div class="modal fade" id="updateSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px">
      <div class="modal-header border-0">
        <h5 class="modal-title" style="color:#14532d;font-weight:800">
          <i class="bi bi-check-circle-fill me-2"></i>Update Successful
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-0">
        <p class="mb-0">{{ session('success') ?? 'Changes have been saved.' }}</p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn-green" data-bs-dismiss="modal">
          <i class="bi bi-check2 me-1"></i> OK
        </button>
      </div>
    </div>
  </div>
</div>

@if(session('success'))
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const el = document.getElementById('updateSuccessModal');
      if (el) new bootstrap.Modal(el, {backdrop:'static'}).show();
    });
  </script>
@endif
@endsection

