@extends('telecaller.layout.app')

@section('content')
 <style>
        
        
        
       
        
        .modal-overlay {
            animation: fadeIn 0.3s ease-out;
        }
        
        .modal-content {
            animation: modalFadeIn 0.3s ease-out;
        }   
    </style>
<main class="flex-1 overflow-y-auto p-6 bg-dark-50 page-content">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Page Header -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-dark-800">Manual Entry</h2>
                        <p class="text-dark-600 mt-1">Add new leads manually</p>
                    </div>

                    <!-- Action Card -->
                    <div class="bg-white rounded-xl shadow-soft p-6 mb-8">
                        <button id="openModal" class="btn-primary bg-primary hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg flex items-center">
                            <i class="fas fa-plus-circle mr-2"></i>Enter Leads
                        </button>
                    </div>

                    <!-- Leads Table -->
                    <div class="bg-white rounded-xl shadow-soft overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-dark-200">
                                <thead class="bg-dark-50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Phone</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Description</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Follow Up</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-dark-200" id="leadsTableBody">
                                    <!-- Table rows will be added dynamically -->
                                    <tr class="table-row">
                                        <td colspan="6" class="px-6 py-4 text-center text-sm text-dark-500" id="emptyState">
                                            No leads added yet. Click "Enter Leads" to add your first lead.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Modal Container -->
    <div id="modal-container"></div>

  <script>
        // Store leads data
        let leads = [];
        
        // Open modal function
        document.getElementById('openModal').addEventListener('click', function() {
            const modal = `
            <div class="fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 modal-overlay p-4">
                <div class="bg-white rounded-xl shadow-soft w-full max-w-md modal-content">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-dark-800">Add New Lead</h3>
                            <button id="closeModal" class="text-dark-400 hover:text-dark-500 rounded-full p-1 hover:bg-dark-100">
                                <i class="fas fa-times text-lg"></i>
                            </button>
                        </div>
                        
                        <form id="leadForm">
                            <div class="mb-4">
                                <label class="block text-dark-700 text-sm font-medium mb-2" for="name">
                                    Name <span class="text-primary">*</span>
                                </label>
                                <input class="form-input shadow appearance-none border rounded-lg w-full py-2 px-3 text-dark-700 leading-tight focus:outline-none focus:shadow-outline" id="name" name="name" type="text" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-dark-700 text-sm font-medium mb-2" for="phone">
                                    Phone Number <span class="text-primary">*</span>
                                </label>
                                <input class="form-input shadow appearance-none border rounded-lg w-full py-2 px-3 text-dark-700 leading-tight focus:outline-none focus:shadow-outline" id="phone" name="phone" type="tel" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-dark-700 text-sm font-medium mb-2" for="email">
                                    Email <span class="text-primary">*</span>
                                </label>
                                <input class="form-input shadow appearance-none border rounded-lg w-full py-2 px-3 text-dark-700 leading-tight focus:outline-none focus:shadow-outline" id="email" name="email" type="email" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-dark-700 text-sm font-medium mb-2" for="description">
                                    Description
                                </label>
                                <textarea class="form-input shadow appearance-none border rounded-lg w-full py-2 px-3 text-dark-700 leading-tight focus:outline-none focus:shadow-outline" id="description" name="description" rows="3"></textarea>
                            </div>
                            
                            <div class="mb-6">
                                <label class="block text-dark-700 text-sm font-medium mb-2" for="followup">
                                    Follow Up Date & Time <span class="text-primary">*</span>
                                </label>
                                <input class="form-input shadow appearance-none border rounded-lg w-full py-2 px-3 text-dark-700 leading-tight focus:outline-none focus:shadow-outline" id="followup" name="followup" type="datetime-local" required>
                            </div>
                            
                            <div class="flex justify-end space-x-3">
                                <button type="button" id="cancelModal" class="bg-dark-200 hover:bg-dark-300 text-dark-800 font-medium py-2 px-4 rounded-lg">
                                    Cancel
                                </button>
                                <button type="submit" class="btn-primary bg-primary hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg">
                                    Save Lead
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            `;
            
            document.getElementById('modal-container').innerHTML = modal;
            
            // Add event listeners for modal buttons
            document.getElementById('closeModal').addEventListener('click', closeModal);
            document.getElementById('cancelModal').addEventListener('click', closeModal);
            
            // Handle form submission
            document.getElementById('leadForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form values
                const name = document.getElementById('name').value;
                const phone = document.getElementById('phone').value;
                const email = document.getElementById('email').value;
                const description = document.getElementById('description').value;
                const followup = document.getElementById('followup').value;
                
                // Format the date for display
                const followupDate = new Date(followup);
                const formattedDate = followupDate.toLocaleString();
                
                // Add to leads array
                leads.push({
                    name,
                    phone,
                    email,
                    description,
                    followup: formattedDate
                });
                
                // Update table
                updateLeadsTable();
                
                // Close modal
                closeModal();
            });
        });
        
        // Close modal function
        function closeModal() {
            document.getElementById('modal-container').innerHTML = '';
        }
        
        // Update leads table function
        function updateLeadsTable() {
            const tableBody = document.getElementById('leadsTableBody');
            const emptyState = document.getElementById('emptyState');
            
            // Clear the table
            tableBody.innerHTML = '';
            
            if (leads.length === 0) {
                // Show empty state
                tableBody.innerHTML = `
                    <tr class="table-row">
                        <td colspan="6" class="px-6 py-4 text-center text-sm text-dark-500" id="emptyState">
                            No leads added yet. Click "Enter Leads" to add your first lead.
                        </td>
                    </tr>
                `;
            } else {
                // Add leads to table
                leads.forEach((lead, index) => {
                    const row = document.createElement('tr');
                    row.className = 'table-row';
                    row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-dark-900">${lead.name}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-dark-500">${lead.phone}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-dark-500">${lead.email}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-dark-500">${lead.description || '-'}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-dark-500">${lead.followup}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <button class="text-primary hover:text-red-700 mr-3 edit-btn" data-index="${index}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-red-500 hover:text-red-700 delete-btn" data-index="${index}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
                
                // Add event listeners for delete buttons
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const index = this.getAttribute('data-index');
                        leads.splice(index, 1);
                        updateLeadsTable();
                    });
                });
            }
        }
        
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            const pageContent = document.querySelector('.page-content');
            if (pageContent) {
                pageContent.style.opacity = '0';
                setTimeout(() => {
                    pageContent.style.opacity = '1';
                }, 10);
            }
            
            // Initialize with empty table
            updateLeadsTable();
        });
    </script>
@endsection