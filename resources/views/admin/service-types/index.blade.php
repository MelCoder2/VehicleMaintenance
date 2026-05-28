<x-app-layout>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
    .wrap { padding: 2rem 1rem; max-width: 1280px; margin: 0 auto; }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    .page-title {
        font-size: 1.4rem;
        font-weight: 900;
        color: #fff;
        letter-spacing: -0.02em;
    }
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

    .alert-success {
        background: rgba(34,197,94,0.08);
        border: 1px solid rgba(74,222,128,0.2);
        color: #4ade80;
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
    }

    .row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #1a1a1a;
    }
    .row:last-child { border-bottom: none; }

    .row-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: #e5e5e5;
    }
    .row-desc {
        font-size: 0.72rem;
        color: #555;
        margin-top: 0.2rem;
    }
    .row-intervals {
        display: flex;
        gap: 0.75rem;
        margin-top: 0.3rem;
    }
    .interval-tag {
        font-size: 0.65rem;
        font-weight: 600;
        color: #555;
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        padding: 0.15rem 0.5rem;
        border-radius: 5px;
    }

    .row-right {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        flex-shrink: 0;
    }
    .row-price {
        font-size: 0.85rem;
        font-weight: 700;
        color: #4ade80;
    }
    .action-link {
        font-size: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        transition: opacity 0.2s;
    }
    .action-link:hover { opacity: 0.7; }
    .action-edit { color: #60a5fa; }
    .action-delete {
        background: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 0.75rem;
        font-weight: 600;
        color: #f87171;
        padding: 0;
        transition: opacity 0.2s;
    }
    .action-delete:hover { opacity: 0.7; }

    .empty {
        padding: 2.5rem 1.25rem;
        text-align: center;
        font-size: 0.8rem;
        color: #444;
    }
</style>

<div class="wrap">

    <div class="page-header">
        <p class="page-title">Service Types</p>
        <a href="{{ route('admin.service-types.create') }}" class="btn-primary">
            <i data-lucide="plus" style="width:14px;height:14px;"></i>
            Add Service Type
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        @forelse ($serviceTypes as $type)
            <div class="row">
                <div>
                    <p class="row-name">{{ $type->name }}</p>
                    @if ($type->description)
                        <p class="row-desc">{{ $type->description }}</p>
                    @endif
                    @if ($type->interval_days || $type->interval_miles)
                        <div class="row-intervals">
                            @if ($type->interval_days)
                                <span class="interval-tag">Every {{ $type->interval_days }} days</span>
                            @endif
                            @if ($type->interval_miles)
                                <span class="interval-tag">Every {{ number_format($type->interval_miles) }} km</span>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="row-right">
                    <span class="row-price">₱{{ number_format($type->price, 0) }}</span>
                    <a href="{{ route('admin.service-types.edit', $type) }}" class="action-link action-edit">Edit</a>
                    <form method="POST" action="{{ route('admin.service-types.destroy', $type) }}"
                          onsubmit="return confirm('Delete this service type?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-delete">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty">No service types yet.</div>
        @endforelse
    </div>

</div>

<script>lucide.createIcons();</script>

</x-app-layout>