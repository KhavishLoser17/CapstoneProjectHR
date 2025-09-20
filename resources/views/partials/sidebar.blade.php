<aside class="sidebar bg-[#87CEEB] w-64 fixed inset-y-0 left-0 border-r border-gray-200 shadow-lg" id="sidebar">
    <div class="flex items-center justify-between h-16 px-6 border-b border-gray-200">
        <div class="flex items-center">
            @if(file_exists(public_path('images/logo.png')))
                {{-- <img src="{{ asset('images/logo.png') }}" alt="HR MANAGEMENT" class="h-8"> --}}
                <h1 class="text-white font-semibold ml-2 text-xl">HR3 MANAGEMENT</h1>
            @else
                <div class="logo-placeholder"></div>
                <span class="ml-2 text-xl font-semibold text-white">HR3 MANAGEMENT</span>
            @endif
        </div>

        <!-- Close Button (Mobile Only) -->
        <button class="text-gray-500 hover:text-gray-600 md:hidden" onclick="toggleSidebar()">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>

    <div class="h-full overflow-y-auto px-4 py-6">
        <ul class="space-y-1">

            <!-- Dashboard -->
            <li class="nav-item active">
                <a href="#" class="flex items-center p-3 text-base font-medium rounded-lg text-white hover:bg-gray-100">
                    <i class="fa-solid fa-gauge-high w-5"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>

            <!-- Attendance -->
            <li class="nav-item">
                <div class="dropdown-container">
                    <button onclick="toggleDropdown('attendance-dropdown')" class="flex items-center justify-between w-full p-3 rounded-lg hover:bg-gray-100">
                        <div class="flex items-center">
                            <i class="fa-solid fa-calendar-check w-5"></i>
                            <span class="ml-3">Attendance</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-300" id="attendance-chevron"></i>
                    </button>
                    <div class="dropdown-enter pl-9 mt-1" id="attendance-dropdown">
                        <ul class="space-y-1">
                            <li><a href="{{route('attendance.scan')}}" class="block p-2 text-sm hover:text-indigo-600 hover:bg-gray-50 rounded-md">Clock In/Out</a></li>
                        </ul>
                    </div>
                </div>
            </li>
            @auth
            @if(auth()->user()->role === 'admin')
            <!-- Shift & Schedule -->
            <li class="nav-item">
                <div class="dropdown-container">
                    <button onclick="toggleDropdown('shift-dropdown')" class="flex items-center justify-between w-full p-3 rounded-lg hover:bg-gray-100">
                        <div class="flex items-center">
                            <i class="fa-solid fa-user-tie w-5"></i>
                            <span class="ml-3">Shift & Schedule</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-300" id="shift-chevron"></i>
                    </button>
                    <div class="dropdown-enter pl-9 mt-1" id="shift-dropdown">
                        <ul class="space-y-1">
                            <li><a href="{{route('schedule')}}" class="block p-2 text-sm hover:text-indigo-600 hover:bg-gray-50 rounded-md">Shift Schedule</a></li>
                        </ul>
                    </div>
                </div>
            </li>

            <!-- Timesheet Management -->
            <li class="nav-item">
                <div class="dropdown-container">
                    <button onclick="toggleDropdown('timesheet-dropdown')" class="flex items-center justify-between w-full p-3 rounded-lg hover:bg-gray-100">
                        <div class="flex items-center">
                            <i class="fa-solid fa-clipboard w-5"></i>
                            <span class="ml-3">Timesheet Management</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-300" id="timesheet-chevron"></i>
                    </button>
                    <div class="dropdown-enter pl-9 mt-1" id="timesheet-dropdown">
                        <ul class="space-y-1">
                             <li><a href="{{route('attendance.index')}}" class="block p-2 text-sm hover:text-indigo-600 hover:bg-gray-50 rounded-md">Timesheets</a></li>
                            <li><a href="{{route('attendance.records')}}" class="block p-2 text-sm hover:text-indigo-600 hover:bg-gray-50 rounded-md">Attendance Records</a></li>
                        </ul>
                    </div>
                </div>
            </li>
            @endif
            @endauth
            <!-- Leave Management -->
            <li class="nav-item">
                <div class="dropdown-container">
                    <button onclick="toggleDropdown('leave-dropdown')" class="flex items-center justify-between w-full p-3 rounded-lg hover:bg-gray-100">
                        <div class="flex items-center">
                            <i class="fa-solid fa-umbrella-beach w-5"></i>
                            <span class="ml-3">Leave Management</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-300" id="leave-chevron"></i>
                    </button>
                    <div class="dropdown-enter pl-9 mt-1" id="leave-dropdown">
                        <ul class="space-y-1">
                            <li><a href="{{route('leave')}}" class="block p-2 text-sm hover:text-indigo-600 hover:bg-gray-50 rounded-md">Apply for Leave</a></li>
                            @auth
                            @if(auth()->user()->role === 'admin')
                            <li><a href="{{route('leave.history')}}" class="block p-2 text-sm hover:text-indigo-600 hover:bg-gray-50 rounded-md">Leave History</a></li>
                            @endif
                            @endauth
                        </ul>
                    </div>
                </div>
            </li>

            <!-- Claims & Reimbursement -->
            <li class="nav-item">
                <div class="dropdown-container">
                    <button onclick="toggleDropdown('claims-dropdown')" class="flex items-center justify-between w-full p-3 rounded-lg hover:bg-gray-100">
                        <div class="flex items-center">
                            <i class="fa-solid fa-hand-holding-dollar w-5"></i>
                            <span class="ml-3">Claims & Reimbursement</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-300" id="claims-chevron"></i>
                    </button>
                    <div class="dropdown-enter pl-9 mt-1" id="claims-dropdown">
                        <ul class="space-y-1">
                            <li><a href="{{route('claims.reimburse')}}" class="block p-2 text-sm hover:text-indigo-600 hover:bg-gray-50 rounded-md">Reimbursement</a></li>
                        </ul>
                    </div>
                </div>
            </li>
        </ul>

        <!-- User Bottom -->
        <div class="absolute bottom-0 left-0 w-full p-6 bg-[#87CEEB] border-t border-gray-200">
            <div class="flex items-center">
                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white font-semibold">U</div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-white">
                        {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                    </p>
                    <p class="text-xs text-white font-bold">
                        {{ strtoupper(auth()->user()->role) }}
                    </p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ml-auto text-grey-800 hover:text-white pl-12">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

<script>
    function toggleDropdown(id) {
        const dropdown = document.getElementById(id);
        const chevron = document.getElementById(id.replace('-dropdown', '-chevron'));

        dropdown.classList.toggle('dropdown-open');

        // Toggle chevron direction
        chevron.classList.toggle('rotate-180');
    }
</script>
