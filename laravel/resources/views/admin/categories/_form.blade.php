@php $category ??= null; @endphp

<div class="form-card">
    <form method="POST" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category)
            @method('PUT')
        @endif

        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="e.g. Beef, Menu" value="{{ old('name', $category?->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label for="slug">Slug (optional — auto-generated from name)</label>
        <input type="text" id="slug" name="slug" placeholder="e.g. beef" value="{{ old('slug', $category?->slug) }}">
        @error('slug') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn btn-primary">{{ $category ? 'Save changes' : 'Add category' }}</button>
        <a href="{{ route('admin.categories.index') }}" class="btn">Cancel</a>
    </form>
</div>
