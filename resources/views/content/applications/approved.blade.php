@extends('layouts/contentNavbarLayout')

@section('content')
<div class="row mb-3 g-3">
  <div class="col-12 col-md-3">
    <input type="text" class="form-control" placeholder="Search applicant or ID">
  </div>

  <div class="col-12 col-md-3">
    <select class="form-select">
      <option value="">All Schemes</option>
      <option>Old Age Pension</option>
      <option>Widow Scheme</option>
      <option>Farmer Aid</option>
    </select>
  </div>

  <div class="col-12 col-md-3">
    <input type="date" class="form-control">
  </div>

  <div class="col-12 col-md-3 d-flex gap-2">
    <button class="btn btn-primary w-100">Filter</button>
    <button class="btn btn-secondary w-100">Reset</button>
  </div>
</div>



<div class="card">
    <h5 class="card-header">Approved Applications</h5>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Application ID</th>
                    <th>Applicant</th>
                    <th>Scheme</th>
                    <!-- <th>Status</th> -->
                    <th>Submitted</th>
                    <!-- <th>Level</th> -->
                    <th>Documents</th>

                    <th>Actions</th>

                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($applications as $app)
                <tr>
                    <td>
                        <!-- <i class="icon-base bx bx-file icon-md text-primary me-2"></i> -->
                       <span>{{ $loop->iteration }}</span>
                    </td>
                    <td>{{ $app['applicant_name'] }}</td>
                    <td>{{ $app['scheme_name'] }}</td>
                    <!-- <td>
                        <span class="badge bg-label-warning">
                            {{ $app['status'] }}
                        </span>
                    </td> -->
                    <td>{{ $app['submitted_at'] }}</td>
<td>
  <span class="badge bg-label-success"> <i class="icon-base bx bx-show me-1"></i> View</span>
</td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="icon-base bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="">
                                    <i class="icon-base bx bx-show me-1"></i> View
                                </a>
                                <a class="dropdown-item" href="">
                                    <i class="icon-base bx bx-edit-alt me-1"></i> Review
                                </a>
                                <a class="dropdown-item text-danger" href="">
                                    <i class="icon-base bx bx-trash me-1"></i> Reject
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No new applications found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
