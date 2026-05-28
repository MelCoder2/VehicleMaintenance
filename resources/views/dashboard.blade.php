<x-app-layout>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>

    /* ── Full vehicle cards ── */
.v-card {
    background: #161616;
    border: 1px solid #242424;
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.v-card-body { padding: 1.25rem; flex: 1; }
.v-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 0.75rem;
    margin-bottom: 1rem;
}
.v-name { font-size: 1rem; font-weight: 800; color: #fff; line-height: 1.2; }
.v-plate { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #555; margin-top: 0.25rem; }
.status-badge { font-size: 0.65rem; font-weight: 700; padding: 0.25rem 0.6rem; border-radius: 999px; flex-shrink: 0; white-space: nowrap; }
.status-due { background: rgba(248,113,113,0.12); color: #f87171; border: 1px solid rgba(248,113,113,0.2); }
.status-ok  { background: rgba(74,222,128,0.1);  color: #4ade80; border: 1px solid rgba(74,222,128,0.2); }
.v-meta { display: flex; flex-wrap: wrap; gap: 0.5rem; }
.meta-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.72rem;
    color: #666;
    background: #1e1e1e;
    border: 1px solid #2a2a2a;
    padding: 0.25rem 0.6rem;
    border-radius: 6px;
}
.v-card-footer { display: flex; border-top: 1px solid #1e1e1e; }
.v-action {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    padding: 0.75rem 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    background: none;
    cursor: pointer;
    font-family: inherit;
    transition: background 0.15s;
    border-right: 1px solid #1e1e1e;
    color: #777;
}
.v-action:last-child { border-right: none; }
.v-action:hover { background: #1c1c1c; color: #ccc; }
.v-action-delete { color: #664444; }
.v-action-delete:hover { background: rgba(248,113,113,0.06); color: #f87171; }

    .dash-wrap {
        padding: 2rem 1rem;
        max-width: 1280px;
        margin: 0 auto;
    }

    /* ── Flash ── */
    .flash-success {
        background: rgba(34,197,94,0.08);
        border: 1px solid rgba(34,197,94,0.2);
        color: #4ade80;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        font-size: 0.82rem;
        margin-bottom: 1.5rem;
    }

    /* ── Stat cards ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1.75rem;
    }
    @media (min-width: 640px) {
        .stats-grid { grid-template-columns: repeat(4, 1fr); }
    }

    .stat-card {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .stat-card::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.02) 0%, transparent 60%);
        pointer-events: none;
    }

    .stat-icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    .stat-icon-wrap.orange { background: rgba(232,80,10,0.15); color: #E8500A; }
    .stat-icon-wrap.red    { background: rgba(239,68,68,0.15);  color: #f87171; }
    .stat-icon-wrap.green  { background: rgba(34,197,94,0.15);  color: #4ade80; }
    .stat-icon-wrap.purple { background: rgba(168,85,247,0.15); color: #c084fc; }

    .stat-label {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #555;
        margin-bottom: 0.35rem;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 900;
        color: #fff;
        letter-spacing: -0.03em;
        line-height: 1;
    }
    .stat-value.danger { color: #f87171; }

    /* ── Panel grid ── */
    .panels-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
    }
    @media (min-width: 1024px) {
        .panels-grid { grid-template-columns: 1fr 1fr; }
    }

    /* ── Panel ── */
    .panel {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        overflow: hidden;
    }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #1e1e1e;
    }
    .panel-header-left {
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .panel-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .panel-icon.orange { background: rgba(232,80,10,0.15); color: #E8500A; }
    .panel-icon.blue   { background: rgba(59,130,246,0.15); color: #60a5fa; }

    .panel-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #e5e5e5;
    }

    /* ── Rows ── */
    .panel-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid #1a1a1a;
        gap: 0.75rem;
    }
    .panel-row:last-child { border-bottom: none; }

    .row-main { flex: 1; min-width: 0; }
    .row-name {
        font-size: 0.82rem;
        font-weight: 600;
        color: #e5e5e5;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .row-sub {
        font-size: 0.7rem;
        color: #555;
        margin-top: 0.15rem;
    }
    .row-right { text-align: right; flex-shrink: 0; }
    .row-right-top {
        font-size: 0.75rem;
        font-weight: 600;
        color: #ccc;
    }
    .row-right-sub {
        font-size: 0.7rem;
        color: #555;
        margin-top: 0.15rem;
    }

    /* ── Badges ── */
    .badge {
        display: inline-block;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
    }
    .badge-red    { background: rgba(239,68,68,0.12);  color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
    .badge-amber  { background: rgba(251,191,36,0.12); color: #fbbf24; border: 1px solid rgba(251,191,36,0.2); }
    .badge-blue   { background: rgba(96,165,250,0.12); color: #60a5fa; border: 1px solid rgba(96,165,250,0.2); }

    /* ── Action buttons ── */
    .btn-done {
        margin-top: 0.4rem;
        font-size: 0.72rem;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
        font-weight: 700;
        background: #E8500A;
        color: #fff;
        border: none;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .btn-done:hover { opacity: 0.85; }

    .btn-start {
        margin-top: 0.4rem;
        font-size: 0.72rem;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
        font-weight: 700;
        background: rgba(96,165,250,0.12);
        color: #60a5fa;
        border: 1px solid rgba(96,165,250,0.25);
        cursor: pointer;
        transition: opacity 0.15s;
        font-family: inherit;
    }
    .btn-start:hover { opacity: 0.85; }

    .btn-complete {
        margin-top: 0.4rem;
        font-size: 0.72rem;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
        font-weight: 700;
        background: rgba(74,222,128,0.12);
        color: #4ade80;
        border: 1px solid rgba(74,222,128,0.25);
        cursor: pointer;
        transition: opacity 0.15s;
        font-family: inherit;
    }
    .btn-complete:hover { opacity: 0.85; }

    /* ── Cost pill ── */
    .cost-pill {
        font-size: 0.72rem;
        font-weight: 700;
        color: #4ade80;
        margin-top: 0.15rem;
    }

    /* ── Empty state ── */
    .empty-state {
        padding: 2.5rem 1.25rem;
        text-align: center;
        color: #444;
        font-size: 0.8rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }
    .empty-state svg { color: #2a2a2a; }

    /* ── Vehicle cards ── */
    .vehicles-section { margin-top: 1.5rem; }
    .vehicles-heading {
        font-size: 1.1rem;
        font-weight: 700;
        color: #e5e5e5;
        margin-bottom: 1rem;
    }
    .vehicles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }

    .vehicle-card {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        padding: 1.25rem;
        text-decoration: none;
        display: block;
        transition: border-color 0.15s, background 0.15s;
    }
    .vehicle-card:hover {
        background: #1c1c1c;
        border-color: #333;
    }

    .vehicle-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.85rem;
    }
    .vehicle-car-icon { color: #E8500A; }

    .badge-due { background: rgba(239,68,68,0.12);  color: #f87171; border: 1px solid rgba(239,68,68,0.2);  font-size: 0.65rem; font-weight: 700; padding: 0.2rem 0.55rem; border-radius: 999px; }
    .badge-ok  { background: rgba(34,197,94,0.12);  color: #4ade80; border: 1px solid rgba(34,197,94,0.2);  font-size: 0.65rem; font-weight: 700; padding: 0.2rem 0.55rem; border-radius: 999px; }

    .vehicle-name  { font-size: 0.85rem; font-weight: 700; color: #e5e5e5; }
    .vehicle-plate { font-size: 0.7rem;  color: #555; margin-top: 0.2rem; }
    .vehicle-km    { font-size: 0.72rem; color: #555; margin-top: 0.5rem; }
</style>

<div class="dash-wrap">

    {{-- Flash --}}
    @if (session('success'))
        <div class="flash-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon-wrap orange">
                <i data-lucide="car" style="width:18px;height:18px;"></i>
            </div>
            <p class="stat-label">Vehicles</p>
            <p class="stat-value">{{ $vehicles->count() }}</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap red">
                <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
            </div>
            <p class="stat-label">Due / Overdue</p>
            <p class="stat-value {{ $dueServices->count() > 0 ? 'danger' : '' }}">
                {{ $dueServices->count() }}
            </p>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap green">
                <i data-lucide="wrench" style="width:18px;height:18px;"></i>
            </div>
            <p class="stat-label">Total Services</p>
            <p class="stat-value">
                {{ $vehicles->sum(fn($v) => $v->maintenanceRecords->count()) }}
            </p>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap purple">
                <i data-lucide="philippine-peso" style="width:18px;height:18px;"></i>
            </div>
            <p class="stat-label">Total Paid</p>
            <p class="stat-value">
                ₱{{ number_format($vehicles->sum(fn($v) => $v->maintenanceRecords->where('payment_status','paid')->sum('cost')), 0) }}
            </p>
        </div>
    </div>

    {{-- Panels --}}
    <div class="panels-grid">

        {{-- Due / Overdue --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-header-left">
                    <div class="panel-icon orange">
                        <i data-lucide="alert-triangle" style="width:15px;height:15px;"></i>
                    </div>
                    <span class="panel-title">Due &amp; Overdue Services</span>
                </div>
            </div>

            @forelse ($dueServices as $record)
                <div class="panel-row">
                    <div class="row-main">
                        <p class="row-name">{{ $record->serviceType->name }}</p>
                        <p class="row-sub">{{ $record->vehicle_display }}</p>
                    </div>
                    <div class="row-right">
                        @if ($record->isOverdueByDate())
                            <span class="badge badge-red">Overdue</span>
                        @else
                            <span class="badge badge-amber">Due Soon</span>
                        @endif
                        @if ($record->next_service_date)
                            <p class="row-right-sub">{{ $record->next_service_date->format('M d, Y') }}</p>
                        @endif

                        {{-- Workflow buttons — ADMIN ONLY --}}
                        @if(auth()->user()->is_admin)
                            @if ($record->isPending())
                                <form method="POST" action="{{ route('maintenance.inProgress', $record) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-start">▷ Start Work</button>
                                </form>
                            @elseif ($record->isInProgress())
                                <form method="POST" action="{{ route('maintenance.complete', $record) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-complete">✓ Mark Done</button>
                                </form>
                            @endif
                        @endif

                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i data-lucide="circle-check" style="width:32px;height:32px;"></i>
                    All services are up to date!
                </div>
            @endforelse
        </div>

        {{-- Recent Services --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-header-left">
                    <div class="panel-icon blue">
                        <i data-lucide="wrench" style="width:15px;height:15px;"></i>
                    </div>
                    <span class="panel-title">Recent Services</span>
                </div>
            </div>

            @forelse ($recentRecords as $record)
                <div class="panel-row">
                    <div class="row-main">
                        <p class="row-name">{{ $record->serviceType->name }}</p>
                        <p class="row-sub">{{ $record->vehicle->display_name }}</p>
                    </div>
                    <div class="row-right">
                        <p class="row-right-top">{{ $record->service_date->format('M d, Y') }}</p>
                        @if ($record->cost)
                            <p class="cost-pill">₱{{ number_format($record->cost, 0) }}</p>
                        @endif
                        @if ($record->isPaid())
                            <p style="font-size:0.62rem;color:#4ade80;margin-top:0.15rem;font-weight:700;">✓ Paid</p>
                        @elseif ($record->isWaived())
                            <p style="font-size:0.62rem;color:#fbbf24;margin-top:0.15rem;font-weight:700;">Waived</p>
                        @else
                            <a href="{{ route('payments.show', $record) }}"
                               style="font-size:0.62rem;color:#E8500A;margin-top:0.15rem;font-weight:700;
                                      text-decoration:none;display:block;">
                                Unpaid →
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i data-lucide="wrench" style="width:32px;height:32px;"></i>
                    No services logged yet.
                </div>
            @endforelse

        </div>
    </div>

    {{-- Vehicle Cards --}}
    @if ($vehicles->count())
        <div class="vehicles-section">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                <p class="vehicles-heading" style="margin-bottom:0;">Your Vehicles</p>
                <a href="{{ route('vehicles.create') }}" class="btn-done" style="text-decoration:none;padding:0.35rem 0.9rem;">
                    + Add Vehicle
                </a>
            </div>
            <div class="vehicles-grid">
                @foreach ($vehicles as $vehicle)
                    <div class="v-card">
                        <div class="v-card-body">
                            <div class="v-card-top">
                                <div>
                                    <p class="v-name">{{ $vehicle->display_name }}</p>
                                    @if ($vehicle->plate_number)
                                        <p class="v-plate">{{ $vehicle->plate_number }}</p>
                                    @endif
                                </div>
                                @php $due = $vehicle->dueServices()->count() @endphp
                                @if ($due > 0)
                                    <span class="status-badge status-due">{{ $due }} due</span>
                                @else
                                    <span class="status-badge status-ok">All OK</span>
                                @endif
                            </div>
                            <div class="v-meta">
                                @if ($vehicle->color)
                                    <span class="meta-tag">
                                        <i data-lucide="palette" style="width:11px;height:11px;"></i>
                                        {{ $vehicle->color }}
                                    </span>
                                @endif
                                <span class="meta-tag">
                                    <i data-lucide="gauge" style="width:11px;height:11px;"></i>
                                    {{ number_format($vehicle->current_mileage) }} km
                                </span>
                                <span class="meta-tag">
                                    <i data-lucide="wrench" style="width:11px;height:11px;"></i>
                                    {{ $vehicle->maintenanceRecords->count() }} services
                                </span>
                            </div>
                        </div>
                        <div class="v-card-footer">
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="v-action">
                                <i data-lucide="eye" style="width:13px;height:13px;"></i>
                                View
                            </a>
                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="v-action">
                                <i data-lucide="pencil" style="width:13px;height:13px;"></i>
                                Edit
                            </a>
                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST"
                                  onsubmit="return confirm('Delete this vehicle and all its records?')"
                                  style="flex:1;display:flex;">
                                @csrf @method('DELETE')
                                <button type="submit" class="v-action v-action-delete" style="width:100%;">
                                    <i data-lucide="trash-2" style="width:13px;height:13px;"></i>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

<script>lucide.createIcons();</script>

</x-app-layout>