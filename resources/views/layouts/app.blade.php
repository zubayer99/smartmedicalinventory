<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Medical Inventory')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    

</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased dark:bg-dark-bg dark:text-dark-text" x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('theme') === 'dark' }" :class="{ 'dark': darkMode }">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto dark:bg-slate-900 dark:border-slate-800">
            <div class="flex items-center justify-between h-16 px-6 border-b border-slate-100 dark:border-slate-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-xl text-primary-600">
                    <i class="fas fa-hospital-alt text-2xl"></i>
                    <span>SMI System</span>
                </a>
                <button @click="sidebarOpen = false" class="text-slate-500 lg:hidden hover:text-slate-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-4rem)] custom-scrollbar">
                
                <div class="mb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">{{ __('Main') }}</p>
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie w-5"></i>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                </div>

                <div class="mb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-6">{{ __('Inventory') }}</p>
                    <a href="{{ route('inventory.index') }}" class="sidebar-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
                        <i class="fas fa-boxes w-5"></i>
                        <span>{{ __('All Items') }}</span>
                    </a>
                    @if(auth()->user()->hasRole(['admin', 'superadmin']))
                    <a href="{{ route('inventory.create') }}" class="sidebar-link {{ request()->routeIs('inventory.create') ? 'active' : '' }}">
                        <i class="fas fa-plus w-5"></i>
                        <span>{{ __('Add New Item') }}</span>
                    </a>
                    @endif
                </div>

                <div class="mb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-6">{{ __('Stock Control') }}</p>
                    <a href="{{ route('stock.add.form') }}" class="sidebar-link {{ request()->routeIs('stock.add*') ? 'active' : '' }}">
                        <i class="fas fa-arrow-circle-down w-5"></i>
                        <span>{{ __('Add Stock') }}</span>
                    </a>
                    <a href="{{ route('stock.consume.form') }}" class="sidebar-link {{ request()->routeIs('stock.consume*') ? 'active' : '' }}">
                        <i class="fas fa-arrow-circle-up w-5"></i>
                        <span>{{ __('Consume Stock') }}</span>
                    </a>
                    <a href="{{ route('stock.transfer.form') }}" class="sidebar-link {{ request()->routeIs('stock.transfer*') ? 'active' : '' }}">
                        <i class="fas fa-exchange-alt w-5"></i>
                        <span>{{ __('Transfer Stock') }}</span>
                    </a>
                    <a href="{{ route('stock.transfers') }}" class="sidebar-link {{ request()->routeIs('stock.transfers') ? 'active' : '' }}">
                        <i class="fas fa-history w-5"></i>
                        <span>{{ __('History') }}</span>
                    </a>
                </div>

                <div class="mb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-6">{{ __('Monitoring') }}</p>
                    <a href="{{ route('alerts.index') }}" class="sidebar-link {{ request()->routeIs('alerts.*') ? 'active' : '' }}">
                        <div class="relative">
                            <i class="fas fa-bell w-5"></i>
                            @if(\App\Models\Alert::unread()->count() > 0)
                                <span class="absolute -top-1 -right-1 flex h-2 w-2">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                                </span>
                            @endif
                        </div>
                        <span>{{ __('Alerts Center') }}</span>
                    </a>
                </div>

                <div class="mb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-6">{{ __('Specialized Modules') }}</p>
                    <a href="{{ route('blood.index') }}" class="sidebar-link {{ request()->routeIs('blood.*') ? 'active' : '' }}">
                        <i class="fas fa-heartbeat w-5"></i>
                        <span>{{ __('Blood Bank') }}</span>
                    </a>
                    <a href="{{ route('departments.index') }}" class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                        <i class="fas fa-building w-5"></i>
                        <span>{{ __('Departments') }}</span>
                    </a>
                    <a href="{{ route('returns.index') }}" class="sidebar-link {{ request()->routeIs('returns.*') ? 'active' : '' }}">
                        <i class="fas fa-undo w-5"></i>
                        <span>{{ __('Return Management') }}</span>
                    </a>
                    <a href="{{ route('crisis.index') }}" class="sidebar-link {{ request()->routeIs('crisis.*') ? 'active' : '' }}">
                        <i class="fas fa-exclamation-triangle w-5 text-red-500"></i>
                        <span class="text-red-600 font-bold">{{ __('Crisis Panel') }}</span>
                    </a>
                    <a href="{{ route('timeline.index') }}" class="sidebar-link {{ request()->routeIs('timeline.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt w-5"></i>
                        <span>{{ __('Inventory Timeline') }}</span>
                    </a>
                    <a href="{{ route('cms.index') }}" class="sidebar-link {{ request()->routeIs('cms.*') ? 'active' : '' }}">
                        <i class="fas fa-file-alt w-5"></i>
                        <span>{{ __('CMS Pages') }}</span>
                    </a>
                    <a href="{{ route('messages.index') }}" class="sidebar-link {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                        <i class="fas fa-comments w-5"></i>
                        <span>{{ __('Internal Chat') }}</span>
                    </a>
                    <a href="{{ route('notices.index') }}" class="sidebar-link {{ request()->routeIs('notices.*') ? 'active' : '' }}">
                        <i class="fas fa-bullhorn w-5"></i>
                        <span>{{ __('Notice Board') }}</span>
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                        <i class="fas fa-truck w-5"></i>
                        <span>{{ __('Suppliers') }}</span>
                    </a>
                    <a href="{{ route('support.help') }}" class="sidebar-link {{ request()->routeIs('support.*') ? 'active' : '' }}">
                        <i class="fas fa-question-circle w-5"></i>
                        <span>{{ __('Help Center') }}</span>
                    </a>

                    <!-- Procurement Section -->
                    <div class="pt-4 pb-2 px-4">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('Procurement') }}</p>
                    </div>
                    <a href="{{ route('procurement.requisitions.index') }}" class="sidebar-link {{ request()->routeIs('procurement.requisitions.*') && !request()->routeIs('procurement.requisitions.manage') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice w-5"></i>
                        <span>{{ __('My Requisitions') }}</span>
                    </a>
                    
                    @if(auth()->user()->hasRole(['admin', 'superadmin']))
                    <a href="{{ route('procurement.requisitions.manage') }}" class="sidebar-link {{ request()->routeIs('procurement.requisitions.manage') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-check w-5"></i>
                        <span>{{ __('Manage Requests') }}</span>
                    </a>
                    <a href="{{ route('procurement.orders.index') }}" class="sidebar-link {{ request()->routeIs('procurement.orders.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart w-5"></i>
                        <span>{{ __('Purchase Orders') }}</span>
                    </a>
                    @endif

                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('settings.index') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="fas fa-cog w-5"></i>
                            <span>{{ __('Settings') }}</span>
                        </a>
                    @endif
                </div>

                @if(auth()->user()->hasRole(['admin', 'superadmin']))
                <div class="mb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-6">{{ __('Admin') }}</p>
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fas fa-users w-5"></i>
                        <span>{{ __('Users') }}</span>
                    </a>
                    <a href="{{ route('export.index') }}" class="sidebar-link {{ request()->routeIs('export.*') ? 'active' : '' }}">
                        <i class="fas fa-file-export w-5"></i>
                        <span>{{ __('Export Data') }}</span>
                    </a>
                </div>
                @endif
            </nav>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Topbar -->
            <header class="h-16 glass z-10 flex items-center justify-between px-6 sticky top-0">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="text-slate-500 lg:hidden hover:text-slate-700">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-xl font-bold text-slate-800 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Language Switcher -->
                    <div class="flex items-center bg-slate-100 dark:bg-slate-800 rounded-lg p-1">
                        <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-1 text-xs font-bold rounded {{ app()->getLocale() === 'en' ? 'bg-white shadow text-primary-600 dark:bg-slate-700 dark:text-white' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300' }}">EN</a>
                        <a href="{{ route('lang.switch', 'bn') }}" class="px-2 py-1 text-xs font-bold rounded {{ app()->getLocale() === 'bn' ? 'bg-white shadow text-primary-600 dark:bg-slate-700 dark:text-white' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300' }}">BN</a>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" class="p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <i class="fas" :class="darkMode ? 'fa-sun' : 'fa-moon'"></i>
                    </button>

                    <!-- Notifications -->
                    <a href="{{ route('alerts.index') }}" class="p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors relative">
                        <i class="fas fa-bell"></i>
                        @if(\App\Models\Alert::unread()->count() > 0)
                            <span class="absolute top-1 right-1 h-2 w-2 rounded-full bg-red-500 border border-white"></span>
                        @endif
                    </a>

                    <!-- Profile Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 hover:bg-slate-100 dark:hover:bg-slate-800 p-1.5 rounded-lg transition-colors">
                            <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-primary-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm shadow-md">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <a href="{{ route('profile.edit') }}" class="block text-sm font-medium text-slate-700 dark:text-slate-200 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                    {{ auth()->user()->name }}
                                </a>
                                <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->role }}</p>
                            </div>
                            <i class="fas fa-chevron-down text-slate-400 text-xs hidden md:block"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-slate-100 dark:border-slate-700 py-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors flex items-center gap-2">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 dark:bg-dark-bg p-6">
                @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-4 p-4 rounded-lg bg-green-50 text-green-700 border border-green-200 flex items-center gap-3 shadow-sm">
                    <i class="fas fa-check-circle text-lg"></i>
                    <div>{{ session('success') }}</div>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 p-4 rounded-lg bg-red-50 text-red-700 border border-red-200 flex items-center gap-3 shadow-sm">
                    <i class="fas fa-exclamation-circle text-lg"></i>
                    <div>{{ session('error') }}</div>
                </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
