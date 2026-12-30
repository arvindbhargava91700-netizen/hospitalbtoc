@extends('backoffice.layouts.app')

@section('title', 'Contacts - Max Cure Hospital Backoffice')

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.contacts.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto d-flex align-items-center">
          <span class="me-2 small text-muted">Show</span>
          <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            @foreach ([10, 25, 50] as $size)
              <option value="{{ $size }}" {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
          </select>
          <span class="ms-2 small text-muted">entries</span>
        </div>

        <div class="col-md-auto ms-md-auto d-flex flex-wrap align-items-center gap-2">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search name, email, subject..." style="width: 220px;">
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.contacts.index') }}" class="btn btn-outline-secondary btn-sm">
            Clear
          </a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Subject</th>
              <th>Message</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($contacts as $contact)
              <tr>
                <td>#{{ str_pad($contact->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="fw-bold text-dark">{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->subject ?: '—' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($contact->message, 60) }}</td>
                <td>{{ $contact->created_at?->format('d M Y') }}</td>
                <td>
                  <form method="POST" action="{{ route('backoffice.contacts.destroy', $contact) }}" class="d-inline" onsubmit="return confirm('Delete this message?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm py-1 px-2">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">No contact messages found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $contacts->firstItem() ?? 0 }} to {{ $contacts->lastItem() ?? 0 }} of {{ $contacts->total() }} entries
        </div>
        <div>
          {{ $contacts->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>
@endsection
