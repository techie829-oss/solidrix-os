<header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30 transition-all">
    <div class="flex items-center min-w-0 gap-3">
        <!-- Toggle button for all screen sizes (Mobile drawer / Desktop toggle) -->
        <button
            class="text-slate-500 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50 rounded-xl p-2 hover:bg-slate-100 transition-colors shrink-0"
            onclick="toggleSidebar()"
            title="Toggle Navigation Sidebar">
            <span class="material-symbols-outlined text-[22px] leading-none block">menu</span>
        </button>

        <!-- Divider -->
        <div class="hidden sm:block h-5 w-px bg-slate-200"></div>

        <!-- Breadcrumb & Workspace Context Pills -->
        <div class="flex items-center gap-2">
            @php
                $isSuperAdmin = auth()->check() && auth()->user()->hasRole(\App\Core\Constants\RoleConstants::SADMIN);
                $tenant = function_exists('saas_tenant') ? saas_tenant() : null;
                $seg1 = request()->segment(1);
                $seg2 = request()->segment(2);
            @endphp

            @if($isSuperAdmin && !$tenant)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/70 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-pulse"></span>
                    SaaS Platform
                </span>
            @elseif($tenant)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 shadow-2xs">
                    <span class="material-symbols-outlined text-[15px] text-slate-500">apartment</span>
                    <span>{{ $tenant->name }}</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                    <span class="material-symbols-outlined text-[15px] text-slate-500">hub</span>
                    <span>HRMS</span>
                </span>
            @endif

            @if($seg1)
                <span class="text-slate-300 text-xs hidden sm:inline">/</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100 hidden sm:inline-flex capitalize">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                    {{ str_replace(['-', '_'], ' ', $seg1) }}
                </span>
            @endif

            @if($seg2)
                <span class="text-slate-300 text-xs hidden md:inline">/</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-50 text-slate-600 border border-slate-200 hidden md:inline-flex capitalize">
                    {{ str_replace(['-', '_'], ' ', $seg2) }}
                </span>
            @endif
        </div>
    </div>

    <!-- Center Search Bar Pill (Linear / Stripe style) -->
    <div class="hidden lg:flex items-center flex-1 max-w-md mx-6">
        <div class="relative w-full">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <span class="material-symbols-outlined text-[18px]">search</span>
            </div>
            <input type="text" placeholder="Search employees, records, jobs..." readonly
                class="block w-full pl-9 pr-12 py-1.5 text-xs text-slate-700 bg-slate-50 hover:bg-slate-100/90 border border-slate-200/90 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all cursor-pointer">
            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                <kbd class="text-[10px] font-semibold text-slate-400 bg-white border border-slate-200 rounded-md px-1.5 py-0.5 shadow-2xs">⌘K</kbd>
            </div>
        </div>
    </div>

    <!-- Right Side: User Profile & Quick Actions -->
    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <!-- User Profile Dropdown -->
        <div class="relative">
            <button id="userMenuButton"
                class="flex items-center gap-2.5 p-1.5 text-sm text-slate-700 hover:bg-slate-100 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50">
                
                <div class="hidden sm:block text-right">
                    <div class="text-xs font-bold text-slate-900 leading-tight">
                        {{ auth()->user()->name ?? 'User' }}
                    </div>
                    <div class="text-[11px] text-slate-500 leading-tight">
                        {{ auth()->user()->email ?? '' }}
                    </div>
                </div>

                <!-- User Avatar -->
                <div class="relative">
                    <div class="w-9 h-9 bg-indigo-50 border border-indigo-100 rounded-full flex items-center justify-center shadow-xs">
                        <span class="text-indigo-700 font-bold text-sm">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </span>
                    </div>
                    <!-- Online indicator -->
                    <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-500 border-2 border-white rounded-full"></div>
                </div>

                <!-- Dropdown Arrow -->
                <span class="material-symbols-outlined text-[18px] text-slate-400">expand_more</span>
            </button>

            <!-- Dropdown Menu -->
            <div id="userDropdown"
                class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50 hidden transition-all">
                
                <!-- User Info Header (Mobile mainly) -->
                <div class="px-4 py-3 border-b border-slate-100 sm:hidden">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-indigo-50 rounded-full flex items-center justify-center shadow-sm">
                            <span class="text-indigo-700 font-semibold text-sm">
                                {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                            </span>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ auth()->user()->name ?? 'User' }}</div>
                            <div class="text-xs text-slate-500">{{ auth()->user()->email ?? '' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Menu Items -->
                <div class="py-1">
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                        <span class="material-symbols-outlined text-[18px] mr-3 text-slate-400">person</span>
                        {{ __('Profile Settings') }}
                    </a>

                    <div class="border-t border-slate-100 my-1"></div>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                            <span class="material-symbols-outlined text-[18px] mr-3 text-red-400">logout</span>
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
