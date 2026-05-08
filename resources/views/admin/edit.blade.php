@extends('layouts.main')

@section('content')
<div class="container py-5">
    <div class="card shadow p-4">
        <h3>Edit Item: {{ $item->name }}</h3>
        <form action="{{ route('admin.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Category</label>
                <select name="category_id" class="form-select">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Item Name</label>
                <input type="text" name="name" class="form-control" value="{{ $item->name }}" minlength="5" maxlength="80" required>
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number" name="price" class="form-control" value="{{ $item->price }}" required>
            </div>

            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" value="{{ $item->quantity }}" required>
            </div>

            <div class="mb-3">
                <label>Change Image (Optional)</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Update Item</button>
            <a href="{{ route('admin.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection