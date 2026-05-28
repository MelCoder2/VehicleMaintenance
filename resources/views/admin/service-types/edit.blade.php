<x-app-layout>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
    .wrap { padding: 2rem 1rem; max-width: 680px; margin: 0 auto; }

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

    .page-title {
        font-size: 1.4rem;
        font-weight: 900;
        color: #fff;
        letter-spacing: -0.02em;
    }

    .card {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        padding: 1.5rem;
    }

    .alert-error {
        background: rgba(248,113,113,0.08);
        border: 1px solid rgba(248,113,113,0.2);
        color: #f87171;
        font-size: 0.8rem;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.25rem;
    }
    .alert-error ul { padding-left: 1rem; }
    .alert-error li { margin-top: 0.2rem; }

    .field { margin-bottom: 1.1rem; }
    .field-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.1rem;
    }

    label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #666;
        margin-bottom: 0.45rem;
    }

    input[type="text"],
    input[type="number"],
    textarea {
        width: 100%;
        background: #1c1c1c;
        border: 1px solid #2e2e2e;
        border-radius: 8px;
        padding: 0.65rem 0.9rem;
        color: #e5e5e5;
        font-family: inherit;
        font-size: 0.85rem;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }
    input:focus, textarea:focus {
        border-color: #E8500A;
        box-shadow: 0 0 0 3px rgba(232,80,10,0.12);
    }
    input::placeholder, textarea::placeholder { color: #3a3a3a; }
    textarea { resize: vertical; }

    .form-actions {
        display: flex;
        gap: 0.75rem;
        padding-top: 0.5rem;
    }
    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: #E8500A;
        color: #fff;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.6rem 1.1rem;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-family: inherit;
        transition: opacity 0.2s;
    }
    .btn-submit:hover { opacity: 0.88; }
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.6rem 1.1rem;
        border-radius: 8px;
        text-decoration: none;
        background: #1e1e1e;
        color: #666;
        border: 1px solid #2a2a2a;
        transition: background 0.2s, color 0.2s;
    }
    .btn-cancel:hover { background: #242424; color: #aaa; }
</style>

<div class="wrap">

    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1.5rem;">
        <a href="{{ route('admin.service-types.index') }}" class="back-btn">
            <i data-lucide="arrow-left" style="width:14px;height:14px;"></i>
        </a>
        <p class="page-title">
            <i data-lucide="wrench" style="width:20px;height:20px;display:inline-block;vertical-align:middle;margin-right:8px;color:#E8500A;"></i>
            Edit Service Type
        </p>
    </div>

    <div class="card">

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.service-types.update', $serviceType) }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label>Service Name</label>
                <input type="text" name="name" value="{{ old('name', $serviceType->name) }}"
                       placeholder="e.g. Oil Change" required>
            </div>

            <div class="field">
                <label>Description</label>
                <textarea name="description" rows="2"
                          placeholder="Optional description">{{ old('description', $serviceType->description) }}</textarea>
            </div>

            <div class="field-grid">
                <div>
                    <label>Interval (days)</label>
                    <input type="number" name="interval_days"
                           value="{{ old('interval_days', $serviceType->interval_days) }}"
                           min="0" placeholder="e.g. 90">
                </div>
                <div>
                    <label>Interval (km)</label>
                    <input type="number" name="interval_miles"
                           value="{{ old('interval_miles', $serviceType->interval_miles) }}"
                           min="0" placeholder="e.g. 5000">
                </div>
            </div>

            <div class="field">
                <label>Price (₱)</label>
                <input type="number" name="price"
                       value="{{ old('price', $serviceType->price) }}"
                       min="0" step="0.01" placeholder="e.g. 500" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i data-lucide="check" style="width:14px;height:14px;"></i>
                    Update
                </button>
                <a href="{{ route('admin.service-types.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>lucide.createIcons();</script>

</x-app-layout>