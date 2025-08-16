@extends('layouts.DB_sidepanel')

@section('title', 'Artisan Products')

@section('content')
<div 
    x-data="{ 
        showAdd: false, 
        showEdit: false, 
        editProduct: {}, 
        showDeleteModal: false,
        productToDelete: null,
        categories: {{ json_encode($categories) }}
    }" 
    class="p-6 space-y-6"
    @open-delete-modal.window="showDeleteModal = true; productToDelete = $event.detail"
>

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight"> My Products</h1>
        </div>
        <button @click="showAdd = true; showEdit = false" class="flex items-center gap-2 bg-[#007D7D] text-white px-5 py-2.5 rounded-lg shadow hover:bg-[#006666] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Product
        </button>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Add Product Form -->
    <div x-show="showAdd" x-transition class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Add New Product</h2>
        <form action="{{ route('artisan.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" name="name" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <input type="number" name="price" step="0.01" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Stock -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                    <input type="number" name="stock" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <!-- Image -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                    <input type="file" name="image" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end gap-3">
                <button type="button" @click="showAdd = false" class="px-4 py-2 border border-[#D1D5DB] text-[#6B7280] rounded-lg hover:bg-[#F3F4F6] transition">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 bg-[#0066A1] text-white rounded-lg shadow hover:bg-[#005580] transition">
                    Save
                </button>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <div x-show="!showAdd && !showEdit" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
        <div class="border rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col h-full group">
            <!-- Product Image -->
            <div class="h-64 bg-gray-50 flex items-center justify-center p-4 relative overflow-hidden">
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" 
                        class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-110">
                @else
                    <div class="text-gray-400 flex flex-col items-center">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="mt-2 text-sm">No Image</span>
                    </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="p-4 flex-grow flex flex-col">
                <h3 class="font-semibold text-gray-800 line-clamp-1">{{ $product->name }}</h3>
                
                <div class="flex justify-between items-center mt-2">
                    <span class="text-sm font-medium text-gray-600">LKR {{ number_format($product->price, 2) }}</span>
                    <span class="text-xs px-2 py-1 rounded-full {{ $product->stock > 5 ? 'bg-teal-100 text-teal-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $product->stock > 5 ? 'In Stock' : 'Low Stock' }}
                    </span>
                </div>
                
                <div class="mt-3 flex justify-between text-sm text-gray-500">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        {{ $product->views ?? 0 }}
                    </span>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        {{ $product->orders_count ?? 0 }}
                    </span>
                </div>
                
                <div class="mt-4 pt-3 border-t border-gray-100 flex justify-end space-x-3">
                    <button 
                        @click="showEdit = true; showAdd = false; editProduct = {{ json_encode($product) }}" 
                        class="text-sm px-3 py-1 rounded-md bg-teal-50 text-teal-600 hover:bg-teal-100 transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </button>
                    <button 
                        @click="$dispatch('open-delete-modal', {{ $product->id }})"
                        class="text-sm px-3 py-1 rounded-md bg-red-50 text-red-600 hover:bg-red-100 transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete
                    </button>
                </div>
            </div>
        </div>
        @empty
        <!-- Empty State -->
        <div class="md:col-span-3 text-center py-12">
            <div class="mx-auto h-24 w-24 text-gray-300">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-700">No products yet</h3>
            <p class="mt-1 text-gray-500">Start by adding your first artisan product</p>
            <div class="mt-6">
                <button @click="showAdd = true"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Add Product
                </button>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="mt-8">
        {{ $products->links('vendor.pagination.tailwind') }}
    </div>
    @endif

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4"style="background-color: rgba(0, 0, 0, 0.5);" @click.away="showDeleteModal = false">
        <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2 rounded-full bg-red-100 text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Confirm Deletion</h3>
            </div>
            <p class="text-gray-600 mb-6">Are you sure you want to delete this product? This action cannot be undone.</p>
            <div class="flex justify-end gap-3">
                <button 
                    @click="showDeleteModal = false" 
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition"
                >
                    Cancel
                </button>
                <form 
                    method="POST"
                    :action="'/artisan/products/' + productToDelete"
                >
                    @csrf
                    @method('DELETE')
                    <button 
                        type="submit" 
                        class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition"
                    >
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Product Form -->
    <div 
        x-show="showEdit" 
        x-transition 
        class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">

        <h2 class="text-xl font-semibold mb-4 text-gray-800">Edit Product</h2>
        <form :action="'/artisan/products/' + editProduct.id" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" name="name" x-model="editProduct.name" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <input type="number" name="price" step="0.01" x-model="editProduct.price" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                    <input type="number" name="stock" x-model="editProduct.stock" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category_id" x-model="editProduct.category_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <template x-for="category in categories" :key="category.id">
                            <option :value="category.id" x-text="category.name"></option>
                        </template>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="3" x-model="editProduct.description" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                    <input type="file" name="image" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <template x-if="editProduct.image_path">
                        <div class="mt-3">
                            <p class="text-sm text-gray-500 mb-1">Current Image:</p>
                            <img :src="'/storage/' + editProduct.image_path" class="w-24 h-24 object-cover rounded-lg border border-gray-200 shadow-sm">
                        </div>
                    </template>
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" class="px-4 py-2 border border-[#D1D5DB] text-[#6B7280] rounded-lg hover:bg-[#F3F4F6] transition" @click="showEdit = false; editProduct = {}">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 bg-[#0066A1] text-white rounded-lg shadow hover:bg-[#005580] transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

@endsection