@extends('layouts.app')
@section('title', 'Services')

@section('content')
<div class="page-header">
    <h1 class="page-title">Services</h1>
    <button class="btn btn-primary" data-modal-open="addServiceModal">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Add Data
    </button>
</div>

<div class="table-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>
                        <span style="font-family:'DM Mono',monospace;font-size:13px;">
                            Rp{{ number_format($service->price, 2, ',', '.') }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ strtolower($service->status) }}">
                            {{ ucfirst($service->status) }}
                        </span>
                    </td>
                    <td class="action-cell">
                        <button class="action-btn">&#9776;</button>
                        <div class="action-popup">
                            {{-- Active --}}
                            <form method="POST" action="{{ route('services.status', $service->id) }}" style="display:contents">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="active">
                                <button type="submit" class="popup-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="3" />
                                        <path d="M12 1v3M12 20v3M4.22 4.22l2.12 2.12M17.66 17.66l2.12 2.12M1 12h3M20 12h3M4.22 19.78l2.12-2.12M17.66 6.34l2.12-2.12" />
                                    </svg>
                                    Active
                                </button>
                            </form>
                            {{-- Deactivate --}}
                            <form method="POST" action="{{ route('services.status', $service->id) }}" style="display:contents">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="inactive">
                                <button type="submit" class="popup-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M18.36 6.64a9 9 0 1 1-12.73 0" />
                                        <line x1="12" y1="2" x2="12" y2="12" />
                                    </svg>
                                    Deactivate
                                </button>
                            </form>
                            {{-- Edit --}}
                            <button class="popup-item" onclick="openEditServiceModal(
                                '{{ $service->id }}',
                                '{{ addslashes($service->name) }}',
                                '{{ $service->price }}',
                                '{{ addslashes($service->description) }}',
                                '{{ $service->status }}'
                            )">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                                Edit
                            </button>
                            <div class="popup-divider"></div>
                            {{-- Delete --}}
                            <form method="POST" action="{{ route('services.destroy', $service->id) }}" style="display:contents">
                                @csrf @method('DELETE')
                                <button type="submit" class="popup-item danger" data-confirm-delete>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                        <path d="M10 11v6M14 11v6" />
                                        <path d="M9 6V4h6v2" />
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8" />
                            </svg>
                            <p>No services yet. Add your first service.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Service Modal (shared) -->
<div class="modal-overlay" id="editServiceModal">
    <div class="modal">
        <h2 class="modal-title">Edit Service</h2>
        <form method="POST" id="editServiceForm" action="">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Service Name</label>
                <input type="text" name="name" id="edit_service_name" class="form-control" placeholder="Enter your name">
            </div>
            <div class="form-group">
                <label class="form-label">Price</label>
                <input type="number" name="price" id="edit_service_price" class="form-control" placeholder="Enter your price">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="edit_service_description" class="form-control" placeholder="Enter your description"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" id="edit_service_status" class="form-control">
                    <option value="">Select Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close="editServiceModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Service Modal -->
<div class="modal-overlay" id="addServiceModal">
    <div class="modal">
        <h2 class="modal-title">Add Services</h2>
        <form method="POST" action="{{ route('services.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Service Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter your name">
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="Enter your price">
                @error('price')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" placeholder="Enter your description">{{ old('description') }}</textarea>
                @error('description')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control @error('status') is-invalid @enderror">
                    <option value="">Select Status</option>
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close="addServiceModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('addServiceModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    });
</script>
@endif

@push('scripts')
<script>
    function openEditServiceModal(id, name, price, description, status) {
        document.querySelectorAll('.action-popup.open').forEach(p => p.classList.remove('open'));
        document.getElementById('editServiceForm').action = '/services/' + id;
        document.getElementById('edit_service_name').value = name;
        document.getElementById('edit_service_price').value = price;
        document.getElementById('edit_service_description').value = description;
        document.getElementById('edit_service_status').value = status;
        document.getElementById('editServiceModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
</script>
@endpush

@endsection