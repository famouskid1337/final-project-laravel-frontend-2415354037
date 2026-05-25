@extends('layouts.app')
@section('title', 'Customers')

@section('content')
<div class="page-header">
    <h1 class="page-title">Customers</h1>
    <button class="btn btn-primary" data-modal-open="addCustomerModal">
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
                    <th>Customer ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td><span style="font-family:'DM Mono',monospace;font-size:13px;">{{ $customer->customer_id }}</span></td>
                    <td>{{ $customer->name }}</td>
                    <td style="color:var(--text-secondary)">{{ $customer->email }}</td>
                    <td style="color:var(--text-secondary)">{{ $customer->address }}</td>
                    <td>
                        <span class="badge badge-{{ strtolower($customer->status) }}">
                            {{ ucfirst($customer->status) }}
                        </span>
                    </td>
                    <td class="action-cell">
                        <button class="action-btn">&#9776;</button>
                        <div class="action-popup">
                            {{-- Active --}}
                            <form method="POST" action="{{ route('customers.status', $customer->id) }}" style="display:contents">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="active">
                                <button type="submit" class="popup-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="8" cy="21" r="1" />
                                        <circle cx="20" cy="21" r="1" />
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                                    </svg>
                                    Active
                                </button>
                            </form>
                            {{-- Deactivate --}}
                            <form method="POST" action="{{ route('customers.status', $customer->id) }}" style="display:contents">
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
                            <button class="popup-item" onclick="openEditCustomerModal(
                                '{{ $customer->id }}',
                                '{{ addslashes($customer->customer_id) }}',
                                '{{ addslashes($customer->name) }}',
                                '{{ addslashes($customer->email) }}',
                                '{{ addslashes($customer->address) }}',
                                '{{ $customer->status }}'
                            )">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                                Edit
                            </button>
                            <div class="popup-divider"></div>
                            {{-- Delete --}}
                            <form method="POST" action="{{ route('customers.destroy', $customer->id) }}" style="display:contents">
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
                    <td colspan="6">
                        <div class="empty-state">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                            </svg>
                            <p>No customers yet. Add your first customer.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Customer Modal (shared) -->
<div class="modal-overlay" id="editCustomerModal">
    <div class="modal">
        <h2 class="modal-title">Edit Customer</h2>
        <form method="POST" id="editCustomerForm" action="">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Customer ID</label>
                <input type="text" name="customer_id" id="edit_customer_id" class="form-control" placeholder="Enter your ID">
            </div>
            <div class="form-group">
                <label class="form-label">Customer Name</label>
                <input type="text" name="name" id="edit_name" class="form-control" placeholder="Enter your name">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="edit_email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <input type="text" name="address" id="edit_address" class="form-control" placeholder="Enter your address">
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" id="edit_status" class="form-control">
                    <option value="">Select Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close="editCustomerModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Customer Modal -->
<div class="modal-overlay" id="addCustomerModal">
    <div class="modal">
        <h2 class="modal-title">Add Customer</h2>
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Customer ID</label>
                <input type="text" name="customer_id" class="form-control @error('customer_id') is-invalid @enderror" value="{{ old('customer_id') }}" placeholder="Enter your ID">
                @error('customer_id')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Customer Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter your name">
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Enter your email">
                @error('email')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" placeholder="Enter your address">
                @error('address')<span class="form-error">{{ $message }}</span>@enderror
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
                <button type="button" class="btn btn-secondary" data-modal-close="addCustomerModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('addCustomerModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    });
</script>
@endif

@push('scripts')
<script>
    function openEditCustomerModal(id, customerId, name, email, address, status) {
        document.querySelectorAll('.action-popup.open').forEach(p => p.classList.remove('open'));
        document.getElementById('editCustomerForm').action = '/customers/' + id;
        document.getElementById('edit_customer_id').value = customerId;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_address').value = address;
        document.getElementById('edit_status').value = status;
        document.getElementById('editCustomerModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
</script>
@endpush

@endsection