@extends('telecaller.layout.app')

@section('content')
<main class="flex-1 overflow-y-auto p-6 bg-dark-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Dashboard Header -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-dark-800">Dashboard Overview</h2>
                        <p class="text-dark-600 mt-1">Welcome back, San!</p>
                    </div>

                    <!-- Stats Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Total Leads Card -->
                        <div class="stat-card bg-white rounded-xl shadow-soft p-6">
                            <div class="flex items-center">
                                <div class="icon-wrapper rounded-full bg-red-100 p-3">
                                    <i class="fas fa-users text-primary text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-dark-700">Total Leads</h3>
                                    <p class="text-3xl font-bold text-dark-900 mt-1">500</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Converted Leads Card -->
                        <div class="stat-card bg-white rounded-xl shadow-soft p-6">
                            <div class="flex items-center">
                                <div class="icon-wrapper rounded-full bg-green-100 p-3">
                                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-dark-700">Converted Leads</h3>
                                    <p class="text-3xl font-bold text-dark-900 mt-1">300</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
@endsection