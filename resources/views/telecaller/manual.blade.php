@extends('telecaller.layout.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Manual Entry</h2>
    <p class="text-gray-600">Add new leads manually</p>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <button id="openModal" class="bg-primary hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
        <i class="fas fa-plus mr-2"></i>Enter Leads
    </button>
</div>

@push('scripts')
<script>
    document.getElementById('openModal').addEventListener('click', function() {
        const modal = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Add New Lead</h3>
                        <button id="closeModal" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form action="" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                                Name
                            </label>
                            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" name="name" type="text" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">
                                Phone Number
                            </label>
                            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="phone" name="phone" type="tel" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                                Email
                            </label>
                            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" name="email" type="email" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                                Description
                            </label>
                            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="description" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="followup">
                                Follow Up
                            </label>
                            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="followup" name="followup" type="datetime-local" required>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="button" id="cancelModal" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2">
                                Cancel
                            </button>
                            <button type="submit" class="bg-primary hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Save Lead
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        `;
        
        document.getElementById('modal-container').innerHTML = modal;
        
        document.getElementById('closeModal').addEventListener('click', function() {
            document.getElementById('modal-container').innerHTML = '';
        });
        
        document.getElementById('cancelModal').addEventListener('click', function() {
            document.getElementById('modal-container').innerHTML = '';
        });
    });
</script>
@endpush
@endsection