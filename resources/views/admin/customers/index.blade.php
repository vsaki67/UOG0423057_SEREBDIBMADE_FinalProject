@extends('layouts.DB_sidepanel') 

@section('title', 'SERENDIBMADE - Customers')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">🧑‍💼 Customers</h1>
            <p class="text-gray-500 mt-2">Registered customers</p>
        </div>        
        <!-- Add Customer Button 
        <button id="showAddFormBtn" class="flex items-center gap-2 bg-[#007D7D] text-white px-5 py-2.5 rounded-lg shadow hover:bg-[#006666] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Customer
        </button> -->
    </div>

    <!-- Add Customer Form (hidden by default) 
    <div id="addCustomerForm" class="bg-white shadow rounded-lg p-6 mb-6 hidden">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">
            <i class="fas fa-user-plus mr-3 text-indigo-600"></i> Add New Customer
        </h2>
        <form action="{{ route('admin.customers.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" id="name" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3" required>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3" required>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3" required>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" id="cancelAddFormBtn" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded">Cancel</button>
                <button type="submit" class="text-white font-semibold py-2 px-4 rounded transition duration-300" style="background-color: #007D7D;">Add Customer</button>
            </div>
        </form>
    </div>-->

    <!-- Edit Customer Form (hidden by default) -->
    <div id="editCustomerForm" class="bg-white shadow rounded-lg p-6 mb-6 hidden">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">
            <i class="fas fa-user-edit mr-3 text-yellow-600"></i> Edit Customer
        </h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label for="edit_name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" id="edit_name" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3" required>
                </div>
                <div>
                    <label for="edit_email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="edit_email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3" required>
                </div>
                <div>
                    <label for="edit_password" class="block text-sm font-medium text-gray-700">Password <small>(leave blank to keep current)</small></label>
                    <input type="password" name="password" id="edit_password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" id="cancelEditFormBtn" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded">Cancel</button>
                <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-2 px-4 rounded">Update Customer</button>
            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div id="customersTable" class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orders Count</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($customers as $customer)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $customer->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $customer->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $customer->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $customer->orders_count }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 flex gap-2">
                        <button class="editBtn text-white font-semibold py-1 px-3 rounded transition duration-300" style="background-color: #006699;"
                                onmouseover="this.style.backgroundColor='#004C66'"
                                onmouseout="this.style.backgroundColor='#006699'"
                                data-id="{{ $customer->id }}"
                                data-name="{{ $customer->name }}"
                                data-email="{{ $customer->email }}">
                            Edit
                        </button>
                        <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="deleteBtn bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-3 rounded transition duration-300"
                                    data-id="{{ $customer->id }}"
                                    data-name="{{ $customer->name }}"
                                    data-orders="{{ $customer->orders_count }}">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $customers->links() }}
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-96 text-center relative">
            <h2 id="modalTitle" class="text-xl font-bold mb-4">Delete Customer?</h2>
            <p id="modalMessage" class="mb-6">Are you sure you want to delete this customer? This action cannot be undone.</p>
            <div class="flex justify-center gap-4">
                <button id="cancelDeleteBtn" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="confirmDeleteBtn" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">Delete</button>
                </form>
            </div>
            <button id="closeModalBtn" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 font-bold text-lg">&times;</button>
        </div>
    </div>

</div>

<!-- Inline JS to toggle forms -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Elements
    const showAddBtn = document.getElementById('showAddFormBtn');
    const cancelAddBtn = document.getElementById('cancelAddFormBtn');
    const addForm = document.getElementById('addCustomerForm');

    const editFormContainer = document.getElementById('editCustomerForm');
    const editForm = document.getElementById('editForm');
    const cancelEditBtn = document.getElementById('cancelEditFormBtn');

    const table = document.getElementById('customersTable');
    const editButtons = document.querySelectorAll('.editBtn');

    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalTitle = document.getElementById('modalTitle');
    const modalMessage = document.getElementById('modalMessage');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const deleteButtons = document.querySelectorAll('.deleteBtn');

    // ===== ADD FORM =====
    if (showAddBtn && addForm) {
        showAddBtn.addEventListener('click', () => {
            addForm.classList.remove('hidden');
            table.classList.add('hidden');
            showAddBtn.classList.add('hidden');
            if (editFormContainer) editFormContainer.classList.add('hidden');
        });
    }

    if (cancelAddBtn && addForm) {
        cancelAddBtn.addEventListener('click', () => {
            addForm.classList.add('hidden');
            table.classList.remove('hidden');
            if (showAddBtn) showAddBtn.classList.remove('hidden');
        });
    }

    // ===== EDIT FORM =====
    if (editButtons && editFormContainer && editForm) {
        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const email = btn.dataset.email;

                editForm.action = `/admin/customers/${id}`;
                editForm.querySelector('#edit_name').value = name || '';
                editForm.querySelector('#edit_email').value = email || '';
                editForm.querySelector('#edit_password').value = '';

                editFormContainer.classList.remove('hidden');
                table.classList.add('hidden');
                if (showAddBtn) showAddBtn.classList.add('hidden');
                if (addForm) addForm.classList.add('hidden');
            });
        });
    }

    if (cancelEditBtn && editFormContainer) {
        cancelEditBtn.addEventListener('click', () => {
            editFormContainer.classList.add('hidden');
            table.classList.remove('hidden');
            if (showAddBtn) showAddBtn.classList.remove('hidden');
        });
    }

    // ===== DELETE BUTTONS & MODAL =====
    if (deleteButtons && deleteModal && deleteForm) {
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const orders = parseInt(btn.dataset.orders) || 0;

                deleteForm.action = `/admin/customers/${id}`;

                if (orders > 0) {
                    modalTitle.textContent = 'Cannot Delete Customer';
                    modalMessage.textContent = `${name} has ${orders} order(s). You cannot delete this customer.`;
                    confirmDeleteBtn.style.display = 'none';
                } else {
                    modalTitle.textContent = 'Delete Customer?';
                    modalMessage.textContent = `Are you sure you want to delete ${name}? This action cannot be undone.`;
                    confirmDeleteBtn.style.display = 'inline-block';
                }

                deleteModal.classList.remove('hidden');
            });
        });
    }

    // Close delete modal
    if (cancelDeleteBtn) cancelDeleteBtn.addEventListener('click', () => deleteModal.classList.add('hidden'));
    if (closeModalBtn) closeModalBtn.addEventListener('click', () => deleteModal.classList.add('hidden'));
    if (deleteModal) {
        deleteModal.addEventListener('click', (e) => {
            if (e.target === deleteModal) deleteModal.classList.add('hidden');
        });
    }
});
</script>

@endsection
