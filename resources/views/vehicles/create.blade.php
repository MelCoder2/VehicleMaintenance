<x-app-layout>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
    .wrap { padding: 2rem 1rem; max-width: 680px; margin: 0 auto; }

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

    .form-card {
        background: #161616;
        border: 1px solid #242424;
        border-radius: 14px;
        overflow: hidden;
    }
    .form-body { padding: 1.5rem; }

    .field { display: flex; flex-direction: column; gap: 0.35rem; }
    .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .fields-stack { display: flex; flex-direction: column; gap: 1rem; }

    label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #666;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
    label .opt {
        font-weight: 400;
        color: #3a3a3a;
        text-transform: none;
        letter-spacing: 0;
    }
    label .req { color: #E8500A; }

    input[type="text"],
    input[type="number"] {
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
    input:focus {
        outline: none;
        border-color: #E8500A;
    }
    input::placeholder { color: #333; }

    .field-error {
        font-size: 0.72rem;
        color: #f87171;
        margin-top: 0.1rem;
    }

    .form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        border-top: 1px solid #1e1e1e;
    }
    .btn-cancel {
        font-size: 0.8rem;
        font-weight: 600;
        color: #555;
        text-decoration: none;
        padding: 0.55rem 1rem;
        border-radius: 8px;
        transition: color 0.15s, background 0.15s;
    }
    .btn-cancel:hover { color: #aaa; background: #1e1e1e; }
    .btn-save {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: #E8500A;
        color: #fff;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 0.55rem 1.1rem;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-family: inherit;
        transition: opacity 0.2s;
    }
    .btn-save:hover { opacity: 0.88; }
</style>

<div class="wrap">

    <div class="page-header">
        <a href="{{ route('dashboard') }}" class="back-btn">
            <i data-lucide="arrow-left" style="width:14px;height:14px;"></i>
        </a>
        <p class="page-title">
            <i data-lucide="car" style="width:20px;height:20px;display:inline-block;vertical-align:middle;margin-right:8px;color:#E8500A;"></i>
            Add Vehicle
        </p>
    </div>

    <div class="form-card">
        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf

            <div class="form-body">
                <div class="fields-stack">

                    <div class="field">
                        <label>Nickname <span class="opt">(optional)</span></label>
                        <input type="text" name="nickname" value="{{ old('nickname') }}"
                               placeholder="e.g. Family Van, Work Truck">
                        @error('nickname') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label>Make <span class="req">*</span></label>
                            <input type="text" name="make" value="{{ old('make') }}"
                                   placeholder="e.g. Toyota">
                            @error('make') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label>Model <span class="req">*</span></label>
                            <input type="text" name="model" value="{{ old('model') }}"
                                   placeholder="e.g. Fortuner">
                            @error('model') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label>Year <span class="req">*</span></label>
                            <input type="number" name="year" value="{{ old('year') }}"
                                   placeholder="e.g. 2020" min="1900" max="{{ date('Y') + 1 }}">
                            @error('year') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label>Color <span class="opt">(optional)</span></label>
                            <input type="text" name="color" value="{{ old('color') }}"
                                   placeholder="e.g. Pearl White">
                            @error('color') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label>Plate Number <span class="opt">(optional)</span></label>
                            <input type="text" name="plate_number" value="{{ old('plate_number') }}"
                                   placeholder="e.g. ABC 1234">
                            @error('plate_number') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label>Mileage (km) <span class="req">*</span></label>
                            <input type="number" name="current_mileage" value="{{ old('current_mileage', 0) }}"
                                   min="0">
                            @error('current_mileage') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('dashboard') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-save">
                    <i data-lucide="plus" style="width:13px;height:13px;"></i>
                    Add Vehicle
                </button>
            </div>
        </form>
    </div>

</div>

<script>lucide.createIcons();</script>

</x-app-layout>