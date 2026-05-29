<x-app-layout>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
    .admin-wrap {
        padding: 2rem 1rem;
        max-width: 1280px;
        margin: 0 auto;
    }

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
    .stat-icon-wrap.blue   { background: rgba(59,130,246,0.15); color: #60a5fa; }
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

    .panels-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
    }
    @media (min-width: 1024px) {
        .panels-grid { grid-template-columns: 1fr 1fr; }
    }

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

    .panel-link {
        font-size: 0.72rem;
        color: #444;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.2rem;
        transition: color 0.2s;
    }
    .panel-link:hover { color: #E8500A; }

    .panel-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid #1a1a1a;
        text-decoration: none;
        transition: background 0.15s;
        gap: 0.75rem;
    }
    .panel-row:last-child { border-bottom: none; }
    a.panel-row:hover { background: #1c1c1c; }

    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #E8500A, #ff7a3d);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
        text-transform: uppercase;
    }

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
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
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

    .vehicle-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background: rgba(232,80,10,0.12);
        color: #E8500A;
        border: 1px solid rgba(232,80,10,0.2);
    }

    .service-chip {
        display: inline-block;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 6px;
        background: rgba(96,165,250,0.1);
        color: #60a5fa;
        border: 1px solid rgba(96,165,250,0.15);
        white-space: nowrap;
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cost-pill {
        font-size: 0.72rem;
        font-weight: 700;
        color: #4ade80;
    }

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
</style>

<div class="admin-wrap">

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon-wrap orange">
                <i data-lucide="users" style="width:18px;height:18px;"></i>
            </div>
            <p class="stat-label">Total Users</p>
            <p class="stat-value">{{ $stats['total_users'] }}</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap blue">
                <i data-lucide="car" style="width:18px;height:18px;"></i>
            </div>
            <p class="stat-label">Total Vehicles</p>
            <p class="stat-value">{{ $stats['total_vehicles'] }}</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap green">
                <i data-lucide="wrench" style="width:18px;height:18px;"></i>
            </div>
            <p class="stat-label">Total Services</p>
            <p class="stat-value">{{ $stats['total_services'] }}</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap purple">
                <i data-lucide="philippine-peso" style="width:18px;height:18px;"></i>
            </div>
            <p class="stat-label">Total Revenue</p>
            <p class="stat-value">₱{{ number_format($stats['total_revenue'], 0) }}</p>
        </div>
    </div>

    {{-- Pending payments alert --}}
    @if ($stats['unpaid_count'] > 0)
    <div style="background:rgba(245,158,11,0.07);border:1px solid rgba(245,158,11,0.18);
                border-radius:12px;padding:0.85rem 1.25rem;margin-bottom:1.5rem;
                display:flex;align-items:center;gap:0.6rem;">
        <i data-lucide="clock" style="width:16px;height:16px;color:#fbbf24;flex-shrink:0;"></i>
        <span style="font-size:0.82rem;font-weight:700;color:#fbbf24;">
            {{ $stats['unpaid_count'] }} unpaid record{{ $stats['unpaid_count'] > 1 ? 's' : '' }}
        </span>
        <span style="font-size:0.78rem;color:#78716c;">
            · ₱{{ number_format($stats['pending_payments'], 2) }} outstanding
        </span>
    </div>
    @endif

    {{-- Panels --}}
    <div class="panels-grid">

        {{-- Recent Users --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-header-left">
                    <div class="panel-icon orange">
                        <i data-lucide="users" style="width:15px;height:15px;"></i>
                    </div>
                    <span class="panel-title">Recent Users</span>
                </div>
                <a href="{{ route('admin.users.index') }}" class="panel-link">
                    View all
                    <i data-lucide="arrow-right" style="width:12px;height:12px;"></i>
                </a>
            </div>

            @forelse ($recentUsers as $user)
                <a href="{{ route('admin.users.show', $user) }}" class="panel-row">
                    <div class="user-avatar">{{ substr($user->name, 0, 2) }}</div>
                    <div class="row-main">
                        <p class="row-name">{{ $user->name }}</p>
                        <p class="row-sub">{{ $user->email }}</p>
                    </div>
                    <div class="row-right">
                        <span class="vehicle-badge">
                            <i data-lucide="car" style="width:10px;height:10px;"></i>
                            {{ $user->vehicles_count }}
                        </span>
                        <p class="row-right-sub">{{ $user->created_at->diffForHumans() }}</p>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    <i data-lucide="users" style="width:32px;height:32px;"></i>
                    No users yet.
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

            @forelse ($recentServices as $record)
                @if ($record->vehicle)
                <div class="panel-row">
                    <div class="row-main">
                        <p class="row-name">
                            <span class="service-chip">{{ $record->serviceType->name }}</span>
                        </p>
                        <p class="row-sub" style="margin-top:0.4rem;">
                            {{ $record->vehicle->display_name }}
                            <span style="color:#383838;"> · </span>
                            {{ $record->vehicle->user?->name ?? 'Unknown User' }}
                        </p>
                    </div>
                    <div class="row-right">
                        <p class="row-right-top">{{ $record->service_date->format('M d, Y') }}</p>
                        @if ($record->cost)
                            <p class="cost-pill">₱{{ number_format($record->cost, 0) }}</p>
                        @endif

                        {{-- Status workflow --}}
                        @if ($record->isPending())
                            <form action="{{ route('maintenance.inProgress', $record) }}" method="POST" style="margin-top:0.35rem;">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    style="font-size:0.62rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:999px;
                                           background:rgba(96,165,250,0.1);color:#60a5fa;
                                           border:1px solid rgba(96,165,250,0.2);cursor:pointer;font-family:inherit;">
                                    ▷ Start Work
                                </button>
                            </form>

                        @elseif ($record->isInProgress())
                            <form action="{{ route('maintenance.complete', $record) }}" method="POST" style="margin-top:0.35rem;">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    style="font-size:0.62rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:999px;
                                           background:rgba(74,222,128,0.1);color:#4ade80;
                                           border:1px solid rgba(74,222,128,0.2);cursor:pointer;font-family:inherit;">
                                    ✓ Mark Complete
                                </button>
                            </form>

                        @elseif ($record->isCompleted())
                            @if ($record->isPaid())
                                <p style="font-size:0.62rem;color:#4ade80;margin-top:0.25rem;font-weight:700;">
                                    ✓ Paid · {{ ucfirst($record->payment_method) }}
                                </p>
                            @elseif ($record->isWaived())
                                <p style="font-size:0.62rem;color:#fbbf24;margin-top:0.25rem;font-weight:700;">Waived</p>
                            @else
                                <div style="display:flex;gap:0.4rem;margin-top:0.35rem;justify-content:flex-end;">
                                    <a href="{{ route('payments.show', $record) }}"
                                        style="font-size:0.62rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:999px;
                                               background:rgba(232,80,10,0.1);color:#E8500A;
                                               border:1px solid rgba(232,80,10,0.2);text-decoration:none;">
                                        Record Payment
                                    </a>
                                    <form action="{{ route('admin.payments.waive', $record) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            style="font-size:0.62rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:999px;
                                                   background:rgba(251,191,36,0.1);color:#fbbf24;
                                                   border:1px solid rgba(251,191,36,0.2);cursor:pointer;font-family:inherit;">
                                            Waive
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
                @endif
            @empty
                <div class="empty-state">
                    <i data-lucide="wrench" style="width:32px;height:32px;"></i>
                    No services logged yet.
                </div>
            @endforelse
        </div>

    </div>
</div>

<script>lucide.createIcons();</script>

</x-app-layout>