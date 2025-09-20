@extends('layouts.app')
@section('title', 'Reimburse Claim')
@section('content')
<div class="max-w-full container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Expense Claims</h2>
        <button onclick="openClaimModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i> New Claim
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-gray-500 text-sm">Pending</div>
            <div class="text-2xl font-bold text-yellow-500">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-gray-500 text-sm">Approved</div>
            <div class="text-2xl font-bold text-green-500">{{ $stats['approved'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-gray-500 text-sm">Rejected</div>
            <div class="text-2xl font-bold text-red-500">{{ $stats['rejected'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-gray-500 text-sm">Total</div>
            <div class="text-2xl font-bold text-blue-500">₱{{ number_format($stats['total'], 2) }}</div>
        </div>
    </div>

     <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Filter Claims</h3>
            <button id="toggle-filter" class="text-blue-600 hover:text-blue-800 text-sm flex items-center">
                <i class="fas fa-filter mr-1"></i> Show Filters
            </button>
        </div>

            <form id="filter-form" method="GET" action="{{ route('claims.reimburse') }}">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="status">Status</label>
                    <select name="status" id="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="category">Category</label>
                    <select name="category" id="category" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="">All Categories</option>
                        <option value="Meals & Entertainment" {{ request('category') == 'Meals & Entertainment' ? 'selected' : '' }}>Meals & Entertainment</option>
                        <option value="Transportation" {{ request('category') == 'Transportation' ? 'selected' : '' }}>Transportation</option>
                        <option value="Supplies" {{ request('category') == 'Supplies' ? 'selected' : '' }}>Supplies</option>
                        <option value="Professional Development" {{ request('category') == 'Professional Development' ? 'selected' : '' }}>Professional Development</option>
                        <option value="Travel" {{ request('category') == 'Travel' ? 'selected' : '' }}>Travel</option>
                        <option value="Other" {{ request('category') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="start_date">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="end_date">End Date</label>
                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="employee">Employee</label>
                <select name="employee" id="employee" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">All Employees</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ request('employee') == $employee->id ? 'selected' : '' }}>{{ $employee->full_name }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="flex justify-between items-center">
                <div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-filter mr-2"></i> Apply Filters
                    </button>
                </div>
                <div>
                    <a href="{{ route('claims.reimburse') }}" class="text-gray-600 hover:text-gray-800 px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-times mr-2"></i> Clear Filters
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Claims Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($claims as $claim)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm font-medium">
                                        {{ $claim->user->initials }}
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $claim->user->full_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $claim->user->department }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($claim->date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $claim->description }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $claim->category }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">₱{{ number_format($claim->amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($claim->status == 'approved')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Approved</span>
                            @elseif($claim->status == 'pending')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Rejected</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <button class="text-blue-600 hover:text-blue-900 mr-3 view-receipt"
                                data-id="{{ $claim->id }}"
                                data-description="{{ $claim->description }}"
                                data-date="{{ $claim->date }}"
                                data-amount="{{ $claim->amount }}"
                                data-category="{{ $claim->category }}"
                                data-user="{{ $claim->user->full_name }}"
                                data-receipt="{{ asset('storage/' . $claim->receipt_path) }}">View</button>

                            @if($claim->status == 'rejected')
                                <button class="text-red-600 hover:text-red-900 mr-3 view-reason" data-reason="{{ $claim->rejection_reason }}">Reason</button>
                            @endif

                            @if($claim->status == 'pending' && (auth()->id() == $claim->user_id || auth()->user()->role == 'employee'))
                                <button class="text-green-600 hover:text-green-900 mr-3 edit-claim"
                                    data-id="{{ $claim->id }}"
                                    data-description="{{ $claim->description }}"
                                    data-date="{{ $claim->date }}"
                                    data-amount="{{ $claim->amount }}"
                                    data-category="{{ $claim->category }}">Edit</button>

                                <button class="text-red-600 hover:text-red-900 delete-claim"
                                    data-id="{{ $claim->id }}"
                                    data-description="{{ $claim->description }}">Delete</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Claim Modal -->
<div id="edit-claim-modal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-3/4 lg:w-1/2 max-h-screen overflow-y-auto">
        <div class="px-6 py-4 border-b">
            <h3 class="text-xl font-semibold text-gray-800">Edit Claim</h3>
            <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="edit-claim-form" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="edit-date">Date</label>
                    <input type="date" name="date" id="edit-date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="edit-category">Category</label>
                    <select name="category" id="edit-category" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        <option value="">Select Category</option>
                        <option value="Meals & Entertainment">Meals & Entertainment</option>
                        <option value="Transportation">Transportation</option>
                        <option value="Supplies">Supplies</option>
                        <option value="Professional Development">Professional Development</option>
                        <option value="Travel">Travel</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="edit-description">Description</label>
                <input type="text" name="description" id="edit-description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="edit-amount">Amount (₱)</label>
                <input type="number" step="0.01" min="0" name="amount" id="edit-amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="edit-receipt">Receipt (optional - leave empty to keep current receipt)</label>
                <input type="file" name="receipt" id="edit-receipt" accept="image/*" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <p class="text-gray-600 text-xs mt-1">Upload a new image to replace the current receipt (JPEG, PNG, GIF, SVG, max 2MB)</p>
            </div>

            <div class="flex justify-end">
                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg mr-2 modal-close">Cancel</button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Update Claim</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-1/3">
        <div class="px-6 py-4 border-b">
            <h3 class="text-xl font-semibold text-gray-800">Confirm Deletion</h3>
            <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6">
            <div class="mb-6">
                <p class="text-gray-700">Are you sure you want to delete this claim?</p>
                <p class="text-gray-900 font-medium mt-2" id="delete-claim-description"></p>
                <p class="text-red-600 text-sm mt-2">This action cannot be undone.</p>
            </div>
            <div class="flex justify-end">
                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg mr-2 modal-close">Cancel</button>
                <form id="delete-form" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- New Claim Modal -->
<div id="claim-modal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-3/4 lg:w-1/2 max-h-screen overflow-y-auto">
        <div class="px-6 py-4 border-b">
            <h3 class="text-xl font-semibold text-gray-800">Submit New Claim</h3>
            <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('claims.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="date">Date</label>
                    <input type="date" name="date" id="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="category">Category</label>
                    <select name="category" id="category" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        <option value="">Select Category</option>
                        <option value="Meals & Entertainment">Meals & Entertainment</option>
                        <option value="Transportation">Transportation</option>
                        <option value="Supplies">Supplies</option>
                        <option value="Professional Development">Professional Development</option>
                        <option value="Travel">Travel</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description</label>
                <input type="text" name="description" id="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="amount">Amount (₱)</label>
                <input type="number" step="0.01" min="0" name="amount" id="amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="receipt">Receipt</label>
                <input type="file" name="receipt" id="receipt" accept="image/*" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                <p class="text-gray-600 text-xs mt-1">Upload a clear image of your receipt (JPEG, PNG, GIF, SVG, max 2MB)</p>
            </div>

            <div class="flex justify-end">
                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg mr-2 modal-close">Cancel</button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Submit Claim</button>
            </div>
        </form>
    </div>
</div>

<!-- Receipt Modal -->
<div id="receipt-modal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-3/4 lg:w-1/2 max-h-screen overflow-y-auto relative">

        <!-- Header -->
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Receipt Details</h3>
            <button class="text-gray-500 hover:text-gray-700 modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Content -->
        <div class="p-6 space-y-6">

            <!-- Receipt Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 bg-gray-50 rounded-lg shadow-sm">
                <!-- Left Info -->
                <div>
                    <h4 class="text-xl font-semibold text-gray-800 mb-1" id="receipt-description">---</h4>
                    <p class="text-sm text-gray-600">
                        <span class="font-medium text-gray-700"></span>
                        <span id="receipt-employee">---</span>
                    </p>
                </div>

                <!-- Right Info -->
                <div class="text-right space-y-1">
                    <p class="text-sm text-gray-600">
                        <span class="font-medium text-gray-700"></span>
                        <span id="receipt-date">---</span>
                    </p>
                    <p class="text-sm">
                        <span class="font-medium text-gray-700"></span>
                        <span id="receipt-amount" class="text-green-600 font-bold">---</span>
                    </p>
                    <p class="text-sm text-gray-600">
                        <span class="font-medium text-gray-700"></span>
                        <span id="receipt-category">---</span>
                    </p>
                </div>
            </div>

            <!-- Receipt Image -->
            <div class="border rounded-lg p-4 bg-gray-50 flex justify-center">
                <a id="receipt-link" href="" target="_blank" class="block">
                    <img id="receipt-image" src="" alt="Receipt"
                         class="max-w-full max-h-[500px] object-contain rounded-lg shadow-md hover:scale-105 transition duration-300">
                </a>
            </div>

            <!-- Action Buttons -->
            @auth
            @if(auth()->user()->role === 'admin')
            <div class="flex justify-end space-x-3">
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow" id="approve-btn">Approve</button>
                <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow" id="reject-btn">Reject</button>
            </div>
            @endif
            @endauth
        </div>
    </div>
</div>


<!-- Rejection Reason Modal -->
<div id="reject-modal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-2/3 lg:w-1/3">
        <div class="px-6 py-4 border-b">
            <h3 class="text-xl font-semibold text-gray-800">Rejection Reason</h3>
            <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6">
            <div class="mb-4">
                <h4 class="text-lg font-medium text-gray-800 mb-2">Claim Rejection</h4>
            </div>
            <div class="mb-6">
                <h5 class="text-md font-medium text-gray-800 mb-2">Reason for Rejection:</h5>
                <p class="text-gray-700 bg-red-50 p-4 rounded-lg" id="rejection-reason-text"></p>
            </div>
            <div class="flex justify-end">
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg modal-close">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Reject Reason Input Modal -->
<div id="reject-input-modal" class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-2/3 lg:w-1/3">
        <div class="px-6 py-4 border-b">
            <h3 class="text-xl font-semibold text-gray-800">Reject Claim</h3>
            <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="reject-form" method="POST">
            @csrf
            <div class="p-6">
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="rejection_reason">Reason for Rejection</label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="Please provide a reason for rejecting this claim..."></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg mr-2 modal-close">Cancel</button>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Reject Claim</button>
                </div>
            </div>
            <input type="hidden" name="status" value="rejected">
        </form>
    </div>
</div>

<script>
    // Modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        const claimModal = document.getElementById('claim-modal');
        const editClaimModal = document.getElementById('edit-claim-modal');
        const receiptModal = document.getElementById('receipt-modal');
        const rejectModal = document.getElementById('reject-modal');
        const rejectInputModal = document.getElementById('reject-input-modal');
        const deleteModal = document.getElementById('delete-modal');
        const modalCloses = document.querySelectorAll('.modal-close');
        const viewReceiptButtons = document.querySelectorAll('.view-receipt');
        const viewReasonButtons = document.querySelectorAll('.view-reason');
        const editClaimButtons = document.querySelectorAll('.edit-claim');
        const deleteClaimButtons = document.querySelectorAll('.delete-claim');
        const approveBtn = document.getElementById('approve-btn');
        const rejectBtn = document.getElementById('reject-btn');
        const rejectForm = document.getElementById('reject-form');
        const editClaimForm = document.getElementById('edit-claim-form');
        const deleteForm = document.getElementById('delete-form');

        let currentClaimId = null;

        // Open claim modal
        window.openClaimModal = function() {
            claimModal.classList.remove('hidden');
        }

        // Open receipt modal
        viewReceiptButtons.forEach(button => {
            button.addEventListener('click', () => {
                currentClaimId = button.dataset.id;

                document.getElementById('receipt-description').textContent = button.dataset.description;
                document.getElementById('receipt-employee').textContent = 'Employee: ' + button.dataset.user;
                document.getElementById('receipt-date').textContent = 'Date: ' + new Date(button.dataset.date).toLocaleDateString('en-PH', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                document.getElementById('receipt-amount').textContent = 'Amount: ₱' + parseFloat(button.dataset.amount).toLocaleString('en-PH', { minimumFractionDigits: 2 });
                document.getElementById('receipt-category').textContent = 'Category: ' + button.dataset.category;

                const receiptUrl = button.dataset.receipt;
                document.getElementById('receipt-image').src = receiptUrl;
                document.getElementById('receipt-link').href = receiptUrl;

                receiptModal.classList.remove('hidden');
            });
        });

        // Open edit modal
        editClaimButtons.forEach(button => {
            button.addEventListener('click', () => {
                const claimId = button.dataset.id;
                editClaimForm.action = `/claims/${claimId}`;

                document.getElementById('edit-description').value = button.dataset.description;
                document.getElementById('edit-date').value = button.dataset.date;
                document.getElementById('edit-amount').value = button.dataset.amount;
                document.getElementById('edit-category').value = button.dataset.category;

                editClaimModal.classList.remove('hidden');
            });
        });

        // Open delete modal
        deleteClaimButtons.forEach(button => {
            button.addEventListener('click', () => {
                const claimId = button.dataset.id;
                deleteForm.action = `/claims/${claimId}`;
                document.getElementById('delete-claim-description').textContent = button.dataset.description;
                deleteModal.classList.remove('hidden');
            });
        });

        // Approve button click
        if (approveBtn) {
            approveBtn.addEventListener('click', function() {
                if (currentClaimId) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/claims/${currentClaimId}/status`;
                    form.innerHTML = `
                        @csrf
                        <input type="hidden" name="status" value="approved">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Reject button click
        if (rejectBtn) {
            rejectBtn.addEventListener('click', function() {
                if (currentClaimId) {
                    rejectForm.action = `/claims/${currentClaimId}/status`;
                    receiptModal.classList.add('hidden');
                    rejectInputModal.classList.remove('hidden');
                }
            });
        }

        // Open rejection reason modal (for viewing existing reasons)
        viewReasonButtons.forEach(button => {
            button.addEventListener('click', () => {
                document.getElementById('rejection-reason-text').textContent = button.dataset.reason;
                rejectModal.classList.remove('hidden');
            });
        });

        // Close modals
        modalCloses.forEach(close => {
            close.addEventListener('click', () => {
                claimModal.classList.add('hidden');
                editClaimModal.classList.add('hidden');
                receiptModal.classList.add('hidden');
                rejectModal.classList.add('hidden');
                rejectInputModal.classList.add('hidden');
                deleteModal.classList.add('hidden');
            });
        });

        // Close modal when clicking outside - only for admin users
        window.addEventListener('click', (event) => {

            if (event.target === claimModal) {
                claimModal.classList.add('hidden');
            }
            if (event.target === editClaimModal) {
                editClaimModal.classList.add('hidden');
            }
            if (event.target === receiptModal) {
                receiptModal.classList.add('hidden');
            }
            if (event.target === rejectModal) {
                rejectModal.classList.add('hidden');
            }
            if (event.target === rejectInputModal) {
                rejectInputModal.classList.add('hidden');
            }
            if (event.target === deleteModal) {
                deleteModal.classList.add('hidden');
            }

        });
    });
     document.getElementById('toggle-filter').addEventListener('click', function() {
        const filterForm = document.getElementById('filter-form');
        if (filterForm.classList.contains('hidden')) {
            filterForm.classList.remove('hidden');
            this.innerHTML = '<i class="fas fa-filter mr-1"></i> Hide Filters';
        } else {
            filterForm.classList.add('hidden');
            this.innerHTML = '<i class="fas fa-filter mr-1"></i> Show Filters';
        }
    });

    // Set end date max to today
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('start_date').setAttribute('max', today);
        document.getElementById('end_date').setAttribute('max', today);

        // Validate date range
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');

        startDate.addEventListener('change', function() {
            if (endDate.value && this.value > endDate.value) {
                endDate.value = this.value;
            }
            endDate.setAttribute('min', this.value);
        });

        endDate.addEventListener('change', function() {
            if (startDate.value && this.value < startDate.value) {
                this.value = startDate.value;
            }
        });
    });

</script>
@endsection
