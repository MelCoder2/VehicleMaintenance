<x-app-layout>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
    .wrap { padding: 2rem 1rem; max-width: 1280px; margin: 0 auto; }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.78rem;
        color: #555;
        text-decoration: none;
        margin-bottom: 1.25rem;
        transition: color 0.2s;
    }
    .back-link:hover { color: #E8500A; }

    .page-title {
        font-size: 1.4rem;
        font-weight: 900;
        color: #fff;
        letter-spacing: -0.02em;
        margin-bottom: 1.5rem;
    }

    .card {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 1.25rem;
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #1e1e1e;
    }
    .card-header-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #e5e5e5;
    }
    .card-header-sub {
        font-size: 0.72rem;
        color: #555;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0;
    }
    @media (min-width: 640px) {
        .info-grid { grid-template-columns: repeat(4, 1fr); }
    }
    .info-cell {
        padding: 1.1rem 1.25rem;
        border-right: 1px solid #1e1e1e;
        border-bottom: 1px solid #1e1e1e;
    }
    .info-cell:last-child { border-right: none; }
    @media (min-width: 640px) {
        .info-cell:nth-child(2) { border-right: 1px solid #1e1e1e; }
        .info-cell { border-bottom: none; }
    }
    .info-label {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #555;
        margin-bottom: 0.35rem;
    }
    .info-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: #e5e5e5;
    }

    .row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #1a1a1a;
    }
    .row:last-child { border-bottom: none; }

    .row-title {
        font-size: 0.82rem;
        font-weight: 600;
        color: #e5e5e5;
    }
    .row-sub {
        font-size: 0.7rem;
        color: #555;
        margin-top: 0.2rem;
    }
    .row-cost {
        font-size: 0.82rem;
        font-weight: 700;
        color: #4ade80;
        flex-shrink: 0;
    }

    .plate-tag {
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 6px;
        background: rgba(232,80,10,0.1);
        color: #E8500A;
        border: 1px solid rgba(232,80,10,0.2);
    }

    .empty {
        padding: 2rem 1.25rem;
        text-align: center;
        font-size: 0.8rem;
        color: #444;
    }
</style>

<div class="wrap">

    <p class="page-title">{{ $user->name }}</p>

    {{-- User Info --}}
    <div class="card">
        <div class="info-grid">
            <div class="info-cell">
                <p class="info-label">Email</p>
                <p class="info-value">{{ $user->email }}</p>
            </div>
            <div class="info-cell">
                <p class="info-label">Joined</p>
                <p class="info-value">{{ $user->created_at->format('M d, Y') }}</p>
            </div>
            <div class="info-cell">
                <p class="info-label">Vehicles</p>
                <p class="info-value">{{ $user->vehicles->count() }}</p>
            </div>
            <div class="info-cell">
                <p class="info-label">Total Spent</p>
                <p class="info-value">₱{{ number_format($totalSpent, 2) }}</p>
            </div>
        </div>
    </div>

    {{-- Vehicles --}}
@forelse ($user->vehicles as $vehicle)
    <div class="card">
        <div class="card-header">
            <div>
                <p class="card-header-title">
                    {{ $vehicle->display_name }}
                    @if ($vehicle->plate_number)
                        <span class="plate-tag" style="margin-left:0.4rem;">{{ $vehicle->plate_number }}</span>
                    @endif
                </p>
            </div>
            <span class="card-header-sub">{{ number_format($vehicle->current_mileage) }} km</span>
        </div>

        @if ($vehicle->maintenanceRecords->isEmpty())
            <div class="empty">No service records.</div>
        @else
            @foreach ($vehicle->maintenanceRecords->sortByDesc('service_date') as $record)
                <div class="row">
                    <div>
                        <p class="row-title">{{ $record->serviceType->name }}</p>
                        <p class="row-sub">
                            {{ $record->service_date->format('M d, Y') }}
                            · {{ number_format($record->mileage_at_service) }} km
                            @if ($record->shop_name) · {{ $record->shop_name }} @endif
                        </p>
                        @if ($record->isPaid())
                            <p style="font-size:0.65rem;color:#4ade80;margin-top:0.2rem;font-weight:700;">
                                ✓ Paid via {{ ucfirst($record->payment_method) }}
                                @if($record->payment_reference) · {{ $record->payment_reference }} @endif
                            </p>
                        @elseif ($record->isWaived())
                            <p style="font-size:0.65rem;color:#fbbf24;margin-top:0.2rem;font-weight:700;">Waived</p>
                        @else
                            <p style="font-size:0.65rem;color:#f87171;margin-top:0.2rem;font-weight:700;">Unpaid</p>
                        @endif
                    </div>
                    @if ($record->cost)
                        <p class="row-cost" style="{{ $record->isUnpaid() ? 'color:#f87171;' : '' }}">
                            ₱{{ number_format($record->cost, 2) }}
                        </p>
                    @endif
                </div>
            @endforeach  {{-- FIX: was missing, @empty/@endforelse were misplaced here --}}
        @endif

    </div>  {{-- FIX: closes .card, was missing --}}

@empty
    <div class="card">
        <div class="empty">This user has no vehicles yet.</div>
    </div>
@endforelse

</div>

<script>lucide.createIcons();</script>

</x-app-layout>