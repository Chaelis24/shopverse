@extends('layouts.layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Products</h1>
        <button type="button" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700" data-bs-toggle="modal"
            data-bs-target="#addModal">
            + Add Product
        </button>
    </div>


    <!-- The Modal -->
    <div class="modal" id="addModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h2 class="modal-title">Add Product</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label>Product Name</label>
                        <input type="text" class="form-control" name="name">
                        <label>Description</label>
                        <textarea type="text" class="form-control" name="description"></textarea>
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <label>Price</label>
                        <input type="number" class="form-control" name="price">
                        <label>Stock</label>
                        <input type="number" class="form-control" name="stock">
                        <label>Image</label>
                        <input type="file" class="form-control" name="image">
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Add New Product</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3">Image</th>
                    <th class="p-3">Description</th>
                    <th class="p-3">Category</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Stocks</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $product->name }}</td>
                        <td class="p-3 text-center">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="w-16 h-16 object-cover rounded shadow-sm mx-auto">
                            @else
                                <span class="text-gray-400">No Image</span>
                            @endif
                        </td>
                        <th class="p-3">{{ $product->description }}</th>
                        <td class="p-3 text-center">{{ $product->category->name ?? '-' }}</td>
                        <td class="p-3 text-center">₱{{ $product->price }}</td>
                        <td class="p-4 text-center">
                            @if ($product->stock <= 5)
                                <span class="text-red-600 font-bold">{{ $product->stock }} (Low Stock!)</span>
                            @else
                                {{ $product->stock }}
                            @endif
                        </td>
                        <td class="p-3 space-x-2">
                            <div class="text-center">
                                <button type="button" class="btn btn-primary btn-sm mb-2" data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $product->id }}">Edit</button>

                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete product?')">
                                        Delete
                                    </button>
                                </form>
                            </div>

                            <div class="modal" id="editModal{{ $product->id }}">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <!-- Modal Header -->
                                        <div class="modal-header">
                                            <h4 class="modal-title">Edit Product</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <!-- Modal body -->
                                        <div class="modal-body">
                                            <form action="{{ route('admin.products.update', $product->id) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-body">
                                                    <div class="form-group mb-3">
                                                        <label>Product Name</label>
                                                        <input type="text" class="form-control" name="name"
                                                            value="{{ old('name', $product->name) }}" required>
                                                    </div>

                                                    <div class="form-group mb-3">
                                                        <label>Description</label>
                                                        <textarea class="form-control" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                                                    </div>

                                                    <div class="form-group mb-3">
                                                        <label for="category_id">Category</label>
                                                        <select name="category_id" id="category_id" class="form-control"
                                                            required>
                                                            <option value="">-- Select Category --</option>
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}"
                                                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group mb-3">
                                                        <label>Price</label>
                                                        <input type="number" step="0.01" class="form-control"
                                                            name="price" value="{{ old('price', $product->price) }}"
                                                            required>
                                                    </div>

                                                    <div class="form-group mb-3">
                                                        <label>Stock</label>
                                                        <input type="number" class="form-control" name="stock"
                                                            value="{{ old('stock', $product->stock) }}" required>
                                                    </div>

                                                    <div class="form-group mb-3">
                                                        <label>Image</label>
                                                        <input type="file" class="form-control" name="image"
                                                            value="{{ old('image', $product->image) }}">
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Update Product</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection
