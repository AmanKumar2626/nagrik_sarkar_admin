<div class="card mb-4 border-0 shadow-sm">
  <div class="card-body">
    <form method="GET" action="{{ url()->current() }}" class="row g-3 align-items-end">
      <div class="col-12 col-lg-4">
        <label class="form-label" for="search">Search</label>
        <input
          id="search"
          name="search"
          type="text"
          class="form-control"
          value="{{ $filters['search'] ?? '' }}"
          placeholder="Reference, citizen, phone, or title">
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <label class="form-label" for="department_id">Department</label>
        <select id="department_id" name="department_id" class="form-select">
          <option value="">All Departments</option>
          @foreach($departments as $department)
            <option value="{{ $department->id }}" @selected(($filters['department_id'] ?? '') == $department->id)>
              {{ $department->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <label class="form-label" for="category_id">Category</label>
        <select id="category_id" name="category_id" class="form-select">
          <option value="">All Categories</option>
          @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-12 col-lg-2 d-flex gap-2">
        <button class="btn btn-primary flex-fill" type="submit">
          <i class="icon-base bx bx-filter-alt me-1"></i> Filter
        </button>
        <a class="btn btn-label-secondary flex-fill" href="{{ url()->current() }}">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Reference No</th>
          <th>Applicant</th>
          <th>Category</th>
          <th>Department</th>
          <th>Submitted</th>
          <th>Document</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @forelse($applications as $app)
          <tr>
            <td>
              <div class="fw-semibold">{{ $app->reference_no }}</div>
              <div class="small text-muted">{{ $app->title }}</div>
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <!-- <div class="avatar avatar-sm">
                  <span class="avatar-initial rounded-circle bg-label-primary">
                    {{ strtoupper(substr($app->citizen?->name ?? 'N', 0, 1)) }}
                  </span>
                </div> -->
                <div>
                  <div class="fw-semibold">{{ $app->citizen?->name ?? 'N/A' }}</div>
                  <div class="small text-muted">{{ $app->citizen?->phone ?? 'No phone' }}</div>
                </div>
              </div>
            </td>
            <td>{{ $app->category?->name ?? 'N/A' }}</td>
            <td>
              <span class="badge bg-label-info">{{ $app->department?->name ?? 'N/A' }}</span>
            </td>
            <td>{{ $app->submitted_at?->format('Y-m-d') ?? 'N/A' }}</td>
            <td>
              @if($app->document_path)
                <a class="btn btn-sm btn-label-success" href="{{ asset('storage/'.$app->document_path) }}" target="_blank">
                  <i class="icon-base bx bx-show me-1"></i> View
                </a>
              @else
                <span class="text-muted">None</span>
              @endif
            </td>
            <td class="text-end">
              <div class="dropdown">
                <button type="button" class="btn btn-sm btn-icon btn-label-secondary dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="icon-base bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                  <a class="dropdown-item" href="{{ route('applications.show', $app) }}">
                    <i class="icon-base bx bx-show me-1"></i> View
                  </a>
                  <a class="dropdown-item" href="{{ route('applications.show', $app) }}">
                    <i class="icon-base bx bx-edit-alt me-1"></i> Review
                  </a>
                  @if($app->status !== \App\Models\Application::STATUS_REJECTED)
                    <form method="POST" action="{{ route('applications.update-status', $app) }}">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="rejected">
                      <button type="submit" class="dropdown-item text-danger">
                        <i class="icon-base bx bx-trash me-1"></i> Reject
                      </button>
                    </form>
                  @endif
                </div>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-5">
              <div class="mb-2">
                <i class="icon-base bx bx-folder-open fs-1 text-muted"></i>
              </div>
              <div class="fw-semibold">{{ $emptyMessage }}</div>
              <div class="text-muted small">Try changing the department or category filter.</div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
