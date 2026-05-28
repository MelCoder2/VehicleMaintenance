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
    .total-badge {
        font-size: 0.72rem;
        font-weight: 600;
        color: #555;
        background: #1c1c1c;
        border: 1px solid #242424;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
    }

    .card {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        overflow: hidden;
    }

    .user-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #1a1a1a;
        text-decoration: none;
        gap: 1rem;
        transition: background 0.15s;
    }
    .user-row:last-child { border-bottom: none; }
    .user-row:hover { background: #1c1c1c; }

    .user-avatar {
        width: 36px;
        height: 36px;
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

    .user-main { flex: 1; min-width: 0; }
    .user-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: #e5e5e5;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .user-email {
        font-size: 0.72rem;
        color: #555;
        margin-top: 0.15rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-meta {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex-shrink: 0;
    }
    .meta-item { text-align: right; }
    .meta-value {
        font-size: 0.82rem;
        font-weight: 700;
        color: #ccc;
    }
    .meta-label {
        font-size: 0.65rem;
        color: #555;
        margin-top: 0.1rem;
    }

    .joined-text {
        font-size: 0.7rem;
        color: #444;
    }

    .pagination-wrap {
        padding: 1rem 1.25rem;
        border-top: 1px solid #1e1e1e;
    }
</style>

<div class="wrap">

    <div class="page-header">
        <p class="page-title">Users</p>
        <span class="total-badge">{{ $users->total() }} total</span>
    </div>

    <div class="card">
        @foreach ($users as $user)
            <a href="{{ route('admin.users.show', $user) }}" class="user-row">
                <div class="user-avatar">{{ substr($user->name, 0, 2) }}</div>
                <div class="user-main">
                    <p class="user-name">{{ $user->name }}</p>
                    <p class="user-email">{{ $user->email }}</p>
                </div>
                <div class="user-meta">
                    <div class="meta-item">
                        <p class="meta-value">{{ $user->vehicles_count }}</p>
                        <p class="meta-label">vehicles</p>
                    </div>
                    <div class="meta-item">
                        <p class="meta-value">{{ $user->maintenance_records_count }}</p>
                        <p class="meta-label">services</p>
                    </div>
                    <p class="joined-text">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
            </a>
        @endforeach

        <div class="pagination-wrap">
            {{ $users->links() }}
        </div>
    </div>

</div>

<script>lucide.createIcons();</script>

</x-app-layout>