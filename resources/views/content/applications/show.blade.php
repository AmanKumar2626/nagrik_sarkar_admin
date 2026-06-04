@extends('layouts/contentNavbarLayout')

@section('title', 'Application '.$application->reference_no)

@section('content')
@if(session('success'))
  <div class="alert alert-success alert-dismissible" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3 mb-4">
  <div>
    <div class="text-muted small text-uppercase fw-semibold mb-1">Application Review</div>
    <h4 class="mb-1">{{ $application->title }}</h4>
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <span class="badge bg-label-primary">{{ $application->reference_no }}</span>
      <span class="badge bg-label-info">{{ $application->department?->name ?? 'No Department' }}</span>
      <span class="badge bg-label-secondary">{{ $application->category?->name ?? 'No Category' }}</span>
    </div>
  </div>
  <a class="btn btn-label-secondary" href="{{ url()->previous() }}">
    <i class="icon-base bx bx-arrow-back me-1"></i> Back
  </a>
</div>

<div class="row g-4 mb-4">
  <div class="col-12 col-md-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex gap-3 align-items-center">
        <div class="avatar">
          <span class="avatar-initial rounded bg-label-primary">
            <i class="icon-base bx bx-user"></i>
          </span>
        </div>
        <div>
          <div class="text-muted small">Citizen</div>
          <div class="fw-semibold">{{ $application->citizen?->name ?? 'N/A' }}</div>
          <div class="small text-muted">{{ $application->citizen?->phone ?? 'No phone' }}</div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex gap-3 align-items-center">
        <div class="avatar">
          <span class="avatar-initial rounded bg-label-warning">
            <i class="icon-base bx bx-flag"></i>
          </span>
        </div>
        <div>
          <div class="text-muted small">Priority</div>
          <div class="fw-semibold">{{ ucfirst($application->priority) }}</div>
          <div class="small text-muted">Submitted {{ $application->submitted_at?->format('Y-m-d') ?? 'N/A' }}</div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex gap-3 align-items-center">
        <div class="avatar">
          <span class="avatar-initial rounded bg-label-success">
            <i class="icon-base bx bx-map"></i>
          </span>
        </div>
        <div>
          <div class="text-muted small">Location</div>
          <div class="fw-semibold">{{ $application->district?->name ?? 'N/A' }}</div>
          <div class="small text-muted">{{ $application->block?->name ?? 'N/A' }} / {{ $application->gp?->name ?? 'N/A' }}</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-8">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Application Details</h5>
        <span class="badge bg-label-dark">{{ ucwords(str_replace('_', ' ', $application->status)) }}</span>
      </div>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-12 col-md-6">
            <div class="text-muted small mb-1">Department</div>
            <div class="fw-semibold">{{ $application->department?->name ?? 'N/A' }}</div>
          </div>
          <div class="col-12 col-md-6">
            <div class="text-muted small mb-1">Category</div>
            <div class="fw-semibold">{{ $application->category?->name ?? 'N/A' }}</div>
          </div>
          <div class="col-12 col-md-6">
            <div class="text-muted small mb-1">Assigned Officer</div>
            <div class="fw-semibold">{{ $application->assignedOfficer?->name ?? 'Not assigned' }}</div>
          </div>
          <div class="col-12 col-md-6">
            <div class="text-muted small mb-1">Resolved At</div>
            <div class="fw-semibold">{{ $application->resolved_at?->format('Y-m-d H:i') ?? 'N/A' }}</div>
          </div>
          <div class="col-12">
            <div class="text-muted small mb-1">Full Location</div>
            <div class="fw-semibold">
              {{ $application->state?->name ?? 'N/A' }},
              {{ $application->district?->name ?? 'N/A' }},
              {{ $application->block?->name ?? 'N/A' }},
              {{ $application->gp?->name ?? 'N/A' }}
            </div>
          </div>
          <div class="col-12">
            <div class="text-muted small mb-1">Description</div>
            <div class="p-3 rounded bg-light">{{ $application->description }}</div>
          </div>
          <div class="col-12">
            <div class="text-muted small mb-1">Remarks</div>
            <div class="p-3 rounded bg-light">{{ $application->remarks ?? 'No remarks yet.' }}</div>
          </div>
          <div class="col-12">
            <div class="text-muted small mb-1">Document</div>
            @if($application->document_path)
              <a class="btn btn-sm btn-label-success" href="{{ asset('storage/'.$application->document_path) }}" target="_blank">
                <i class="icon-base bx bx-show me-1"></i> View Document
              </a>
            @else
              <span class="text-muted">No document uploaded.</span>
            @endif
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-header">
        <h5 class="mb-0">Status History</h5>
      </div>
      <div class="card-body">
        @forelse($application->histories->sortByDesc('created_at') as $history)
          <div class="d-flex gap-3 mb-4">
            <div class="avatar avatar-sm">
              <span class="avatar-initial rounded-circle bg-label-primary">
                <i class="icon-base bx bx-refresh"></i>
              </span>
            </div>
            <div class="flex-grow-1 pb-4 border-bottom">
              <div class="fw-semibold">
                {{ ucwords(str_replace('_', ' ', $history->old_status ?? 'none')) }}
                &rarr;
                {{ ucwords(str_replace('_', ' ', $history->new_status)) }}
              </div>
              <div class="small text-muted mb-1">
                {{ $history->updatedBy?->name ?? 'System' }} |
                {{ $history->created_at?->format('Y-m-d H:i') }}
              </div>
              @if($history->comment)
                <div>{{ $history->comment }}</div>
              @endif
            </div>
          </div>
        @empty
          <div class="text-center py-4">
            <i class="icon-base bx bx-time-five fs-1 text-muted"></i>
            <div class="fw-semibold mt-2">No status history yet</div>
            <div class="text-muted small">Updates will appear here after review actions.</div>
          </div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="card border-0 shadow-sm position-sticky" style="top: 1rem;">
      <h5 class="card-header">Review Action</h5>
      <div class="card-body">
        <form method="POST" action="{{ route('applications.update-status', $application) }}">
          @csrf
          @method('PATCH')

          <div class="mb-3">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select" required>
              @foreach($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $application->status) === $status)>
                  {{ ucwords(str_replace('_', ' ', $status)) }}
                </option>
              @endforeach
            </select>
            @error('status')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label" for="comment">Comment</label>
            <textarea id="comment" name="comment" class="form-control" rows="5" placeholder="Add review note">{{ old('comment') }}</textarea>
            @error('comment')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <button type="submit" class="btn btn-primary w-100">
            <i class="icon-base bx bx-save me-1"></i> Save Review
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
