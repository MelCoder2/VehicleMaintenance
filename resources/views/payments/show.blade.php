<x-app-layout>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
    .wrap { padding: 2rem 1rem; max-width: 500px; margin: 0 auto; }

    .page-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }
    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px; height: 32px;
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

    .alert-info {
        background: rgba(59,130,246,0.08);
        border: 1px solid rgba(96,165,250,0.2);
        color: #60a5fa;
        font-size: 0.8rem;
        padding: 0.65rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.25rem;
    }

    .summary-card {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .summary-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #555; margin-bottom: 0.3rem; }
    .summary-name  { font-size: 0.9rem; font-weight: 700; color: #e5e5e5; }
    .summary-sub   { font-size: 0.72rem; color: #555; margin-top: 0.2rem; }
    .summary-amount {
        font-size: 2rem;
        font-weight: 900;
        color: #4ade80;
        letter-spacing: -0.03em;
        line-height: 1;
        flex-shrink: 0;
    }

    .form-card {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        overflow: hidden;
    }
    .form-body { padding: 1.5rem; }
    .fields-stack { display: flex; flex-direction: column; gap: 1rem; }
    .field { display: flex; flex-direction: column; gap: 0.35rem; }

    label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #666;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
    label .opt { font-weight: 400; color: #3a3a3a; text-transform: none; letter-spacing: 0; }
    label .req { color: #E8500A; }

    input[type="text"], select {
        width: 100%;
        background: #111;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 0.6rem 0.85rem;
        font-size: 0.85rem;
        color: #e0e0e0;
        font-family: inherit;
        transition: border-color 0.15s;
        box-sizing: border-box;
    }
    input:focus, select:focus { outline: none; border-color: #E8500A; }
    select option { background: #1a1a1a; }

    /* Payment method grid — user-only */
    .method-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.5rem;
    }
    .method-option { display: none; }
    .method-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.4rem;
        padding: 0.75rem 0.5rem;
        background: #111;
        border: 1px solid #2a2a2a;
        border-radius: 10px;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
        text-align: center;
        font-size: 0.72rem;
        font-weight: 600;
        color: #555;
    }
    .method-label svg { color: #444; transition: color 0.15s; }
    .method-option:checked + .method-label {
        border-color: #E8500A;
        background: rgba(232,80,10,0.08);
        color: #E8500A;
    }
    .method-option:checked + .method-label svg { color: #E8500A; }

    .field-error { font-size: 0.72rem; color: #f87171; margin-top: 0.1rem; }

    /* Admin confirm block */
    .confirm-block {
        background: rgba(74,222,128,0.05);
        border: 1px solid rgba(74,222,128,0.15);
        border-radius: 10px;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.82rem;
        color: #888;
    }
    .confirm-block i { color: #4ade80; flex-shrink: 0; }

    .form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        border-top: 1px solid #1e1e1e;
    }
    .btn-cancel {
        font-size: 0.8rem; font-weight: 600; color: #555; text-decoration: none;
        padding: 0.55rem 1rem; border-radius: 8px; transition: color 0.15s, background 0.15s;
    }
    .btn-cancel:hover { color: #aaa; background: #1e1e1e; }
    .btn-save {
        display: inline-flex; align-items: center; gap: 0.4rem;
        background-color: #E8500A; color: #fff; font-size: 0.8rem; font-weight: 700;
        padding: 0.55rem 1.1rem; border-radius: 8px; border: none;
        cursor: pointer; font-family: inherit; transition: opacity 0.2s;
    }
    .btn-save:hover { opacity: 0.88; }
</style>

<div class="wrap">

    <div class="page-header">
        <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('vehicles.show', $maintenance->vehicle_id) }}" class="back-btn">
            <i data-lucide="arrow-left" style="width:14px;height:14px;"></i>
        </a>
        <p class="page-title">
            {{ auth()->user()->is_admin ? 'Mark as Paid' : 'Pay Now' }}
        </p>
    </div>

    @if (session('info'))
        <div class="alert-info">{{ session('info') }}</div>
    @endif

    {{-- Summary --}}
    <div class="summary-card">
        <div>
            <p class="summary-label">Service</p>
            <p class="summary-name">{{ $maintenance->serviceType->name }}</p>
            <p class="summary-sub">
                {{ $maintenance->vehicle->display_name }}
                @if(auth()->user()->is_admin)
                    · {{ $maintenance->vehicle->user->name }}
                @endif
                · {{ $maintenance->service_date->format('M d, Y') }}
            </p>
        </div>
        <p class="summary-amount">₱{{ number_format($maintenance->cost, 2) }}</p>
    </div>

    <div class="form-card">
        <form action="{{ route('payments.pay', $maintenance) }}" method="POST">
            @csrf

            @if(auth()->user()->is_admin)
                {{--
                    ADMIN VIEW: No need to pick a payment method.
                    Just confirm and optionally add a reference note.
                    Payment method defaults to 'cash' silently.
                --}}
                <input type="hidden" name="payment_method" value="cash">

                <div class="form-body">
                    <div class="fields-stack">

                        <div class="confirm-block">
                            <i data-lucide="circle-check" style="width:18px;height:18px;"></i>
                            Confirming this will mark the service as paid and record it in the system.
                        </div>

                        <div class="field">
                            <label>Reference / Receipt No. <span class="opt">(optional)</span></label>
                            <input
                                type="text"
                                name="payment_reference"
                                value="{{ old('payment_reference') }}"
                                placeholder="e.g. receipt number, transaction ref"
                            >
                            @error('payment_reference')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="form-footer">
                    <a href="{{ route('admin.dashboard') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-save">
                        <i data-lucide="check" style="width:13px;height:13px;"></i>
                        Mark as Paid
                    </button>
                </div>

            @else
                {{--
                    USER VIEW: Full payment method selection
                    so the user can specify how they paid.
                --}}
                <div class="form-body">
                    <div class="fields-stack">

                        <div class="field">
                            <label>Payment Method <span class="req">*</span></label>
                            <div class="method-grid">
                                @foreach ([
                                    ['value' => 'cash',          'label' => 'Cash',          'icon' => 'banknote'],
                                    ['value' => 'card',          'label' => 'Card',          'icon' => 'credit-card'],
                                    ['value' => 'gcash',         'label' => 'GCash',         'icon' => 'smartphone'],
                                    ['value' => 'maya',          'label' => 'Maya',          'icon' => 'wallet'],
                                    ['value' => 'bank_transfer', 'label' => 'Bank Transfer', 'icon' => 'landmark'],
                                    ['value' => 'other',         'label' => 'Other',         'icon' => 'more-horizontal'],
                                ] as $method)
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        id="method_{{ $method['value'] }}"
                                        value="{{ $method['value'] }}"
                                        class="method-option"
                                        {{ old('payment_method', 'cash') === $method['value'] ? 'checked' : '' }}
                                    >
                                    <label for="method_{{ $method['value'] }}" class="method-label">
                                        <i data-lucide="{{ $method['icon'] }}" style="width:18px;height:18px;"></i>
                                        {{ $method['label'] }}
                                    </label>
                                @endforeach
                            </div>
                            @error('payment_method')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label>Reference / Receipt No. <span class="opt">(optional)</span></label>
                            <input
                                type="text"
                                name="payment_reference"
                                value="{{ old('payment_reference') }}"
                                placeholder="e.g. GCash ref, receipt number"
                            >
                            @error('payment_reference')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="form-footer">
                    <a href="{{ route('vehicles.show', $maintenance->vehicle_id) }}" class="btn-cancel">
                        Skip for now
                    </a>
                    <button type="submit" class="btn-save">
                        <i data-lucide="check" style="width:13px;height:13px;"></i>
                        Confirm Payment
                    </button>
                </div>

            @endif
        </form>
    </div>

</div>

<script>lucide.createIcons();</script>

</x-app-layout>