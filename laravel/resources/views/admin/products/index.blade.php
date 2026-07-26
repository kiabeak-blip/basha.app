@extends('admin.layout')

@section('title', 'Menu')

@section('content')
    <div class="page-head">
        <h2>Menu / dishes</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add dish</a>
    </div>

    @if ($errors->any())
        <div class="flash" style="background:#fef2f2;color:#991b1b;">{{ $errors->first() }}</div>
    @endif

    @if ($products->isEmpty())
        <div class="empty">No dishes yet.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Unit</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    @php
                        $prices = $product->prices->pluck('price');
                        $priceLabel = $prices->isEmpty()
                            ? '—'
                            : ($prices->min() == $prices->max()
                                ? number_format($prices->min(), 0).' birr'
                                : number_format($prices->min(), 0).'–'.number_format($prices->max(), 0).' birr');
                    @endphp
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ ucfirst($product->type) }}</td>
                        <td>{{ $product->unit_type }}</td>
                        <td>{{ $priceLabel }}</td>
                        <td><span class="badge badge-{{ $product->is_active ? 'active' : 'inactive' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="actions">
                            <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline"
                                  onsubmit="return confirm('Remove {{ $product->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
