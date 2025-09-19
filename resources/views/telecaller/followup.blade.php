@extends('telecaller.layout.app')

@section('content')

<main class="flex-1 overflow-y-auto p-6 bg-dark-50 page-content">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-dark-800">Followups</h2>
            <p class="text-dark-600 mt-1">Manage your follow-up activities</p>
        </div>

        <!-- Followups Table -->
        <div class="bg-white rounded-xl shadow-soft overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-dark-200">
                    <thead class="bg-dark-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Company Name</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">Followups</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-dark-500 uppercase tracking-wider">New</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-dark-200">
                        <tr class="table-row">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-dark-900">John Smith</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-dark-500">ABC Corporation</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-dark-500">3</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="status-badge px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    New
                                </span>
                            </td>
                        </tr>
                        <tr class="table-row">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-dark-900">Sarah Johnson</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-dark-500">XYZ Enterprises</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-dark-500">1</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <!-- Not new, so no badge -->
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

@endsection