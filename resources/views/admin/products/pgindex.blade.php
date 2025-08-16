@extends('layouts.DB_sidepanel')

@section('title', 'SERENDIBMADE - Admin_Product')

@section('content')
<div 
    x-data="{ 
        showAdd: false, 
        showEdit: false, 
        editProduct: {}, 
        artisans: {{ json_encode(App\Models\User::where('role', 'artisan')->get()) }},
        showDeleteModal: false,
        productToDelete: null
    }" 
    class="p-6 space-y-6"
    @open-delete-modal.window="showDeleteModal = true; productToDelete = $event.detail"
>

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">🛍️ Product Management</h1>
            <p class="text-gray-500 mt-2">Currently available products</p>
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
        <form action="{{ route('admin.products.pgstore') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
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
                        @foreach(\App\Models\Category::all() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Artisan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Artisan</label>
                    <select name="artisan_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach(App\Models\User::where('role', 'artisan')->get() as $artisan)
                            <option value="{{ $artisan->id }}">{{ $artisan->name }}</option>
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

    <!-- Products Table -->
    <div x-show="!showAdd && !showEdit" class="overflow-x-auto">
        <table class="w-full text-sm border border-gray-200 shadow-sm rounded-lg overflow-hidden">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="p-3 text-left font-semibold text-gray-600">Image</th>
                    <th class="p-3 text-left font-semibold text-gray-600">Name</th>
                    <th class="p-3 text-left font-semibold text-gray-600">Price</th>
                    <th class="p-3 text-left font-semibold text-gray-600">Stock</th>
                    <th class="p-3 text-left font-semibold text-gray-600">Category</th>
                    <th class="p-3 text-left font-semibold text-gray-600">Artisan</th>
                    <th class="p-3 text-left font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-3">
                        @if($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" class="w-14 h-14 object-cover rounded-lg shadow-sm">
                        @else
                            <div class="w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </td>
                    <td class="p-3 font-medium text-gray-800">{{ $product->name }}</td>
                    <td class="p-3 text-gray-700">Rs.{{ number_format($product->price, 2) }}</td>
                    <td class="p-3 text-gray-700">{{ $product->stock }}</td>
                    <td class="p-3 text-gray-700">{{ $product->category->name ?? 'N/A' }}</td>
                    <td class="p-3 text-gray-700">{{ $product->artisan->name ?? 'N/A' }}</td>
                    <td class="p-3 flex items-center gap-3">
                        <button 
                            @click="showEdit = true; showAdd = false; editProduct = {{ json_encode($product) }}" 
                            class="editBtn text-white font-semibold py-1 px-3 rounded transition duration-300" 
                            style="background-color: #006699;"
                            onmouseover="this.style.backgroundColor='#004C66'" 
                            onmouseout="this.style.backgroundColor='#006699'">
                            Edit
                        </button>
                        <button 
                            @click="$dispatch('open-delete-modal', {{ $product->id }})"
                            class="deleteBtn bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-3 rounded transition duration-300">
                            Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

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
                    :action="'/admin/products/' + productToDelete"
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
        <form x-bind:action="'{{ route('admin.products.pgupdate', $product->id) }}/' + editProduct.id" method="POST" enctype="multipart/form-data" class="space-y-4">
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
                        @foreach(\App\Models\Category::all() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Artisan</label>
                    <select name="artisan_id" x-model="editProduct.artisan_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <template x-for="artisan in artisans" :key="artisan.id">
                            <option :value="artisan.id" x-text="artisan.name"></option>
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