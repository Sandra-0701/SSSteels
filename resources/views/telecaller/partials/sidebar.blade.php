<aside class="w-64 bg-white shadow-medium z-10 flex-shrink-0">
    <div class="flex items-center justify-center h-16 px-4 bg-primary">
        <h1 class="text-white text-xl font-bold">Telecaller System</h1>
    </div>
    <nav class="mt-6 px-4 space-y-1">
        <a href="{{route('telecaller.home')}}" 
           class="sidebar-item flex items-center px-4 py-2.5 rounded-lg 
           {{ request()->routeIs('telecaller.home') ? 'bg-primary text-white' : 'text-dark-700' }}">
            <i class="fas fa-home mr-3 {{ request()->routeIs('telecaller.home') ? 'text-white' : 'text-primary' }}"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="{{route('telecaller.followup')}}" 
           class="sidebar-item flex items-center px-4 py-2.5 rounded-lg 
           {{ request()->routeIs('telecaller.followup') ? 'bg-primary text-white' : 'text-dark-700' }}">
            <i class="fas fa-phone-alt mr-3 {{ request()->routeIs('telecaller.followup') ? 'text-white' : 'text-dark-500' }}"></i>
            <span class="font-medium">Follow Up</span>
        </a>

        <a href="{{route('telecaller.manual')}}" 
           class="sidebar-item flex items-center px-4 py-2.5 rounded-lg 
           {{ request()->routeIs('telecaller.manual') ? 'bg-primary text-white' : 'text-dark-700' }}">
            <i class="fas fa-users mr-3 {{ request()->routeIs('telecaller.manual') ? 'text-white' : 'text-dark-500' }}"></i>
            <span class="font-medium">Manual</span>
        </a>

        <a href="#" 
           class="sidebar-item flex items-center px-4 py-2.5 rounded-lg 
           {{ request()->routeIs('telecaller.reports') ? 'bg-primary text-white' : 'text-dark-700' }}">
            <i class="fas fa-chart-bar mr-3 {{ request()->routeIs('telecaller.reports') ? 'text-white' : 'text-dark-500' }}"></i>
            <span class="font-medium">Reports</span>
        </a>
    </nav>
</aside>
