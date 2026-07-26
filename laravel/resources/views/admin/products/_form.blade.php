@php
    $product ??= null;
    $existingPrices ??= collect();
@endphp

<div class="form-card" style="max-width: 640px;">
    <form method="POST" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product)
            @method('PUT')
        @endif

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product?->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <div class="row">
            <div>
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="type">Type</label>
                <select id="type" name="type" required>
                    @foreach (['raw' => 'Raw (butcher, weighed)', 'prepared' => 'Prepared (kitchen)', 'menu' => 'Menu item'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $product?->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div>
                <label for="unit_type">Unit</label>
                <select id="unit_type" name="unit_type" required>
                    @foreach (['kg', 'piece', 'plate', 'bundle'] as $unit)
                        <option value="{{ $unit }}" @selected(old('unit_type', $product?->unit_type) === $unit)>{{ $unit }}</option>
                    @endforeach
                </select>
                @error('unit_type') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="service_fee">Service fee (flat, optional)</label>
                <input type="number" id="service_fee" name="service_fee" step="0.01" min="0" value="{{ old('service_fee', $product?->service_fee) }}">
                @error('service_fee') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div>
                <label for="min_order_qty">Min order qty</label>
                <input type="number" id="min_order_qty" name="min_order_qty" step="0.01" min="0.01" value="{{ old('min_order_qty', $product?->min_order_qty ?? 1) }}" required>
                @error('min_order_qty') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="qty_increment">Qty step</label>
                <input type="number" id="qty_increment" name="qty_increment" step="0.01" min="0.01" value="{{ old('qty_increment', $product?->qty_increment ?? 1) }}" required>
                @error('qty_increment') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <label for="prep_styles">Prep styles (comma-separated — prepared items only)</label>
        <input type="text" id="prep_styles" name="prep_styles" placeholder="Grill, Stew, Kurt"
               value="{{ old('prep_styles', $product?->prep_styles ? implode(', ', $product->prep_styles) : '') }}">
        @error('prep_styles') <div class="error">{{ $message }}</div> @enderror

        <div class="checkbox-row">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true))>
            <label for="is_active" style="margin:0;">Active (visible on the server menu)</label>
        </div>

        <label>Prices</label>
        <div class="price-grid">
            <div class="grade-name">No grade / flat price</div>
            <input type="number" step="0.01" min="0" name="prices[none]"
                   value="{{ old('prices.none', $existingPrices->get('none')) }}">

            @foreach ($qualityGrades as $grade)
                <div class="grade-name">{{ $grade->name }}</div>
                <input type="number" step="0.01" min="0" name="prices[{{ $grade->id }}]"
                       value="{{ old('prices.'.$grade->id, $existingPrices->get($grade->id)) }}">
            @endforeach
        </div>
        <p style="font-size:12px;color:#888;margin-top:-8px;">
            Leave a price blank if this dish isn't offered at that grade. Raw items usually price per grade;
            prepared/menu items usually just use "No grade".
        </p>

        <button type="submit" class="btn btn-primary" style="margin-top:8px;">{{ $product ? 'Save changes' : 'Add dish' }}</button>
        <a href="{{ route('admin.products.index') }}" class="btn">Cancel</a>
    </form>
</div>
