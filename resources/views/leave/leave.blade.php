@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Content -->
        <main class="lg:w-2/3">
            <!-- Header with Request Button -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Leave Management</h1>
                <button onclick="openLeaveModal()" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i> Request Leave
                </button>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Leave Balance Summary -->
            <section class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">Leave Balance</h2>
                    <a href="{{ route('leave.history') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                        <i class="fas fa-history mr-2"></i> View Usage History
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Annual Leave -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-5 rounded-xl border border-blue-200 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-blue-200 rounded-bl-full"></div>
                        <div class="relative z-10">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-blue-800 font-medium">Annual Leave</h3>
                                <i class="fas fa-umbrella-beach text-blue-600"></i>
                            </div>
                            <p class="text-3xl font-bold text-blue-800">{{ $annualDaysRemaining }} <span class="text-sm font-normal text-blue-600">days</span></p>
                            <div class="w-full bg-blue-200 rounded-full h-2 mt-3">
                                @php
                                    $totalAnnual = $employee->vacation_days_per_year ?? 20;
                                    $annualPercentage = $totalAnnual > 0 ? ($annualDaysUsed / $totalAnnual) * 100 : 0;
                                @endphp
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min($annualPercentage, 100) }}%"></div>
                            </div>
                            <p class="text-xs text-blue-600 mt-1">{{ $annualDaysUsed }} days used this year</p>
                        </div>
                    </div>

                    <!-- Sick Leave -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-5 rounded-xl border border-green-200 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-green-200 rounded-bl-full"></div>
                        <div class="relative z-10">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-green-800 font-medium">Sick Leave</h3>
                                <i class="fas fa-heartbeat text-green-600"></i>
                            </div>
                            <p class="text-3xl font-bold text-green-800">{{ $sickDaysRemaining }} <span class="text-sm font-normal text-green-600">days</span></p>
                            <div class="w-full bg-green-200 rounded-full h-2 mt-3">
                                @php
                                    $totalSick = $employee->sick_days_per_year ?? 10;
                                    $sickPercentage = $totalSick > 0 ? ($sickDaysUsed / $totalSick) * 100 : 0;
                                @endphp
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ min($sickPercentage, 100) }}%"></div>
                            </div>
                            <p class="text-xs text-green-600 mt-1">{{ $sickDaysUsed }} days used this year</p>
                        </div>
                    </div>

                    <!-- Personal Leave -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-5 rounded-xl border border-purple-200 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-purple-200 rounded-bl-full"></div>
                        <div class="relative z-10">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-purple-800 font-medium">Personal Leave</h3>
                                <i class="fas fa-user-clock text-purple-600"></i>
                            </div>
                            <p class="text-3xl font-bold text-purple-800">{{ $personalDaysRemaining }} <span class="text-sm font-normal text-purple-600">days</span></p>
                            <div class="w-full bg-purple-200 rounded-full h-2 mt-3">
                                @php
                                    $totalPersonal = $employee->personal_days ?? 5;
                                    $personalPercentage = $totalPersonal > 0 ? ($personalDaysUsed / $totalPersonal) * 100 : 0;
                                @endphp
                                <div class="bg-purple-600 h-2 rounded-full" style="width: {{ min($personalPercentage, 100) }}%"></div>
                            </div>
                            <p class="text-xs text-purple-600 mt-1">{{ $personalDaysUsed }} days used this year</p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Recent Leave Requests -->
            <section class="max-w-full bg-white rounded-xl shadow-md p-6 border border-gray-100">
                <div class="max-w-full flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">Recent Leave Requests</h2>
                </div>
                
                @if($leaveRequests->count() > 0)
                    <div class="space-y-4">
                        @foreach($leaveRequests as $request)
                            <div class="border-l-4 border-{{ $request->status_color }}-500 pl-4 py-3 bg-{{ $request->status_color }}-50 rounded-r-lg">
                                <div class="flex justify-between items-center">
                                    <h3 class="font-medium text-gray-800">{{ $request->leave_type }}</h3>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-3 py-1 bg-{{ $request->status_color }}-500 text-white text-xs rounded-full capitalize">
                                            {{ $request->status }}
                                        </span>
                                        @if($request->canBeCancelled())
                                            <button onclick="cancelLeave({{ $request->id }})" class="px-2 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                                                Cancel
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600">{{ $request->formatted_date_range }}</p>
                                <p class="text-xs text-gray-500 mt-1">Reason: {{ Str::limit($request->reason, 50) }}</p>
                                @if($request->status === 'rejected' && $request->rejection_reason)
                                    <p class="text-xs text-red-600 mt-1">Rejection reason: {{ $request->rejection_reason }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-500">No leave requests found.</p>
                        <p class="text-sm text-gray-400">Click "Request Leave" to submit your first request.</p>
                    </div>
                @endif
            </section>
        </main>

        <!-- Sidebar -->
        <aside class="lg:w-1/3">             
            <!-- Quick Stats -->
            <section class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-100">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Leave Statistics</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center text-white mr-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Approved Leaves</p>
                                <p class="font-semibold text-gray-800">{{ $approvedLeaves }} Requests</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center text-white mr-3">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Pending Leaves</p>
                                <p class="font-semibold text-gray-800">{{ $pendingLeaves }} Requests</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-red-500 rounded-lg flex items-center justify-center text-white mr-3">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Rejected Leaves</p>
                                <p class="font-semibold text-gray-800">{{ $rejectedLeaves }} Requests</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</div>

<!-- Leave Request Modal -->
<div id="leaveModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-screen overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Request Leave</h3>
                <button onclick="closeLeaveModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <form id="leaveForm" action="{{ route('leave.store') }}" method="POST" class="p-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="employeeName">Employee Name</label>
                    <input type="text" id="employeeName" value="{{ $employee->full_name }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl" readonly>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="employeeId">Employee ID</label>
                    <input type="text" id="employeeId" value="{{ $employee->employee_id }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl" readonly>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="leaveType">Leave Type <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" id="leaveType" name="leaveType" required>
                            <option value="">Select leave type</option>
                            <option value="Annual Leave">Annual Leave</option>
                            <option value="Sick Leave">Sick Leave</option>
                            <option value="Personal Leave">Personal Leave</option>
                            <option value="Maternity/Paternity Leave">Maternity/Paternity Leave</option>
                            <option value="Emergency Leave">Emergency Leave</option>
                        </select>
                    </div>
                </div>
                <div id="balanceInfo" class="hidden">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Available Balance</label>
                    <div class="flex items-center bg-blue-50 px-4 py-3 rounded-xl border border-blue-300">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <span id="balanceText" class="text-blue-800 font-medium"></span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="startDate">Start Date <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="date" id="startDate" name="startDate" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" required>
                        <i class="fas fa-calendar-alt absolute right-4 top-3.5 text-gray-400"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="endDate">End Date <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="date" id="endDate" name="endDate" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" required>
                        <i class="fas fa-calendar-alt absolute right-4 top-3.5 text-gray-400"></i>
                    </div>
                </div>
            </div>

            <div class="mb-6" id="daysInfo" style="display: none;">
                <div class="bg-gray-50 p-4 rounded-xl border">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700 font-medium">Total Days Requested:</span>
                        <span id="totalDays" class="text-lg font-bold text-blue-600">0</span>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2" for="reason">Reason for Leave <span class="text-red-500">*</span></label>
                <textarea id="reason" name="reason" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" placeholder="Please provide a detailed reason for your leave" required></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Contact During Leave</label>
                <div class="flex items-center space-x-6">
                    <label class="flex items-center">
                        <input id="contactYes" type="radio" name="contact" class="w-4 h-4 text-blue-600 focus:ring-blue-600" value="yes">
                        <span class="ml-2 text-gray-700">Available</span>
                    </label>
                    <label class="flex items-center">
                        <input id="contactNo" type="radio" name="contact" class="w-4 h-4 text-blue-600 focus:ring-blue-600" value="no" checked>
                        <span class="ml-2 text-gray-700">Not Available</span>
                    </label>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2" for="handover">Handover Notes (Optional)</label>
                <textarea id="handover" name="handover" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" placeholder="Add any important handover information for colleagues"></textarea>
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeLeaveModal()" class="px-5 py-2.5 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                <button type="submit" id="submitBtn" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition flex items-center">
                    <i class="fas fa-paper-plane mr-2"></i> Submit Request
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Leave balances from backend
    const leaveBalances = {
        'Annual Leave': {{ $annualDaysRemaining }},
        'Sick Leave': {{ $sickDaysRemaining }},
        'Personal Leave': {{ $personalDaysRemaining }}
    };

    // Modal functions
    function openLeaveModal() {
        document.getElementById('leaveModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('startDate').min = today;
        document.getElementById('endDate').min = today;
    }

    function closeLeaveModal() {
        document.getElementById('leaveModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        document.getElementById('leaveForm').reset();
        document.getElementById('balanceInfo').classList.add('hidden');
        document.getElementById('daysInfo').style.display = 'none';
    }

    // Show balance information when leave type is selected
    document.getElementById('leaveType').addEventListener('change', function() {
        const leaveType = this.value;
        const balanceInfo = document.getElementById('balanceInfo');
        const balanceText = document.getElementById('balanceText');
        
        if (leaveBalances.hasOwnProperty(leaveType)) {
            const balance = leaveBalances[leaveType];
            balanceText.textContent = `${balance} days remaining`;
            balanceInfo.classList.remove('hidden');
        } else {
            balanceInfo.classList.add('hidden');
        }
        calculateDays();
    });

    // Calculate days when dates change
    function calculateDays() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        const daysInfo = document.getElementById('daysInfo');
        const totalDaysElement = document.getElementById('totalDays');
        
        if (startDate && endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            
            totalDaysElement.textContent = diffDays;
            daysInfo.style.display = 'block';
            
            // Check if requested days exceed available balance
            const leaveType = document.getElementById('leaveType').value;
            if (leaveBalances.hasOwnProperty(leaveType)) {
                const balance = leaveBalances[leaveType];
                if (diffDays > balance) {
                    totalDaysElement.className = 'text-lg font-bold text-red-600';
                    totalDaysElement.textContent = `${diffDays} (Exceeds balance!)`;
                } else {
                    totalDaysElement.className = 'text-lg font-bold text-blue-600';
                    totalDaysElement.textContent = diffDays;
                }
            }
        } else {
            daysInfo.style.display = 'none';
        }
    }

    // Add event listeners for date changes
    document.getElementById('startDate').addEventListener('change', function() {
        const endDateInput = document.getElementById('endDate');
        endDateInput.min = this.value;
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
        calculateDays();
    });

    document.getElementById('endDate').addEventListener('change', calculateDays);

    // Form submission
    document.getElementById('leaveForm').addEventListener('submit', function(e) {
        // Let the form submit normally - no AJAX needed
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Submitting...';
        submitBtn.disabled = true;
    });

    // Cancel leave request
    function cancelLeave(leaveId) {
        if (!confirm('Are you sure you want to cancel this leave request?')) {
            return;
        }

        fetch(`{{ url('/leave/cancel') }}/${leaveId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Leave request cancelled successfully!');
                location.reload();
            } else {
                alert(data.message || 'There was an error cancelling your request.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('There was an error cancelling your request.');
        });
    }

    // Close modal when clicking outside
    document.getElementById('leaveModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLeaveModal();
        }
    });
</script>
@endsection