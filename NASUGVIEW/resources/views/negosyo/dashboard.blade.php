@extends('negosyo.negosyolayout')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  :root{
    --ng-green: #14532d;
    --ng-green-900:#0f3f24;
    --ng-green-100:#e6f3ea;
    --ng-ink:#1f2937;
  }
  body { background-color: #d0e7cc; overflow-x: hidden; }
  .container { padding: 1.25rem; }

  /* ---------- TOP SUMMARY CARDS (5-up) ---------- */
  .stats-summary-row{
    display:flex; flex-wrap:wrap; gap:12px; margin-top:1.25rem; justify-content:space-between;
  }
  .stat-card{
    flex:1 1 calc(20% - 12px);
    max-width:calc(20% - 12px);
    background:var(--ng-green); color:#fff; border-radius:14px; padding:14px;
    box-shadow:0 6px 16px rgba(0,0,0,.08); text-align:center;
  }
  .stat-card h5{
    font-size:.72rem; line-height:1.2; text-transform:uppercase; margin:0;
    letter-spacing:.02em; opacity:.95;
  }
  .stat-value{ display:flex; justify-content:center; align-items:center; gap:6px; margin-top:8px; }
  .stat-value h2{ font-size:1.25rem; font-weight:800; font-family:ui-monospace, SFMono-Regular, Menlo, monospace; margin:0; }
  .stat-value i{ font-size:1.2rem; color:#e9fff1; }

  /* ---------- WRAPPERS & CARDS ---------- */
  .overview-wrapper { display:flex; flex-wrap:wrap; gap:14px; margin-top:1.25rem; }
  .overview-card {
    flex:1 1 100%; background:#fff; border:2px solid var(--ng-green); border-radius:14px;
    padding:16px; box-shadow:0 6px 16px rgba(0,0,0,.08);
  }
  .chart-card {
    background:#fff; border:1.5px solid var(--ng-green); border-radius:12px;
    padding:14px; box-shadow:0 4px 12px rgba(0,0,0,.06);
  }
  .section-title{
    color:var(--ng-green); font-weight:700; margin:0;
  }
  .sub-title{ font-size:.95rem; font-weight:700; color:var(--ng-ink); margin:0 0 .25rem 0; }
  .muted{ color:#6b7280; font-size:.85rem }

  /* Buttons */
  .btn-ng{
    background:var(--ng-green); color:#fff; border:none; border-radius:10px; padding:4px 12px; font-size:.875rem;
  }
  .btn-ng:hover{ background:var(--ng-green-900); color:#fff; }

  .dropdown-item.active, .dropdown-item:active { background:var(--ng-green); color:#fff; }

  /* Make cards a bit smaller on layout */
  .grid-sm .col-xl-4, .grid-sm .col-lg-6{ padding:0 .4rem; }

  /* Responsive */
  @media (max-width: 1200px){
    .stat-card{ flex:1 1 calc(33.33% - 12px); max-width:calc(33.33% - 12px); }
  }
  @media (max-width: 768px){
    .stat-card{ flex:1 1 100%; max-width:100%; }
  }
</style>

<div class="container"
     data-selected-year="{{ $selectedYear }}"
     data-selected-month="{{ isset($selectedMonth) ? str_pad($selectedMonth, 2, '0', STR_PAD_LEFT) : 'all' }}"
     data-selected-month-label="{{ $activeMonthLabel ?? 'All months' }}">

  {{-- ================= TOP SUMMARY (5 CARDS) ================= --}}
  <div class="stats-summary-row">
    <div class="stat-card">
      <h5>NO. OF CONSUMER</h5>
      <div class="stat-value">
        <h2>{{ number_format($consumerCount) }}</h2>
        <i class="bi bi-people-fill"></i>
      </div>
    </div>

    <div class="stat-card">
      <h5>NO. OF BUSINESS OWNER</h5>
      <div class="stat-value">
        <h2>{{ number_format($businessOwnerCount) }}</h2>
        <i class="bi bi-shop-window"></i>
      </div>
    </div>

    <div class="stat-card">
      <h5>ACTIVE USERS (BUSINESS)</h5>
      <div class="stat-value">
        <h2>3</h2>
        <i class="bi bi-person-check-fill"></i>
      </div>
    </div>

    <div class="stat-card">
      <h5>INACTIVE USERS (BUSINESS)</h5>
      <div class="stat-value">
        <h2>1</h2>
        <i class="bi bi-person-x-fill"></i>
      </div>
    </div>

    <div class="stat-card">
      <h5>REGISTERED USERS (BUSINESS)</h5>
      <div class="stat-value">
        <h2>4</h2>
        <i class="bi bi-person-badge-fill"></i>
      </div>
    </div>
  </div>

  {{-- ================= EVENT STATISTICS ================= --}}
  <div class="overview-wrapper">
    <div class="overview-card w-100">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="section-title">Event Statistics</h5>
        <div class="dropdown">
          <button class="btn-ng dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-funnel-fill me-1"></i>
            <span id="eventMonthLabelTop">{{ $activeMonthLabel ?? 'All months' }}</span>
          </button>
          <ul class="dropdown-menu" id="eventMonthMenuTop">
            <li><a class="dropdown-item event-month-option" href="#" data-value="all">All months</a></li>
            @foreach(['01'=>'January','02'=>'February','03'=>'March','04'=>'April','05'=>'May','06'=>'June','07'=>'July','08'=>'August','09'=>'September','10'=>'October','11'=>'November','12'=>'December'] as $num => $name)
              <li><a class="dropdown-item event-month-option" href="#" data-value="{{ $num }}">{{ $name }}</a></li>
            @endforeach
          </ul>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-12">
        {{-- NO. OF EVENTS --}}
        <div class="stat-card position-relative flex-grow-1" style="flex:1 1 320px; max-width:100%;">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">NO. OF EVENTS</h5>
            <div class="dropdown">
              <button class="btn-ng dropdown-toggle" data-bs-toggle="dropdown" id="eventMonthBtn">
                <i class="bi bi-funnel-fill me-1"></i>
                <span id="eventMonthLabel">{{ $activeMonthLabel ?? 'All months' }}</span>
              </button>
              <ul class="dropdown-menu" id="eventMonthMenu">
                <li><a class="dropdown-item event-month-option" href="#" data-value="all">All months</a></li>
                @foreach(['01'=>'January','02'=>'February','03'=>'March','04'=>'April','05'=>'May','06'=>'June','07'=>'July','08'=>'August','09'=>'September','10'=>'October','11'=>'November','12'=>'December'] as $num => $name)
                  <li><a class="dropdown-item event-month-option" href="#" data-value="{{ $num }}">{{ $name }}</a></li>
                @endforeach
              </ul>
            </div>
          </div>
          <div class="stat-value mt-2" id="event-count">
            <h2>{{ number_format($eventCount ?? 0) }}</h2>
            <i class="bi bi-calendar-event"></i>
          </div>
        </div>

        {{-- NO. OF ATTENDEES --}}
        <div class="stat-card position-relative flex-grow-1" style="flex:1 1 320px; max-width:100%;">
          <div class="d-flex justify-content-between">
            <h5>NO. OF ATTENDEES</h5>
            <div class="dropdown">
              <button class="btn-ng dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-funnel-fill me-1"></i> Filter
              </button>
              <ul class="dropdown-menu" id="attendee-event-list">
                @foreach(App\Models\Event::pluck('title') as $title)
                  <li><a class="dropdown-item attendee-title-option" href="#" data-title="{{ $title }}">{{ $title }}</a></li>
                @endforeach
              </ul>
            </div>
          </div>
          <div class="stat-value mt-2" id="attendee-count">
            <h2>{{ number_format($attendeeCount ?? 0) }}</h2>
            <i class="bi bi-people"></i>
          </div>
        </div>
      </div>

      <div class="chart-card mt-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="sub-title" style="color:var(--ng-green)">Monthly Event Trend</h6>
          <div class="dropdown">
            <button class="btn-ng dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="bi bi-funnel-fill me-1"></i> Year
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li class="dropdown-header">By Year</li>
              @foreach($availableYears as $year)
                <li><a class="dropdown-item year-filter-option" href="#" data-year="{{ $year }}">{{ $year }}</a></li>
              @endforeach
            </ul>
          </div>
        </div>
        <canvas id="eventLineChart" height="80"></canvas>
      </div>
    </div>
  </div>

  {{-- Persist year/month selections --}}
  <form id="lineChartFilterForm" method="GET" action="{{ route('negosyo.dashboard') }}">
    <input type="hidden" name="year"  id="filterYearInput"  value="{{ $selectedYear }}">
    <input type="hidden" name="month" id="filterMonthInput" value="{{ isset($selectedMonth) ? str_pad($selectedMonth, 2, '0', STR_PAD_LEFT) : 'all' }}">
  </form>

  {{-- ================= DEMOGRAPHIC PROFILE (HARDCODED) ================= --}}
  <div class="overview-wrapper">
    <div class="overview-card w-100">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="section-title">Demographic Profile</h5>
        <div class="dropdown">
          <button class="btn-ng dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-funnel-fill me-1"></i> Filter
          </button>
          <ul class="dropdown-menu">
            <li class="dropdown-header">By Month</li>
            <li><a class="dropdown-item" href="#" data-demo="all">All months</a></li>
            @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $name)
              <li><a class="dropdown-item" href="#" data-demo="{{ $name }}">{{ $name }}</a></li>
            @endforeach
          </ul>
        </div>
      </div>

      <div class="row g-2 grid-sm">
        <div class="col-xl-4 col-lg-6">
          <div class="chart-card">
            <div class="d-flex justify-content-between align-items-center">
              <p class="sub-title mb-1">Sex Disaggregation</p>
            </div>
            <canvas id="sexChart" height="140"></canvas>
          </div>
        </div>

        <div class="col-xl-4 col-lg-6">
          <div class="chart-card">
            <p class="sub-title mb-1">Age</p>
            <canvas id="ageChart" height="140"></canvas>
          </div>
        </div>

        <div class="col-xl-4 col-lg-6">
          <div class="chart-card">
            <p class="sub-title mb-1">Client Type</p>
            <canvas id="clientTypeChart" height="140"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ================= CLIENT SATISFACTION (HARDCODED) ================= --}}
  <div class="overview-wrapper">
    <div class="overview-card w-100">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="section-title">Client Satisfaction</h5>
        <div class="dropdown">
          <button class="btn-ng dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-funnel-fill me-1"></i> Filter
          </button>
          <ul class="dropdown-menu">
            <li class="dropdown-header">By Month</li>
            <li><a class="dropdown-item" href="#" data-csat="all">All months</a></li>
            @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $name)
              <li><a class="dropdown-item" href="#" data-csat="{{ $name }}">{{ $name }}</a></li>
            @endforeach
          </ul>
        </div>
      </div>

      <div class="row g-2 grid-sm">
        <div class="col-xl-4 col-lg-6"><div class="chart-card"><p class="sub-title mb-1">Responsiveness</p><canvas id="likert-resp" height="140"></canvas></div></div>
        <div class="col-xl-4 col-lg-6"><div class="chart-card"><p class="sub-title mb-1">Reliability</p><canvas id="likert-rel" height="140"></canvas></div></div>
        <div class="col-xl-4 col-lg-6"><div class="chart-card"><p class="sub-title mb-1">Access &amp; Facilities</p><canvas id="likert-access" height="140"></canvas></div></div>
        <div class="col-xl-4 col-lg-6"><div class="chart-card"><p class="sub-title mb-1">Communication</p><canvas id="likert-comm" height="140"></canvas></div></div>
        <div class="col-xl-4 col-lg-6"><div class="chart-card"><p class="sub-title mb-1">Integrity</p><canvas id="likert-int" height="140"></canvas></div></div>
        <div class="col-xl-4 col-lg-6"><div class="chart-card"><p class="sub-title mb-1">Assurance</p><canvas id="likert-ass" height="140"></canvas></div></div>
        <div class="col-xl-4 col-lg-6"><div class="chart-card"><p class="sub-title mb-1">Outcome</p><canvas id="likert-out" height="140"></canvas></div></div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // ========= LINE (Monthly Event Trend) =========
  (function(){
    const el = document.getElementById('eventLineChart');
    if (!el) return;
    new Chart(el.getContext('2d'), {
      type: 'line',
      data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
          label: 'Events in {{ $selectedYear }}',
          data: {!! json_encode(array_values($eventMonthlyData->toArray())) !!},
          borderColor: '#14532d', backgroundColor: '#14532d', pointBackgroundColor: '#14532d',
          fill: false, tension: 0.35
        }]
      },
      options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
  })();

  // --- Helpers (unchanged core) ---
  function setMonthActive(monthValue) {
    document.querySelectorAll('#eventMonthMenu .event-month-option').forEach(el => el.classList.remove('active'));
    const target = document.querySelector(`#eventMonthMenu .event-month-option[data-value="${monthValue}"]`);
    if (target) target.classList.add('active');
    // top menu mirror
    document.querySelectorAll('#eventMonthMenuTop .event-month-option').forEach(el => el.classList.remove('active'));
    const targetTop = document.querySelector(`#eventMonthMenuTop .event-month-option[data-value="${monthValue}"]`);
    if (targetTop) targetTop.classList.add('active');
  }
  function updateQueryString(year, month) {
    const params = new URLSearchParams(window.location.search);
    params.set('year', year);
    params.set('month', month);
    history.replaceState(null, '', `${window.location.pathname}?${params.toString()}`);
  }

  // INIT dropdown label
  (function() {
    const container = document.querySelector('.container');
    const label = container.dataset.selectedMonthLabel || 'All months';
    const month = container.dataset.selectedMonth || 'all';
    document.getElementById('eventMonthLabel').textContent = label;
    document.getElementById('eventMonthLabelTop').textContent = label;
    setMonthActive(month);
  })();

  // Month filter
  document.querySelectorAll('.event-month-option').forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      const raw   = item.dataset.value;
      const month = (raw === 'all') ? 'all' : String(raw).padStart(2, '0');
      const year  = document.querySelector('.container').dataset.selectedYear;

      document.getElementById('eventMonthLabel').textContent = item.textContent.trim();
      document.getElementById('eventMonthLabelTop').textContent = item.textContent.trim();
      setMonthActive(month);
      document.getElementById('filterMonthInput').value = month;
      updateQueryString(year, month);

      fetch(`/negosyo/events/filter?month=${month}&year=${year}`)
        .then(res => res.json())
        .then(data => {
          const count = Number(data.count) || 0;
          document.getElementById('event-count').innerHTML =
            `<h2>${count.toLocaleString()}</h2><i class="bi bi-calendar-event"></i>`;
        })
        .catch(() => {
          document.getElementById('event-count').innerHTML = `<h2>0</h2><i class="bi bi-calendar-event"></i>`;
        });
    });
  });

  // Year filter
  document.querySelectorAll('.year-filter-option').forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      document.getElementById('filterYearInput').value = item.dataset.year;
      document.getElementById('lineChartFilterForm').submit();
    });
  });

  // Attendees filter
  document.querySelectorAll('.attendee-title-option').forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      const title = item.dataset.title;
      fetch(`/negosyo/attendees/filter?title=${encodeURIComponent(title)}`)
        .then(res => res.json())
        .then(data => {
          const count = Number(data.count) || 0;
          document.getElementById('attendee-count').innerHTML =
            `<h2>${count.toLocaleString()}</h2><i class="bi bi-people"></i>`;
        })
        .catch(() => {
          document.getElementById('attendee-count').innerHTML = `<h2>0</h2><i class="bi bi-people"></i>`;
        });
    });
  });

  // ========= GREEN PALETTE (monochrome) =========
  const G1 = '#14532d';  // base
  const G2 = '#1b6b3a';  // darker
  const G3 = '#238e4c';  // mid
  const G4 = '#34a162';  // light
  const G5 = '#6fcf97';  // lighter
  const G6 = '#a7e3bf';  // pale

  const green5 = [G1, G2, G3, G4, G5];
  const green4 = [G1, G2, G3, G4];
  const green2 = [G1, G4];
  const donutColors = [G1, G2, G3, G4, G5];

  const pieOpts = {
    plugins: { legend: { position: 'right' } },
    elements: { arc: { borderColor: '#ffffff', borderWidth: 1.5 } }
  };
  const donutOpts = {
    cutout: '58%',
    plugins: { legend: { position: 'right' } },
    elements: { arc: { borderColor: '#ffffff', borderWidth: 1.5 } }
  };

  // ========= DEMOGRAPHIC PROFILE (HARDCODED) =========
  new Chart(document.getElementById('sexChart'), {
    type: 'pie',
    data: { labels: ['Male','Female'], datasets: [{ data: [16,15], backgroundColor: green2 }] },
    options: pieOpts
  });

  new Chart(document.getElementById('ageChart'), {
    type: 'pie',
    data: { labels: ['19 or lower','20-34','35-49','50-64','65 or higher'], datasets: [{ data: [1,13,11,6,0], backgroundColor: green5 }] },
    options: pieOpts
  });

  new Chart(document.getElementById('clientTypeChart'), {
    type: 'pie',
    data: { labels: ['Citizen','Business','Government','TOTAL'], datasets: [{ data: [6,18,7,31], backgroundColor: green4 }] },
    options: pieOpts
  });

  // ========= CLIENT SATISFACTION (HARDCODED DONUTS) =========
  function donut(id, data) {
    new Chart(document.getElementById(id), {
      type: 'doughnut',
      data: {
        labels: ['Strongly Agree','Agree','Neither Agree nor Disagree','Disagree','Strongly Disagree'],
        datasets: [{ data, backgroundColor: donutColors }]
      },
      options: donutOpts
    });
  }
  donut('likert-resp',   [31,0,0,0,0]);
  donut('likert-rel',    [17,5,9,0,0]);
  donut('likert-access', [31,0,0,0,0]);
  donut('likert-comm',   [11,18,2,0,0]);
  donut('likert-int',    [0,24,7,0,0]);
  donut('likert-ass',    [31,0,0,0,0]);
  donut('likert-out',    [0,31,0,0,0]);
</script>
@endsection
