@extends('layouts/contentNavbarLayout')

@section('title', 'Nagrik Sarkar Dashboard')

@section('vendor-style')
@vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
@vite('resources/css/dashboard.css')
@endsection

@section('vendor-script')
@vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
@endsection

@section('page-script')
@vite('resources/assets/js/village-dashboard.js')
@endsection


@section('content')

<div class="row">

  <!-- New Applications -->
  <div class="col-md-3 col-6 mb-4">
    <div class="card gradient-pink h-100">
      <div class="card-body d-flex justify-content-between align-items-start">
        <div>
          <h6 class="fw-semibold text-white">New Applications</h6>
          <h2 class="fw-bold text-white mb-1">18</h2>
          <p class="text-white-50 mb-1">Received today</p>
          <small class="text-white">▲ 12% from yesterday</small>
        </div>
        <div class="icon-box">
              <i class="bx bx-notepad fs-1 text-white"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Pending -->
  <div class="col-md-3 col-6 mb-4">
    <div class="card gradient-blue h-100">
      <div class="card-body d-flex justify-content-between align-items-start">
        <div>
          <h6 class="fw-semibold text-white">Pending Cases</h6>
          <h2 class="fw-bold text-white mb-1">27</h2>
          <p class="text-white-50 mb-1">Need action</p>
          <small class="text-white">▼ 5% this week</small>
        </div>
        <div class="icon-box">
         <i class="bx bx-time fs-1 text-white"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Approved -->
  <div class="col-md-3 col-6 mb-4">
    <div class="card gradient-green h-100">
      <div class="card-body d-flex justify-content-between align-items-start">
        <div>
          <h6 class="fw-semibold text-white">Approved</h6>
          <h2 class="fw-bold text-white mb-1">42</h2>
          <p class="text-white-50 mb-1">This month</p>
          <small class="text-white">▲ 20%</small>
        </div>
        <div class="icon-box ">
          <i class="bx bx-check-circle fs-1 text-white"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Rejected -->
  <div class="col-md-3 col-6 mb-4">
    <div class="card gradient-purple h-100">
      <div class="card-body d-flex justify-content-between align-items-start">
        <div>
          <h6 class="fw-semibold text-white">Rejected</h6>
          <h2 class="fw-bold text-white mb-1">11</h2>
          <p class="text-white-50 mb-1">This month</p>
          <small class="text-white">▲ 3%</small>
        </div>
        <div class="icon-box">
          <i class="bx bx-x-circle fs-1 text-white"></i>
                </div>
      </div>
    </div>
  </div>

</div>
<div class="row mt-4">
  <div class="col-12">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center px-4 pt-4">
        <h5 class="mb-0 fw-semibold">Latest Applications</h5>
        <button class="btn btn-sm btn-primary rounded-pill px-3">View All</button>
      </div>

      <div class="card-body px-4 pb-4 pt-2">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr class="text-muted small">
                <th>#</th>
                <th>Applicant</th>
                <th>Scheme</th>
                <th>Mobile</th>
                <th>Status</th>
                <th>Date</th>
                <th></th>
              </tr>
            </thead>
            <tbody>

              <tr class="table-row-soft">
                <td>1</td>
                <td>
                  <div class="fw-semibold">Ramesh Kumar</div>
                  <small class="text-muted">Village – Rampur</small>
                </td>
                <td>Pension</td>
                <td>9876543210</td>
                <td><span class="badge bg-warning-subtle text-warning">Pending</span></td>
                <td>18 Jan 2026</td>
                <td><button class="btn btn-sm btn-outline-primary rounded-pill">View</button></td>
              </tr>

              <tr class="table-row-soft">
                <td>2</td>
                <td>
                  <div class="fw-semibold">Sita Devi</div>
                  <small class="text-muted">Village – Rampur</small>
                </td>
                <td>Ration Card</td>
                <td>9123456780</td>
                <td><span class="badge bg-success-subtle text-success">Approved</span></td>
                <td>17 Jan 2026</td>
                <td><button class="btn btn-sm btn-outline-primary rounded-pill">View</button></td>
              </tr>

              <tr class="table-row-soft">
                <td>3</td>
                <td>
                  <div class="fw-semibold">Amit Singh</div>
                  <small class="text-muted">Village – Rampur</small>
                </td>
                <td>Housing</td>
                <td>9012345678</td>
                <td><span class="badge bg-danger-subtle text-danger">Rejected</span></td>
                <td>16 Jan 2026</td>
                <td><button class="btn btn-sm btn-outline-primary rounded-pill">View</button></td>
              </tr>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


@endsection
