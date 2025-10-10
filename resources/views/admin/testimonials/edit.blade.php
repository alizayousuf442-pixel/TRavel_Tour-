@extends('admin.master')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-white">
            <h3 class="mb-0">Update Testimonial Status</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="pending" {{ $testimonial->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ $testimonial->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow">
                    <i class="bi bi-save-fill me-2"></i>Update Status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
