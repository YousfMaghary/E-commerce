@extends('layout.admin')
@section('content')
<div class="py-3">
    <form action="{{ url('products/update/' . $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <label class="form-label">اسم المنتج</label>
        <input type="text" class="form-control mb-3" name="name" value="{{ $product->name }}">

        <label class="form-label">الكمية</label>
        <input type="number" class="form-control mb-3" name="quantity" value="{{ $product->quantity }}">

        <label class="form-label">السعر</label>
        <input type="number" step="0.01" class="form-control mb-3" name="price" value="{{ $product->price }}">

        <label class="form-label">الوصف</label>
        <textarea class="form-control mb-3" name="description" rows="3">{{ $product->description }}</textarea>

        <label class="form-label">اختر الصنف</label>
        <select class="form-select mb-3" name="category">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($category->id == $product->category_id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <input type="file" name="image" class="form-control mb-3" accept="image/*">
        <button type="submit" class="btn btn-info">احفظ</button>
    </form>
</div>
@endsection
