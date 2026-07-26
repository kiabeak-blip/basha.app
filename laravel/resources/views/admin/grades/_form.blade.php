@php $grade ??= null; @endphp

<div class="form-card">
    <form method="POST" action="{{ $grade ? route('admin.grades.update', $grade) : route('admin.grades.store') }}">
        @csrf
        @if ($grade)
            @method('PUT')
        @endif

        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="e.g. Premium, Regular, Economy" value="{{ old('name', $grade?->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label for="sort_order">Sort order (lower shows first)</label>
        <input type="number" id="sort_order" name="sort_order" min="0" max="255" value="{{ old('sort_order', $grade?->sort_order ?? 0) }}" required>
        @error('sort_order') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn btn-primary">{{ $grade ? 'Save changes' : 'Add grade' }}</button>
        <a href="{{ route('admin.grades.index') }}" class="btn">Cancel</a>
    </form>
</div>
