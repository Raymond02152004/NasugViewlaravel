@extends('negosyo.negosyolayout')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
  body { background-color: #d0e7cc; overflow-x: hidden; }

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
    vertical-align: middle;
  }
  .table-hover tbody tr:hover { background-color: #f1f5f1; }

  .btn-view { border: 2px solid #14532d; color: #14532d; }
  .btn-view:hover { background: #14532d; color: #fff; }

  /* Left-align ONLY the business view modal */
  #viewBusinessModal .modal-dialog {
    max-width: 80%;
    margin-left: 18%;
    margin-right: auto;
    margin-top: 5%;
  }

  .doc-preview {
    width: 100%;
    height: 260px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fafafa;
    overflow: hidden;
  }
  .doc-preview img {
    max-width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
  }

  .modal-body .row { margin: 0; }
  .modal-body .col-md-6 { padding: 0 15px; }
  .modal-body .col-md-6 .p-3 { padding: 15px; }
  .modal-body .col-md-6:first-child { margin-right: 15px; }

  /* ========= Shared small popup styling (confirm + result) ========= */
  #confirmActionModal .modal-content,
  #resultActionModal .modal-content {
    border-radius: 24px;
    border: none;
    box-shadow: 0 16px 40px rgba(0,0,0,.18);
  }
  #confirmActionModal .modal-body {
    padding: 24px 28px 10px;
    text-align: center;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  }
  .confirm-text {
    font-size: 18px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 4px;
  }
  .confirm-subtext {
    font-size: 14px;
    color: #6b7280;
  }
  #confirmActionModal .modal-footer {
    border-top: none;
    padding: 10px 24px 22px;
    justify-content: center;
    gap: 12px;
  }
  .btn-confirm-cancel {
    min-width: 110px;
    border-radius: 999px;
    background: #e5e7eb;
    color: #111827;
    border: none;
    font-weight: 600;
  }
  .btn-confirm-cancel:hover {
    background: #d1d5db;
  }
  .btn-confirm-primary {
    min-width: 110px;
    border-radius: 999px;
    background: #14532d;
    border: none;
    color: #ffffff;
    font-weight: 600;
  }
  .btn-confirm-primary.reject {
    background: #dc2626; /* red for reject */
  }
  .btn-confirm-primary:hover {
    filter: brightness(.95);
  }

  /* ====== RESULT TOAST STYLE (katulad ng screenshot) ====== */
  .result-toast {
    border-radius: 24px;
    border: 2px solid #14532d;
    background: #ffffff;
    padding: 18px 32px 20px;
  }
  .result-toast-inner {
    text-align: center;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  }
  .result-toast-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #14532d;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px auto;
  }
  .result-toast-icon i {
    color: #ffffff;
    font-size: 22px;
  }
  .result-toast-title {
    font-size: 16px;
    font-weight: 500;
    color: #111827;
  }
  .result-toast-sub {
    font-size: 13px;
    color: #6b7280;
    margin-top: 4px;
  }
</style>

<div class="container-fluid px-3">
  <div class="card card-custom">

    {{-- Header + Search --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
      <h2 class="mb-2 mb-md-0">Account Verification</h2>
      <input type="text" id="searchInput" class="search-box" placeholder="Search business...">
    </div>

    {{-- Table --}}
    <div class="table-responsive">
      <table class="table table-bordered table-hover" id="verificationTable">
        <thead>
          <tr>
            <th style="width:120px;">#</th>
            <th>Business Name</th>
            <th style="width:160px;">Action</th>
          </tr>
        </thead>
        <tbody>
        @forelse($businesses ?? [] as $i => $business)
          <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $business->business_name ?? 'N/A' }}</td>
            <td class="text-center">
              <button class="btn btn-sm btn-view"
                      data-bs-toggle="modal"
                      data-bs-target="#viewBusinessModal"
                      data-bname="{{ $business->business_name ?? 'N/A' }}"
                      data-owner="{{ $business->ownername ?? 'N/A' }}"
                      data-status="{{ ucfirst($business->status ?? 'Pending') }}"
                      data-email="{{ $business->email ?? 'N/A' }}"
                      data-address="{{ $business->business_address ?? 'N/A' }}"
                      data-line="{{ $business->business_line ?? 'N/A' }}"
                      data-doc="Business Permit"
                      data-docurl="{{ $business->document_url ?? '' }}"
                      data-businessid="{{ $business->business_id ?? '' }}">
                <i class="bi bi-eye"></i> View
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="3" class="text-center text-muted py-4">
              <i class="bi bi-inbox"></i><br>
              No businesses found for verification.
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- View Modal --}}
<div class="modal fade" id="viewBusinessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius:12px;">
      <div class="modal-header py-2">
        <h6 class="modal-title">
          <i class="bi bi-building me-1"></i><span id="mBizName">Business</span>
        </h6>
        <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-3">
        <div class="d-flex flex-column flex-lg-row gap-3 align-items-start">
          {{-- Left Side --}}
          <div class="flex-fill me-lg-2">
            <div class="p-2 border rounded mb-2">
              <div class="text-muted small mb-1">Business Name</div>
              <div class="fw-semibold small" id="mBizNameBody">—</div>
            </div>
            <div class="p-2 border rounded mb-2">
              <div class="text-muted small mb-1">Business Line</div>
              <div class="fw-semibold small" id="mBusinessLine">—</div>
            </div>
            <div class="p-2 border rounded mb-2">
              <div class="text-muted small mb-1">Business Address</div>
              <div class="fw-semibold small" id="mAddress">—</div>
            </div>
            <div class="p-2 border rounded mb-2 mb-lg-0">
              <div class="text-muted small mb-1">Status</div>
              <span id="mStatus" class="badge bg-warning text-dark">Pending</span>
            </div>
          </div>

          {{-- Right Side --}}
          <div class="flex-fill ms-lg-2" style="max-width: 420px;">
            <div class="p-2 border rounded w-100">
              <div class="text-muted small mb-1">Submitted Document</div>
              <div class="fw-semibold small">Business Permit</div>

              <div class="mt-1">
                <span class="text-muted small">Owner:</span>
                <span id="mOwnerDoc" class="fw-semibold small">—</span>
              </div>

              <div class="doc-preview mt-2" id="docPreviewWrap" style="display:none;">
                <img id="mDocImg" alt="Business Permit Preview">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer py-2">
        <button class="btn btn-sm btn-outline-danger" id="rejectBtn">
          <i class="bi bi-x-circle"></i> Reject
        </button>
        <button class="btn btn-sm btn-success" id="approveBtn">
          <i class="bi bi-check2-circle"></i> Approve
        </button>
      </div>
    </div>
  </div>
</div>

{{-- Confirm Action Modal --}}
<div class="modal fade" id="confirmActionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body">
        <div class="confirm-text" id="confirmActionTitle">
          Are you sure?
        </div>
        <div class="confirm-subtext" id="confirmActionSubtext">
          This action cannot be undone.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button"
                class="btn btn-confirm-cancel"
                data-bs-dismiss="modal">
          Cancel
        </button>
        <button type="button"
                class="btn btn-confirm-primary"
                id="confirmActionPrimary"
                data-action="">
          Confirm
        </button>
      </div>
    </div>
  </div>
</div>

{{-- Result (Success / Error) Modal – AUTO CLOSE + CHECK ICON --}}
<div class="modal fade" id="resultActionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content result-toast">

      <div class="result-toast-inner">
        <div class="result-toast-icon">
          <i class="bi bi-check-lg"></i>
        </div>
        <div class="result-toast-title" id="resultActionTitle">
          Success
        </div>
        <div class="result-toast-sub" id="resultActionSubtext" style="display:none;">
          Details message.
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  // simple search
  $('#searchInput').on('input', function () {
    const value = $(this).val().toLowerCase().trim();
    $('#verificationTable tbody tr').each(function () {
      $(this).toggle($(this).text().toLowerCase().includes(value));
    });
  });

  const viewModal = document.getElementById('viewBusinessModal');
  let currentBusinessId = null;

  // populate view modal
  viewModal.addEventListener('show.bs.modal', event => {
    const btn        = event.relatedTarget;
    const name       = btn.getAttribute('data-bname')       || '—';
    const owner      = btn.getAttribute('data-owner')       || '—';
    const status     = btn.getAttribute('data-status')      || 'Pending';
    const address    = btn.getAttribute('data-address')     || '—';
    const line       = btn.getAttribute('data-line')        || '—';
    const docurl     = btn.getAttribute('data-docurl')      || '';
    const businessId = btn.getAttribute('data-businessid')  || '';

    currentBusinessId = businessId;

    document.getElementById('mBizName').textContent      = name;
    document.getElementById('mBizNameBody').textContent  = name;
    document.getElementById('mOwnerDoc').textContent     = owner;
    document.getElementById('mAddress').textContent      = address;
    document.getElementById('mBusinessLine').textContent = line;

    const mStatus = document.getElementById('mStatus');
    mStatus.textContent = status;
    mStatus.className = 'badge ' + (status.toLowerCase() === 'verified'
      ? 'bg-success'
      : 'bg-warning text-dark');

    const wrap = document.getElementById('docPreviewWrap');
    const img  = document.getElementById('mDocImg');

    if (docurl) {
      img.src = docurl;
      wrap.style.display = 'flex';
    } else {
      wrap.style.display = 'none';
      img.removeAttribute('src');
    }
  });

  // ===== Confirm modal logic =====
  const confirmModalEl    = document.getElementById('confirmActionModal');
  const confirmModal      = new bootstrap.Modal(confirmModalEl);
  const confirmTitleEl    = document.getElementById('confirmActionTitle');
  const confirmSubtextEl  = document.getElementById('confirmActionSubtext');
  const confirmPrimaryBtn = document.getElementById('confirmActionPrimary');

  // ===== Result modal logic =====
  const resultModalEl   = document.getElementById('resultActionModal');
  const resultModal     = new bootstrap.Modal(resultModalEl);
  const resultTitleEl   = document.getElementById('resultActionTitle');
  const resultSubEl     = document.getElementById('resultActionSubtext');

  function showResultModal(title, message, options = {}) {
    resultTitleEl.textContent = title;

    if (message && message.trim() !== '') {
      resultSubEl.textContent = message;
      resultSubEl.style.display = 'block';
    } else {
      resultSubEl.style.display = 'none';
    }

    resultModal.show();

    // auto-close after 1.5 sec then optional reload
    setTimeout(() => {
      resultModal.hide();
      if (options.reload) {
        const vm = bootstrap.Modal.getInstance(document.getElementById('viewBusinessModal'));
        if (vm) vm.hide();
        location.reload();
      }
    }, 1500);
  }

  // Approve / Reject buttons
  document.getElementById('approveBtn').addEventListener('click', function () {
    if (!currentBusinessId) return;

    confirmTitleEl.textContent    = 'Approve this business?';
    confirmSubtextEl.textContent  = 'Are you sure you want to approve this business account?';
    confirmPrimaryBtn.textContent = 'Approve';
    confirmPrimaryBtn.dataset.action = 'approve';
    confirmPrimaryBtn.classList.remove('reject');
    confirmModal.show();
  });

  document.getElementById('rejectBtn').addEventListener('click', function () {
    if (!currentBusinessId) return;

    confirmTitleEl.textContent    = 'Reject this business?';
    confirmSubtextEl.textContent  = 'Are you sure you want to reject this business account?';
    confirmPrimaryBtn.textContent = 'Reject';
    confirmPrimaryBtn.dataset.action = 'reject';
    confirmPrimaryBtn.classList.add('reject');
    confirmModal.show();
  });

  // When user confirms approve/reject
  confirmPrimaryBtn.addEventListener('click', function () {
    const action = this.dataset.action;
    if (!action || !currentBusinessId) return;

    // isara agad yung confirm popup (no loading state)
    confirmModal.hide();
    handleBusinessAction(action, currentBusinessId);
  });

  // ===== AJAX action =====
  function handleBusinessAction(action, businessId) {
    const url = action === 'approve'
      ? '/negosyo/approve-business'
      : '/negosyo/reject-business';

    fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      },
      body: JSON.stringify({ business_id: businessId })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const title = action === 'approve'
          ? 'Business approved successfully'
          : 'Business rejected successfully';

        // success: isang linya lang (katulad ng screenshot)
        showResultModal(title, '', { reload: true });
      } else {
        showResultModal(
          'Something went wrong',
          data.message || 'An error occurred while processing the request.'
        );
      }
    })
    .catch(error => {
      console.error('Error:', error);
      showResultModal(
        'Error',
        'An error occurred while processing the request.'
      );
    });
  }
</script>
@endsection
