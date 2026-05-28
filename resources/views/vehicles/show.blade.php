<x-app-layout>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
    .wrap { padding: 2rem 1rem; max-width: 1280px; margin: 0 auto; }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }
    .page-header-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .page-title {
        font-size: 1.4rem;
        font-weight: 900;
        color: #fff;
        letter-spacing: -0.02em;
    }
    .header-actions { display: flex; gap: 0.6rem; }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        color: #777;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
    }
    .back-btn:hover { background: #242424; color: #ccc; }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: #E8500A;
        color: #fff;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 0.55rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        transition: opacity 0.2s;
    }
    .btn-primary:hover { opacity: 0.88; }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #1e1e1e;
        color: #888;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.55rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        border: 1px solid #2a2a2a;
        transition: background 0.2s, color 0.2s;
    }
    .btn-secondary:hover { background: #242424; color: #ccc; }

    .alert-success {
        background: rgba(34,197,94,0.08);
        border: 1px solid rgba(74,222,128,0.2);
        color: #4ade80;
        font-size: 0.8rem;
        padding: 0.65rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.25rem;
    }
    .alert-info {
        background: rgba(59,130,246,0.08);
        border: 1px solid rgba(96,165,250,0.2);
        color: #60a5fa;
        font-size: 0.8rem;
        padding: 0.65rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.25rem;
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
    @media (min-width: 640px) {
        .info-cell { border-bottom: none; }
        .info-cell:last-child { border-right: none; }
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
        font-size: 0.88rem;
        font-weight: 600;
        color: #e5e5e5;
    }

    .due-card {
        background: rgba(245,158,11,0.06);
        border: 1px solid rgba(245,158,11,0.2);
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 1.25rem;
    }
    .due-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid rgba(245,158,11,0.12);
        font-size: 0.85rem;
        font-weight: 700;
        color: #fbbf24;
    }
    .due-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.8rem 1.25rem;
        border-bottom: 1px solid rgba(245,158,11,0.08);
        flex-wrap: wrap;
    }
    .due-row:last-child { border-bottom: none; }
    .due-name { font-size: 0.82rem; font-weight: 600; color: #fcd34d; }
    .due-meta { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }
    .due-date { font-size: 0.72rem; color: #b45309; }
    .badge-overdue {
        font-size: 0.65rem; font-weight: 700; padding: 0.2rem 0.55rem; border-radius: 999px;
        background: rgba(248,113,113,0.12); color: #f87171; border: 1px solid rgba(248,113,113,0.2);
    }
    .badge-due-soon {
        font-size: 0.65rem; font-weight: 700; padding: 0.2rem 0.55rem; border-radius: 999px;
        background: rgba(251,191,36,0.1); color: #fbbf24; border: 1px solid rgba(251,191,36,0.2);
    }

    .record-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #1a1a1a;
    }
    .record-row:last-child { border-bottom: none; }
    .record-main { flex: 1; min-width: 0; }
    .record-name { font-size: 0.85rem; font-weight: 600; color: #e5e5e5; }
    .record-shop { font-size: 0.72rem; color: #555; margin-left: 0.4rem; }
    .record-notes { font-size: 0.75rem; color: #555; margin-top: 0.25rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .record-tags { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.5rem; }
    .record-tag {
        display: inline-flex; align-items: center; gap: 0.3rem;
        font-size: 0.68rem; color: #555; background: #1e1e1e;
        border: 1px solid #2a2a2a; padding: 0.2rem 0.55rem; border-radius: 5px;
    }
    .record-right { text-align: right; flex-shrink: 0; }
    .record-cost { font-size: 0.85rem; font-weight: 700; color: #4ade80; }
    .record-actions { display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem; margin-top: 0.5rem; }
    .action-link {
        font-size: 0.72rem; font-weight: 600; text-decoration: none;
        transition: opacity 0.2s; background: none; border: none;
        cursor: pointer; font-family: inherit; padding: 0;
    }
    .action-edit { color: #60a5fa; }
    .action-delete { color: #f87171; }
    .action-link:hover { opacity: 0.7; }

    .status-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        border: none;
        cursor: pointer;
        font-family: inherit;
        text-decoration: none;
        transition: opacity 0.15s;
        margin-top: 0.35rem;
    }
    .status-btn:hover { opacity: 0.75; }
    .btn-start    { background: rgba(96,165,250,0.12); color: #60a5fa; border: 1px solid rgba(96,165,250,0.25); }
    .btn-complete { background: rgba(74,222,128,0.12); color: #4ade80; border: 1px solid rgba(74,222,128,0.25); }
    .btn-pay      { background: rgba(232,80,10,0.12);  color: #E8500A; border: 1px solid rgba(232,80,10,0.25); }

    .empty {
        padding: 3rem 1.25rem; text-align: center;
        display: flex; flex-direction: column; align-items: center; gap: 0.5rem; color: #444;
    }
    .empty svg { color: #2a2a2a; }
    .empty-title { font-size: 0.85rem; font-weight: 600; color: #555; }
    .empty a { font-size: 0.78rem; color: #E8500A; text-decoration: none; font-weight: 600; margin-top: 0.25rem; }
    .empty a:hover { opacity: 0.8; }

    .pagination-wrap { padding: 1rem 1.25rem; border-top: 1px solid #1e1e1e; }
</style>

<div class="wrap">

    <div class="page-header">
        <div class="page-header-left">
            <a href="{{ route('dashboard') }}" class="back-btn">
                <i data-lucide="arrow-left" style="width:14px;height:14px;"></i>
            </a>
            <p class="page-title">
                <span style="color:#555;font-weight:500;font-size:1rem;margin-right:0.4rem;">Viewing Vehicle:</span>{{ $vehicle->display_name }}
            </p>
        </div>
        <div class="header-actions">
            <a href="{{ route('maintenance.create', ['vehicle_id' => $vehicle->id]) }}" class="btn-primary">
                <i data-lucide="plus" style="width:14px;height:14px;"></i>
                Log Service
            </a>
            @if(auth()->user()->is_admin)
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn-secondary">
                    <i data-lucide="pencil" style="width:13px;height:13px;"></i>
                    Edit
                </a>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if (session('info'))
        <div class="alert-info">{{ session('info') }}</div>
    @endif

    {{-- Vehicle Info --}}
    <div class="card">
        <div class="info-grid">
            <div class="info-cell">
                <p class="info-label">Make & Model</p>
                <p class="info-value">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</p>
            </div>
            @if ($vehicle->plate_number)
                <div class="info-cell">
                    <p class="info-label">Plate</p>
                    <p class="info-value" style="letter-spacing:0.08em;">{{ $vehicle->plate_number }}</p>
                </div>
            @endif
            @if ($vehicle->color)
                <div class="info-cell">
                    <p class="info-label">Color</p>
                    <p class="info-value">{{ $vehicle->color }}</p>
                </div>
            @endif
            <div class="info-cell">
                <p class="info-label">Current Mileage</p>
                <p class="info-value">{{ number_format($vehicle->current_mileage) }} km</p>
            </div>
        </div>
    </div>

    {{-- Due Services --}}
    @if ($dueServices->count())
        <div class="due-card">
            <div class="due-header">
                <i data-lucide="triangle-alert" style="width:15px;height:15px;"></i>
                Services Due
            </div>
            @foreach ($dueServices as $record)
                <div class="due-row">
                    <p class="due-name">{{ $record->serviceType->name }}</p>
                    <div class="due-meta">
                        @if ($record->next_service_date)
                            <span class="due-date">{{ $record->next_service_date->format('M d, Y') }}</span>
                        @endif
                        @if ($record->next_service_mileage)
                            <span class="due-date">{{ number_format($record->next_service_mileage) }} km</span>
                        @endif
                        @if ($record->isOverdueByDate())
                            <span class="badge-overdue">Overdue</span>
                        @else
                            <span class="badge-due-soon">Due Soon</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Service History --}}
    <div class="card">
        <div class="card-header">
            <span class="card-header-title">Service History</span>
            <span class="card-header-sub">{{ $records->total() }} records</span>
        </div>

        @if ($records->isEmpty())
            <div class="empty">
                <i data-lucide="wrench" style="width:40px;height:40px;"></i>
                <p class="empty-title">No service records yet</p>
                <a href="{{ route('maintenance.create', ['vehicle_id' => $vehicle->id]) }}">
                    Log your first service →
                </a>
            </div>
        @else
            @foreach ($records as $record)
                <div class="record-row">

                    {{-- Left side --}}
                    <div class="record-main">
                        <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                            <p class="record-name">
                                {{ $record->serviceType->name }}
                                @if ($record->shop_name)
                                    <span class="record-shop">@ {{ $record->shop_name }}</span>
                                @endif
                            </p>
                            <span style="font-size:0.62rem;font-weight:700;padding:0.15rem 0.5rem;
                                         border-radius:999px;color:{{ $record->statusColor() }};
                                         background:{{ $record->statusColor() }}18;
                                         border:1px solid {{ $record->statusColor() }}33;">
                                {{ $record->statusLabel() }}
                            </span>
                        </div>
                        @if ($record->notes)
                            <p class="record-notes">{{ $record->notes }}</p>
                        @endif
                        <div class="record-tags">
                            <span class="record-tag">
                                <i data-lucide="calendar" style="width:10px;height:10px;"></i>
                                {{ $record->service_date->format('M d, Y') }}
                            </span>
                            <span class="record-tag">
                                <i data-lucide="gauge" style="width:10px;height:10px;"></i>
                                {{ number_format($record->mileage_at_service) }} km
                            </span>
                            @if ($record->next_service_date)
                                <span class="record-tag">
                                    <i data-lucide="clock" style="width:10px;height:10px;"></i>
                                    Next: {{ $record->next_service_date->format('M d, Y') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Right side --}}
                    <div class="record-right">
                        @if ($record->cost)
                            <p class="record-cost">₱{{ number_format($record->cost, 2) }}</p>
                        @endif

                        {{-- Status workflow — ADMIN ONLY --}}
                        @if(auth()->user()->is_admin)
                            @if ($record->isPending())
                                <form action="{{ route('maintenance.inProgress', $record) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="status-btn btn-start">
                                        <i data-lucide="play" style="width:10px;height:10px;"></i>
                                        Start Work
                                    </button>
                                </form>
                            @elseif ($record->isInProgress())
                                <form action="{{ route('maintenance.complete', $record) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="status-btn btn-complete">
                                        <i data-lucide="check" style="width:10px;height:10px;"></i>
                                        Mark Complete
                                    </button>
                                </form>
                            @endif
                        @endif

                        {{-- Payment status — visible to everyone --}}
                        @if ($record->isCompleted())
                            @if ($record->isPaid())
                                <p style="font-size:0.65rem;font-weight:700;color:#4ade80;margin-top:0.25rem;">
                                    ✓ Paid · {{ ucfirst($record->payment_method) }}
                                </p>
                            @elseif ($record->isWaived())
                                <p style="font-size:0.65rem;font-weight:700;color:#fbbf24;margin-top:0.25rem;">
                                    Waived
                                </p>
                            @else
                                <a href="{{ route('payments.show', $record) }}" class="status-btn btn-pay">
                                    <i data-lucide="philippine-peso" style="width:10px;height:10px;"></i>
                                    Pay Now
                                </a>
                            @endif
                        @endif

                        {{-- Edit / Delete — ADMIN ONLY --}}
                        @if(auth()->user()->is_admin)
                            <div class="record-actions">
                                <a href="{{ route('maintenance.edit', $record) }}" class="action-link action-edit">Edit</a>
                                <form action="{{ route('maintenance.destroy', $record) }}" method="POST"
                                      onsubmit="return confirm('Delete this record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-link action-delete">Delete</button>
                                </form>
                            </div>
                        @endif

                    </div>
                </div>
            @endforeach

            <div class="pagination-wrap">
                {{ $records->links() }}
            </div>
        @endif
    </div>

</div>

<script>lucide.createIcons();</script>

</x-app-layout>