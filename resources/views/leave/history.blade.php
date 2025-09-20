@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Leave History</h1>
            <p class="text-gray-600">{{ $employee->full_name }} - {{ $employee->employee_id }}</p>
        </div>
        <a href="{{ route('leave') }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Back to Leave Management
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        @if($leaveRequests->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leave Type</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reason</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($leaveRequests as $request)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @switch($request->leave_type)
                                            @case('Annual Leave')
                                                <i class="fas fa-umbrella-beach text-blue-500 mr-2"></i>
                                                @break
                                            @case('Sick Leave')
                                                <i class="fas fa-heartbeat text-green-500 mr-2"></i>
                                                @break
                                            @case('Personal Leave')
                                                <i class="fas fa-user-clock text-purple-500 mr-2"></i>
                                                @break
                                            @default
                                                <i class="fas fa-calendar text-gray-500 mr-2"></i>
                                        @endswitch
                                        <span class="text-sm font-medium text-gray-900">{{ $request->leave_type }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div>
                                        <div>{{ $request->start_date->format('M j, Y') }}</div>
                                        <div class="text-gray-500">to {{ $request->end_date->format('M j, Y') }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $request->days }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @switch($request->status)
                                            @case('approved')
                                                bg-green-100 text-green-800
                                                @break
                                            @case('rejected')
                                                bg-red-100 text-red-800
                                                @break
                                            @case('cancelled')
                                                bg-gray-100 text-gray-800
                                                @break
                                            @default
                                                bg-yellow-100 text-yellow-800
                                        @endswitch
                                    ">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="max-w-xs">
                                        <p class="truncate" title="{{ $request->reason }}">{{ Str::limit($request->reason, 50) }}</p>
                                        @if($request->status === 'rejected' && $request->rejection_reason)
                                            <p class="text-xs text-red-600 mt-1">Rejected: {{ Str::limit($request->rejection_reason, 50) }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $request->created_at->format('M j, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <!-- Show approve/reject buttons only for admin/secretary roles -->
                                    @if(in_array(Auth::user()->role, ['admin', 'secretary']) && $request->status == 'pending')
                                        <div class="flex space-x-2">
                                            <button onclick="approveLeave({{ $request->id }})" class="text-green-600 hover:text-green-900 px-2 py-1 rounded bg-green-50 hover:bg-green-100 transition">
                                                Approve
                                            </button>
                                            <button onclick="rejectLeave({{ $request->id }})" class="text-red-600 hover:text-red-900 px-2 py-1 rounded bg-red-50 hover:bg-red-100 transition">
                                                Reject
                                            </button>
                                        </div>
                                    @elseif($request->status == 'approved')
                                        <span class="text-green-600 font-semibold">Approved</span>
                                    @elseif($request->status == 'rejected')
                                        <span class="text-red-600 font-semibold">Rejected</span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                    
                                    <!-- Show cancel button for the employee who owns the request -->
                                    @if($request->employee_id == $employee->id && $request->canBeCancelled())
                                        <button onclick="cancelLeave({{ $request->id }})" class="text-red-600 hover:text-red-900 ml-2">
                                            Cancel
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $leaveRequests->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-calendar-times text-gray-400 text-6xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Leave History</h3>
                <p class="text-gray-500 mb-6">You haven't submitted any leave requests yet.</p>
                <a href="{{ route('leave') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i> Request Your First Leave
                </a>
            </div>
        @endif
    </div>
</div>

<script>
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

    function approveLeave(leaveId) {
        if (confirm('Are you sure you want to approve this leave request?')) {
            fetch(`{{ url('/leave') }}/${leaveId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('Leave request approved successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while approving the leave request.');
            });
        }
    }

    function rejectLeave(leaveId) {
        const reason = prompt('Please provide a reason for rejection:');
        
        if (reason === null) {
            return; // User cancelled
        }
        
        if (reason.trim() === '') {
            alert('Please provide a reason for rejection.');
            return;
        }
        
        fetch(`{{ url('/leave') }}/${leaveId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ reason: reason })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert('Leave request rejected successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while rejecting the leave request.');
        });
    }
</script>
@endsection