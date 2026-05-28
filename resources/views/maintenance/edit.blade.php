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
    .fields-stack { display: flex; flex-direction: column; gap: 1rem; }
    .field { display: flex; flex-direction: column; gap: 0.35rem; }
    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #666;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
    label .opt { font-weight: 400; color: #3a3a3a; text-transform: none; letter-spacing: 0; }
    label .req { color: #E8500A; }

    input[type="text"],
    input[type="number"],
    input[type="date"],
    select,
    textarea {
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
    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #E8500A;
    }
    select option { background: #1a1a1a; }
    textarea { resize: none; }

    .section-block {
        background: #111;
        border: 1px solid #2a2a2a;
        border-radius: 10px;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .section-label {
        font-size: 0.68rem;
        font-weight: 700;
        color: #444;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .field-error { font-size: 0.72rem; color: #f87171; margin-top: 0.1rem; }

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
        <a href="{{ route('vehicles.show', $maintenance->vehicle_id) }}" class="back-btn">
            <i data-lucide="arrow-left" style="width:14px;height:14px;"></i>
        </a>
    <p class="page-title">
    <i data-lucide="pencil" style="width:20px;height:20px;display:inline-block;vertical-align:middle;margin-right:8px;color:#E8500A;"></i>
    Edit Service Record
</p>
    </div>

    <div class="form-card">
        <form action="{{ route('maintenance.update', $maintenance) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-body">
                <div class="fields-stack">

                    <div class="field">
                        <label>Service Type <span class="req">*</span></label>
                        <select name="service_type_id">
                            @foreach ($serviceTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('service_type_id', $maintenance->service_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_type_id') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label>Service Date <span class="req">*</span></label>
                            <input type="date" name="service_date"
                                   value="{{ old('service_date', $maintenance->service_date->format('Y-m-d')) }}">
                            @error('service_date') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label>Mileage at Service (km) <span class="req">*</span></label>
                            <input type="number" name="mileage_at_service"
                                   value="{{ old('mileage_at_service', $maintenance->mileage_at_service) }}" min="0">
                            @error('mileage_at_service') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label>Cost (₱)</label>
                            <input type="number" name="cost"
                                   value="{{ old('cost', $maintenance->cost) }}" step="0.01" min="0">
                            @error('cost') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label>Shop / Mechanic <span class="opt">(optional)</span></label>
                            <input type="text" name="shop_name"
                                   value="{{ old('shop_name', $maintenance->shop_name) }}">
                            @error('shop_name') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="section-block">
                        <p class="section-label">Next Service</p>
                        <div class="field-row">
                            <div class="field">
                                <label>Next Date</label>
                                <input type="date" name="next_service_date"
                                       value="{{ old('next_service_date', optional($maintenance->next_service_date)->format('Y-m-d')) }}">
                                @error('next_service_date') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label>Next Mileage (km)</label>
                                <input type="number" name="next_service_mileage"
                                       value="{{ old('next_service_mileage', $maintenance->next_service_mileage) }}" min="0">
                                @error('next_service_mileage') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label>Notes <span class="opt">(optional)</span></label>
                        <textarea name="notes" rows="3">{{ old('notes', $maintenance->notes) }}</textarea>
                        @error('notes') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('vehicles.show', $maintenance->vehicle_id) }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-save">
                    <i data-lucide="check" style="width:13px;height:13px;"></i>
                    Save Changes
                </button>
            </div>
        </form>
    </div>

</div>

<script>lucide.createIcons();</script>

</x-app-layout>