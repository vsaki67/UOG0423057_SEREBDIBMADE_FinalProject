@extends('layouts.DB_sidepanel')

@section('title', 'Manage Artisans')

@section('content')
    <!-- Main Artisans List View -->
    <div id="artisansListView" class="p-8 rounded-xl">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 tracking-tight">🛠️ Artisan Management</h1>
                <p class="text-gray-500 mt-2">Registered artisans and their details</p>
            </div>
            <button id="addArtisanBtn" class="flex items-center gap-2 bg-[#007D7D] text-white px-5 py-2.5 rounded-lg shadow hover:bg-[#006666] transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add New Artisan
            </button>
        </div>

        <!-- Artisans Table -->
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full divide-y divide-gray-200" id="artisansTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Artisan Form View -->
    <div id="artisanFormView" class="hidden p-8 bg-gray-50 rounded-xl">
        <!-- Form Header -->
        <div class="flex justify-between items-center mb-8 pb-4 border-b border-gray-200">
            <div>
                <h2 class="text-3xl font-bold text-gray-800" id="formTitle">
                    <i class="fas fa-user-plus mr-3 text-indigo-600"></i> Add New Artisan
                </h2>
                <p class="text-gray-500 mt-2" id="formSubtitle">Fill in the information below to add a new artisan</p>
            </div>
            <button 
                id="backToListBtn"
                class="px-6 py-3 bg-gray-600 text-white rounded-xl hover:bg-gray-700 transition-all duration-300 flex items-center shadow hover:shadow-md"
            >
                <i class="fas fa-arrow-left mr-2"></i> Back to List
            </button>
        </div>

        <!-- Form Content -->
        <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100 max-w-3xl mx-auto">
            <form id="artisanForm">
                @csrf
                <input type="hidden" id="artisanId">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Name Field -->
                    <div class="form-group md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-user mr-2 text-indigo-500"></i>Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" required
                            class="w-full px-5 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400 transition-all duration-300 bg-gray-50 focus:bg-white placeholder-gray-400">
                        <span class="text-red-500 text-xs mt-2 block" id="nameError"></span>
                    </div>
                    
                    <!-- Email Field -->
                    <div class="form-group md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-envelope mr-2 text-indigo-500"></i>Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" required
                            class="w-full px-5 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400 transition-all duration-300 bg-gray-50 focus:bg-white placeholder-gray-400">
                        <span class="text-red-500 text-xs mt-2 block" id="emailError"></span>
                    </div>
                    
                    <!-- Password Field -->
                    <div class="form-group" id="passwordField">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-lock mr-2 text-indigo-500"></i>Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password"
                                class="w-full px-5 py-3 pr-12 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400 transition-all duration-300 bg-gray-50 focus:bg-white placeholder-gray-400">
                            <button type="button" id="togglePassword" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-indigo-600 transition-colors duration-300">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <span class="text-red-500 text-xs mt-2 block" id="passwordError"></span>
                    </div>
                    
                    <!-- Confirm Password Field -->
                    <div class="form-group" id="confirmPasswordField">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-lock mr-2 text-indigo-500"></i>Confirm Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="w-full px-5 py-3 pr-12 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400 transition-all duration-300 bg-gray-50 focus:bg-white placeholder-gray-400">
                            <button type="button" id="toggleConfirmPassword" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-indigo-600 transition-colors duration-300">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <span class="text-red-500 text-xs mt-2 block" id="passwordConfirmationError"></span>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 mt-10 pt-6 border-t border-gray-200">
                    <button type="button" id="cancelFormBtn"
                        class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all duration-300 font-medium shadow-sm hover:shadow-md">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <button type="button" id="saveArtisanBtn"
                        class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-300 transition-all duration-300 font-medium shadow-lg hover:shadow-xl">
                        <i class="fas fa-save mr-2"></i><span id="saveButtonText">Save Artisan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-30">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
            <div class="flex items-start">
                
                <div class="ml-4">
                    <h3 class="text-xl font-bold text-gray-900">Confirm Deletion</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Are you sure you want to delete this artisan? This action cannot be undone and will permanently remove all associated data.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button id="confirmDeleteBtn" class="flex items-center px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
                    <i class="fas fa-trash-alt mr-2"></i> Delete
                </button>
                <button id="cancelDeleteBtn" class="flex items-center px-6 py-3 bg-white border rounded-xl text-gray-700 hover:bg-gray-50 transition">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 z-60 hidden bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-xl p-8 flex flex-col items-center shadow-2xl">
            <div class="animate-spin rounded-full h-16 w-16 border-t-2 border-b-2 border-indigo-600 mb-4"></div>
            <p class="text-gray-700 font-medium text-lg">Processing your request...</p>
        </div>
    </div>

@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            const table = $('#artisansTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.artisans.index') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { 
                        data: 'created_at', 
                        name: 'created_at',
                        render: data => new Date(data).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
                    },
                    { 
                        data: 'action', 
                        name: 'action', 
                        orderable: false, 
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <div class="flex gap-2">
                                    <button class="edit-btn text-white font-semibold py-1 px-3 rounded transition duration-300"
                                            style="background-color: #006699;"
                                            onmouseover="this.style.backgroundColor='#004C66'"
                                            onmouseout="this.style.backgroundColor='#006699'"
                                            data-id="${row.id}">
                                        Edit
                                    </button>
                                    <button class="delete-btn text-white font-semibold py-1 px-3 rounded transition duration-300"
                                            style="background-color: #DC2626;"
                                            onmouseover="this.style.backgroundColor='#B91C1C'"
                                            onmouseout="this.style.backgroundColor='#DC2626'"
                                            data-id="${row.id}">
                                        Delete
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                responsive: true,
                pageLength: 10,
                language: {
                    emptyTable: "<div class='p-8 text-center text-gray-500'><i class='fas fa-user-slash fa-3x mb-4 text-gray-300'></i><p class='text-lg'>No artisans found</p></div>",
                    info: "Showing _START_ to _END_ of _TOTAL_ artisans",
                    lengthMenu: "Show _MENU_ artisans",
                    search: "_INPUT_",
                    searchPlaceholder: "Search artisans...",
                    zeroRecords: "<div class='p-8 text-center text-gray-500'><i class='fas fa-search fa-3x mb-4 text-gray-300'></i><p class='text-lg'>No matching artisans found</p></div>"
                },
                initComplete: function() {
                    // Style search input and length menu
                    $('.dataTables_filter input').addClass('px-4 py-2 border border-gray-300 rounded-lg w-full max-w-xs focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400');
                    $('.dataTables_length select').addClass('px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400');

                    // Style pagination
                    $('.dataTables_paginate .paginate_button').addClass('px-3 py-1 mx-1 rounded-lg transition-colors duration-300');
                    $('.dataTables_paginate .paginate_button.current').addClass('bg-indigo-600 text-white');
                    $('.dataTables_paginate .paginate_button:not(.current)').addClass('text-gray-700 hover:bg-gray-100');
                },
                drawCallback: function() {
                    // Add hover effect to rows
                    $('#artisansTable tbody tr').hover(
                        function() { $(this).css('background-color', 'rgba(79, 70, 229, 0.03)'); },
                        function() { $(this).css('background-color', ''); }
                    );
                }
            });

            // Show Add Artisan Form
            $('#addArtisanBtn').click(function() {
                $('#artisansListView').hide();
                $('#artisanFormView').removeClass('hidden');
                $('#formTitle').text('Add New Artisan');
                $('#formSubtitle').text('Fill in the information below to add a new artisan');
                $('#saveButtonText').text('Save Artisan');
                $('#artisanForm')[0].reset();
                $('#artisanId').val('');
                $('#passwordField, #confirmPasswordField').show();
            });

            // Back to list
            $('#backToListBtn, #cancelFormBtn').click(function() {
                $('#artisanFormView').addClass('hidden');
                $('#artisansListView').show();
            });

            // Save Artisan (Add or Update)
            $('#saveArtisanBtn').click(function() {
                const id = $('#artisanId').val();
                const url = id ? `/admin/artisans/${id}` : "{{ route('admin.artisans.store') }}";
                const method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: method,
                    data: $('#artisanForm').serialize(),
                    success: function(res) {
                        alert(res.message);
                        $('#artisanFormView').addClass('hidden');
                        $('#artisansListView').show();
                        table.ajax.reload();
                    },
                    error: function(err) {
                        const errors = err.responseJSON.errors;
                        $('#nameError').text(errors?.name ? errors.name[0] : '');
                        $('#emailError').text(errors?.email ? errors.email[0] : '');
                        $('#passwordError').text(errors?.password ? errors.password[0] : '');
                        $('#passwordConfirmationError').text(errors?.password_confirmation ? errors.password_confirmation[0] : '');
                    }
                });
            });

            // Edit Artisan
            $('#artisansTable tbody').on('click', '.edit-btn', function() {
                const id = $(this).data('id');
                $.get(`/admin/artisans/${id}/edit`, function(data) {
                    $('#artisanId').val(data.id);
                    $('#name').val(data.name);
                    $('#email').val(data.email);
                    $('#passwordField, #confirmPasswordField').hide();
                    $('#formTitle').text('Edit Artisan');
                    $('#formSubtitle').text('Update the artisan details below');
                    $('#saveButtonText').text('Update Artisan');
                    $('#artisansListView').hide();
                    $('#artisanFormView').removeClass('hidden');
                });
            });

            // Delete Artisan
            $('#artisansTable tbody').on('click', '.delete-btn', function() {
                const id = $(this).data('id');
                $('#deleteModal').removeClass('hidden');
                $('#confirmDeleteBtn').data('id', id);
            });

            // Cancel Delete
            $('#cancelDeleteBtn').click(function() {
                $('#deleteModal').addClass('hidden');
            });

            // Confirm Delete
            $('#confirmDeleteBtn').click(function() {
                const id = $(this).data('id');
                $.ajax({
                    url: `/admin/artisans/${id}`,
                    type: 'DELETE',
                    data: {_token: $('input[name="_token"]').val()},
                    success: function(res) {
                        alert(res.message);
                        $('#deleteModal').addClass('hidden');
                        table.ajax.reload();
                    }
                });
            });

            // Toggle Password Visibility
            $('#togglePassword').click(function() {
                const input = $('#password');
                const type = input.attr('type') === 'password' ? 'text' : 'password';
                input.attr('type', type);
                $(this).find('i').toggleClass('fa-eye fa-eye-slash');
            });

            $('#toggleConfirmPassword').click(function() {
                const input = $('#password_confirmation');
                const type = input.attr('type') === 'password' ? 'text' : 'password';
                input.attr('type', type);
                $(this).find('i').toggleClass('fa-eye fa-eye-slash');
            });
        });
    </script>
@endsection