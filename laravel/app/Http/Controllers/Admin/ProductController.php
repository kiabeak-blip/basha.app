<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\QualityGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products.index', [
            'products' => Product::with(['category', 'prices'])->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
            'qualityGrades' => QualityGrade::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        DB::transaction(function () use ($data, $request) {
            $product = Product::create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'type' => $data['type'],
                'unit_type' => $data['unit_type'],
                'min_order_qty' => $data['min_order_qty'],
                'qty_increment' => $data['qty_increment'],
                'prep_styles' => $this->parsePrepStyles($data['prep_styles'] ?? null),
                'service_fee' => $data['service_fee'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $this->syncPrices($product, $data['prices'] ?? []);
        });

        return redirect()->route('admin.products.index')->with('status', 'Dish added.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product->load('prices'),
            'categories' => Category::orderBy('name')->get(),
            'qualityGrades' => QualityGrade::orderBy('sort_order')->get(),
            'existingPrices' => $product->prices->mapWithKeys(
                fn ($price) => [($price->quality_grade_id ?? 'none') => $price->price]
            ),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);

        DB::transaction(function () use ($data, $product, $request) {
            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'type' => $data['type'],
                'unit_type' => $data['unit_type'],
                'min_order_qty' => $data['min_order_qty'],
                'qty_increment' => $data['qty_increment'],
                'prep_styles' => $this->parsePrepStyles($data['prep_styles'] ?? null),
                'service_fee' => $data['service_fee'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncPrices($product, $data['prices'] ?? []);
        });

        return redirect()->route('admin.products.index')->with('status', 'Dish updated.');
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists()) {
            return back()->withErrors(['product' => 'This dish has existing orders — deactivate it instead of deleting.']);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Dish removed.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['required', 'in:raw,prepared,menu'],
            'unit_type' => ['required', 'in:kg,piece,plate,bundle'],
            'min_order_qty' => ['required', 'numeric', 'min:0.01'],
            'qty_increment' => ['required', 'numeric', 'min:0.01'],
            'prep_styles' => ['nullable', 'string'],
            'service_fee' => ['nullable', 'numeric', 'min:0'],
            'prices' => ['array'],
            'prices.*' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    private function parsePrepStyles(?string $raw): ?array
    {
        if (! $raw) {
            return null;
        }

        $styles = array_values(array_filter(array_map('trim', explode(',', $raw))));

        return $styles ?: null;
    }

    // Replaces the product's prices wholesale from the submitted grade => price
    // map ('none' key means no quality grade — used by prepared/menu items).
    private function syncPrices(Product $product, array $prices): void
    {
        $product->prices()->delete();

        foreach ($prices as $key => $price) {
            if ($price === null || $price === '') {
                continue;
            }

            $product->prices()->create([
                'quality_grade_id' => $key === 'none' ? null : $key,
                'price' => $price,
            ]);
        }
    }
}
