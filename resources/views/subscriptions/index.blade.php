@extends('layouts.app')
@section('title', 'Subscriptions')

@section('content')
<div class="page-header">
    <h1 class="page-title">Subscriptions</h1>
    <button class="btn btn-primary" data-modal-open="addSubscriptionModal">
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
                    <th>Customer Name</th>
                    <th>Services</th>
                    <th>Services Period</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscriptions as $subscription)
                @php
                $badgeMap = [
                'active' => 'badge-active',
                'inactive' => 'badge-inactive',
                'trial' => 'badge-trial',
                'isolir' => 'badge-isolir',
                'dismantle' => 'badge-dismantle',
                ];
                $badgeClass = $badgeMap[strtolower($subscription->status)] ?? 'badge-dismantle';
                @endphp
                <tr>
                    <td>{{ $subscription->customer->name ?? '-' }}</td>
                    <td>{{ $subscription->service->name ?? '-' }}</td>
                    <td style="color:var(--text-secondary);font-size:13px;">
                        {{ \Carbon\Carbon::parse($subscription->start_date)->format('j M Y') }}
                        –
                        {{ \Carbon\Carbon::parse($subscription->end_date)->format('j M Y') }}
                    </td>
                    <td>
                        <span class="badge {{ $badgeClass }}">
                            {{ ucfirst($subscription->status) }}
                        </span>
                    </td>
                    <td class="action-cell">
                        <button class="action-btn">&#9776;</button>
                        <div class="action-popup">
                            {{-- Active --}}
                            <form method="POST" action="{{ route('subscriptions.status', $subscription->id) }}" style="display:contents">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="active">
                                <button type="submit" class="popup-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="3" />
                                        <path d="M12 1v3M12 20v3M4.22 4.22l2.12 2.12M17.66 17.66l2.12 2.12M1 12h3M20 12h3" />
                                    </svg>
                                    Active
                                </button>
                            </form>
                            {{-- Deactivate --}}
                            <form method="POST" action="{{ route('subscriptions.status', $subscription->id) }}" style="display:contents">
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
                            {{-- Trial --}}
                            <form method="POST" action="{{ route('subscriptions.status', $subscription->id) }}" style="display:contents">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="trial">
                                <button type="submit" class="popup-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18" />
                                    </svg>
                                    Trial
                                </button>
                            </form>
                            {{-- Isolir --}}
                            <form method="POST" action="{{ route('subscriptions.status', $subscription->id) }}" style="display:contents">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="isolir">
                                <button type="submit" class="popup-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="4.93" y1="4.93" x2="19.07" y2="19.07" />
                                    </svg>
                                    Isolir
                                </button>
                            </form>
                            {{-- Dismantle --}}
                            <form method="POST" action="{{ route('subscriptions.status', $subscription->id) }}" style="display:contents">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="dismantle">
                                <button type="submit" class="popup-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="15" y1="9" x2="9" y2="15" />
                                        <line x1="9" y1="9" x2="15" y2="15" />
                                    </svg>
                                    Dismantle
                                </button>
                            </form>
                            <div class="popup-divider"></div>
                            {{-- Delete --}}
                            <form method="POST" action="{{ route('subscriptions.destroy', $subscription->id) }}" style="display:contents">
                                @csrf @method('DELETE')
                                <button type="submit" class="popup-item danger" data-confirm-delete>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                            <p>No subscriptions yet. Add your first subscription.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Subscription Modal -->
<div class="modal-overlay" id="addSubscriptionModal">
    <div class="modal">
        <h2 class="modal-title">Add Subscription</h2>
        <form method="POST" action="{{ route('subscriptions.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror">
                    <option value="">Select Customer</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>
                    @endforeach
                </select>
                @error('customer_id')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Service</label>
                <select name="service_id" class="form-control @error('service_id') is-invalid @enderror">
                    <option value="">Select Service</option>
                    @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                        {{ $service->name }}
                    </option>
                    @endforeach
                </select>
                @error('service_id')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}">
                    @error('start_date')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}">
                    @error('end_date')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control @error('status') is-invalid @enderror">
                    <option value="">Select Status</option>
                    <option value="active" {{ old('status') == 'active'    ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive'  ? 'selected' : '' }}>Inactive</option>
                    <option value="trial" {{ old('status') == 'trial'     ? 'selected' : '' }}>Trial</option>
                    <option value="isolir" {{ old('status') == 'isolir'    ? 'selected' : '' }}>Isolir</option>
                    <option value="dismantle" {{ old('status') == 'dismantle' ? 'selected' : '' }}>Dismantle</option>
                </select>
                @error('status')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close="addSubscriptionModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('addSubscriptionModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    });
</script>
@endif

@endsection