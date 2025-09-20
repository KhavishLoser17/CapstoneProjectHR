@extends('layouts.app')
@section('content')
<style>
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 1px;
        background: #e5e7eb;
    }

    .calendar-day {
        background: white;
        min-height: 120px;
        position: relative;
        transition: all 0.2s ease;
    }

    .calendar-day:hover {
        background: #f9fafb;
    }

    .calendar-day.other-month {
        background: #f8fafc;
        opacity: 0.6;
    }

    .calendar-day.selected {
        background: #eff6ff;
        border: 2px solid #3b82f6;
    }

    .shift-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin: 1px;
        display: inline-block;
    }

    .shift-morning { background: #3b82f6; }
    .shift-afternoon { background: #f59e0b; }
    .shift-evening { background: #ec4899; }
    .shift-night { background: #6b7280; }

    .shift-block {
        background: rgba(59, 130, 246, 0.1);
        border-left: 3px solid #3b82f6;
        padding: 2px 6px;
        margin: 2px 0;
        border-radius: 3px;
        font-size: 10px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .shift-block.morning { background: rgba(59, 130, 246, 0.1); border-left-color: #3b82f6; }
    .shift-block.afternoon { background: rgba(245, 158, 11, 0.1); border-left-color: #f59e0b; }
    .shift-block.evening { background: rgba(236, 72, 153, 0.1); border-left-color: #ec4899; }
    .shift-block.night { background: rgba(107, 114, 128, 0.1); border-left-color: #6b7280; }

    .shift-block:hover {
        opacity: 0.8;
        transform: translateY(-1px);
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
    }

    .modal.active {
        display: flex;
        animation: fadeIn 0.2s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .filter-badge {
        background: #f3f4f6;
        color: #374151;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-badge.active {
        background: #3b82f6;
        color: white;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 6px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
    }

    .loading-spinner {
        border: 2px solid #f3f4f6;
        border-top: 2px solid #3b82f6;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        display: none;
    }

    .alert.success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .alert.error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }
</style>

<!-- Header -->
<header class="bg-white shadow-sm border-b">
    <div class="max-w-full mx-auto px-6 py-6">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Shift Calendar Manager</h1>
                <p class="text-gray-600 mt-1">Manage employee schedules with calendar view</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button onclick="openModal('shiftModal')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition shadow-sm">
                    <span class="inline-block mr-2">⏰</span>Create Shift
                </button>
                <button onclick="exportSchedule()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition shadow-sm">
                    <span class="inline-block mr-2">📊</span>Export
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Alert Messages -->
<div class="max-w-full mx-auto px-6">
    <div class="alert success" id="successAlert">
        <span id="successMessage"></span>
    </div>
    <div class="alert error" id="errorAlert">
        <span id="errorMessage"></span>
    </div>
</div>

<main class="max-w-full mx-auto px-6 py-6">
    <!-- Controls -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
            <!-- Calendar Navigation -->
            <div class="flex items-center gap-4">
                <button onclick="changeMonth(-1)" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition border">
                    <span>←</span> Previous
                </button>
                <h2 class="text-2xl font-semibold text-gray-900 min-w-48 text-center" id="currentMonth">March 2024</h2>
                <button onclick="changeMonth(1)" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition border">
                    Next <span>→</span>
                </button>
            </div>

            <!-- View Filters -->
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-medium text-gray-700 mr-2">View:</span>
                <div class="filter-badge active" onclick="setView('month')" id="monthView">Month</div>
                <div class="filter-badge" onclick="setView('week')" id="weekView">This Week</div>
                <div class="filter-badge" onclick="setView('today')" id="todayView">Today</div>
            </div>
        </div>

        <!-- Department Filter -->
        <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t">
            <span class="text-sm font-medium text-gray-700 mr-2">Department:</span>
            <div class="filter-badge active" onclick="filterDepartment('all')" id="filterAll">All</div>
            <div class="filter-badge" onclick="filterDepartment('Operations')" id="filterOperations">Operations</div>
            <div class="filter-badge" onclick="filterDepartment('Customer Service')" id="filterCustomerService">Customer Service</div>
            <div class="filter-badge" onclick="filterDepartment('Management')" id="filterManagement">Management</div>
            <div class="filter-badge" onclick="filterDepartment('Sales')" id="filterSales">Sales</div>
            <div class="filter-badge" onclick="filterDepartment('HR')" id="filterHR">HR</div>
            <div class="filter-badge" onclick="filterDepartment('IT')" id="filterIT">IT</div>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4 pt-4 border-t">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                <div class="text-2xl font-bold text-blue-700" id="totalEmployees">-</div>
                <div class="text-sm text-blue-600">Total Employees</div>
            </div>
            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                <div class="text-2xl font-bold text-green-700" id="totalShifts">-</div>
                <div class="text-sm text-green-600">Shifts Scheduled</div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                <div class="text-2xl font-bold text-purple-700" id="coveragePercent">-</div>
                <div class="text-sm text-purple-600">Schedule Coverage</div>
            </div>
        </div>
    </div>

    <!-- Calendar -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
        <!-- Calendar Header -->
        <div class="calendar-grid bg-gray-50 border-b">
            <div class="p-4 text-center font-semibold text-gray-700 border-r">Sunday</div>
            <div class="p-4 text-center font-semibold text-gray-700 border-r">Monday</div>
            <div class="p-4 text-center font-semibold text-gray-700 border-r">Tuesday</div>
            <div class="p-4 text-center font-semibold text-gray-700 border-r">Wednesday</div>
            <div class="p-4 text-center font-semibold text-gray-700 border-r">Thursday</div>
            <div class="p-4 text-center font-semibold text-gray-700 border-r">Friday</div>
            <div class="p-4 text-center font-semibold text-gray-700">Saturday</div>
        </div>

        <!-- Calendar Body -->
        <div class="calendar-grid" id="calendarGrid">
            <!-- Loading indicator -->
            <div class="col-span-7 flex justify-center items-center py-20" id="loadingIndicator">
                <div class="loading-spinner"></div>
                <span class="ml-2 text-gray-600">Loading calendar...</span>
            </div>
        </div>
    </div>
</main>

<!-- Shift Modal -->
<div class="modal" id="shiftModal">
    <div class="flex items-center justify-center w-full h-full p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-6" id="shiftModalTitle">Create New Shift</h3>
            <form onsubmit="submitShift(event)" id="shiftForm">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Employee</label>
                        <select id="shiftEmployee" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                            <option value="">Select Employee</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                        <input type="date" id="shiftDate" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Shift Type</label>
                        <select id="shiftType" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                            <option value="morning">Morning (6AM-2PM)</option>
                            <option value="afternoon">Afternoon (2PM-10PM)</option>
                            <option value="evening">Evening (6PM-2AM)</option>
                            <option value="night">Night (10PM-6AM)</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                            <input type="time" id="shiftStart" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                            <input type="time" id="shiftEnd" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                        <textarea id="shiftNotes" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" rows="3" placeholder="Any additional notes..."></textarea>
                    </div>
                    <div id="editOnlyFields" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="shiftStatus" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="scheduled">Scheduled</option>
                            <option value="completed">Completed</option>
                            <option value="missed">Missed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 mt-8">
                    <button type="button" onclick="closeModal('shiftModal')" class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="button" onclick="deleteShift()" class="px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition" id="deleteShiftBtn" style="display: none;">
                        Delete
                    </button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition" id="submitShiftBtn">
                        Create Shift
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
// Global variables
let employees = [];
let shifts = [];
let currentDate = new Date();
let currentView = 'month';
let currentFilter = 'all';
let selectedDate = null;
let editingShiftId = null;
let isLoading = false;

// CSRF Token setup for AJAX requests
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// API endpoints
const API_ENDPOINTS = {
    calendar: '/schedule/calendar-data',
    shifts: '/schedule/shifts',
    export: '/schedule/export'
};

// Initialize the application
async function init() {
    await loadCalendarData();

    // Set default shift date to today
    document.getElementById('shiftDate').valueAsDate = new Date();

    // Auto-fill shift times based on type
    document.getElementById('shiftType').addEventListener('change', function() {
        const type = this.value;
        const startInput = document.getElementById('shiftStart');
        const endInput = document.getElementById('shiftEnd');

        const times = {
            morning: { start: '06:00', end: '14:00' },
            afternoon: { start: '14:00', end: '22:00' },
            evening: { start: '18:00', end: '02:00' },
            night: { start: '22:00', end: '06:00' }
        };

        if (times[type]) {
            startInput.value = times[type].start;
            endInput.value = times[type].end;
        }
    });
}

// Load calendar data from backend
async function loadCalendarData() {
    if (isLoading) return;

    isLoading = true;
    showLoading(true);

    try {
        const response = await fetch(`${API_ENDPOINTS.calendar}?year=${currentDate.getFullYear()}&month=${currentDate.getMonth() + 1}&department=${currentFilter}`, {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Failed to load calendar data');
        }

        const data = await response.json();

        employees = data.employees;
        shifts = data.shifts;

        updateEmployeeSelect();
        updateStats(data.stats);
        renderCalendar();

    } catch (error) {
        showError('Failed to load calendar data: ' + error.message);
    } finally {
        isLoading = false;
        showLoading(false);
    }
}

// Show/hide loading indicator
function showLoading(show) {
    const loadingIndicator = document.getElementById('loadingIndicator');
    const calendarGrid = document.getElementById('calendarGrid');

    if (show) {
        loadingIndicator.style.display = 'flex';
        // Hide calendar content except loading
        const calendarCells = calendarGrid.querySelectorAll('.calendar-day');
        calendarCells.forEach(cell => cell.style.display = 'none');
    } else {
        loadingIndicator.style.display = 'none';
        const calendarCells = calendarGrid.querySelectorAll('.calendar-day');
        calendarCells.forEach(cell => cell.style.display = 'block');
    }
}

// Calendar rendering
function renderCalendar() {
    const grid = document.getElementById('calendarGrid');

    // Clear existing calendar days but keep loading indicator
    const existingDays = grid.querySelectorAll('.calendar-day');
    existingDays.forEach(day => day.remove());

    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();

    // Update month header
    document.getElementById('currentMonth').textContent = new Date(year, month).toLocaleDateString('en-US', {
        month: 'long',
        year: 'numeric'
    });

    // Get first day of month and number of days
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const daysInPrevMonth = new Date(year, month, 0).getDate();

    // Calculate total cells needed (6 weeks)
    const totalCells = 42;

    for (let i = 0; i < totalCells; i++) {
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day p-2 cursor-pointer';

        let day, dateString, isCurrentMonth = true;

        if (i < firstDay) {
            // Previous month days
            day = daysInPrevMonth - firstDay + i + 1;
            dateString = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            isCurrentMonth = false;
        } else if (i >= firstDay + daysInMonth) {
            // Next month days
            day = i - firstDay - daysInMonth + 1;
            dateString = `${year}-${String(month + 2).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            isCurrentMonth = false;
        } else {
            // Current month days
            day = i - firstDay + 1;
            dateString = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        }

        if (!isCurrentMonth) {
            dayElement.classList.add('other-month');
        }

        // Day number
        const dayNumber = document.createElement('div');
        dayNumber.className = 'font-semibold text-sm mb-1 text-gray-700';
        dayNumber.textContent = day;
        dayElement.appendChild(dayNumber);

        // Add shifts for this day
        const dayShifts = getShiftsForDate(dateString);
        dayShifts.forEach(shift => {
            if (shouldShowShift(shift)) {
                const shiftElement = document.createElement('div');
                shiftElement.className = `shift-block ${shift.type}`;
                shiftElement.innerHTML = `
                    <div class="text-2xl font-bold truncate">${shift.employeeName.split(' ')[0]}</div>
                    <div class="text-2xl opacity-75">${shift.start}</div>
                `;
                shiftElement.onclick = (e) => {
                    e.stopPropagation();
                    editShift(shift.id);
                };
                dayElement.appendChild(shiftElement);
            }
        });

        // Click handler for day
        dayElement.onclick = () => selectDate(dateString, dayElement);
        dayElement.dataset.date = dateString;

        grid.appendChild(dayElement);
    }

    applyViewFilter();
}

function getShiftsForDate(dateString) {
    return shifts.filter(shift => shift.date === dateString);
}

function shouldShowShift(shift) {
    if (currentFilter === 'all') return true;
    return shift.department === currentFilter;
}

function selectDate(dateString, element) {
    // Remove previous selection
    document.querySelectorAll('.calendar-day.selected').forEach(el => {
        el.classList.remove('selected');
    });

    // Add selection to clicked day
    element.classList.add('selected');
    selectedDate = dateString;

    // Open shift modal with pre-filled date
    document.getElementById('shiftDate').value = dateString;
    resetShiftModal();
    openModal('shiftModal');
}

// View and filter functions
function setView(view) {
    currentView = view;

    // Update active view button
    document.querySelectorAll('.filter-badge').forEach(badge => {
        if (badge.id.includes('View')) {
            badge.classList.remove('active');
        }
    });
    document.getElementById(view + 'View').classList.add('active');

    applyViewFilter();
}

function applyViewFilter() {
    const today = new Date();
    const currentWeekStart = new Date(today);
    currentWeekStart.setDate(today.getDate() - today.getDay());

    document.querySelectorAll('.calendar-day').forEach(day => {
        if (!day.dataset.date) return;

        const dayDate = new Date(day.dataset.date);
        let shouldShow = true;

        switch (currentView) {
            case 'week':
                const weekEnd = new Date(currentWeekStart);
                weekEnd.setDate(currentWeekStart.getDate() + 6);
                shouldShow = dayDate >= currentWeekStart && dayDate <= weekEnd;
                break;
            case 'today':
                shouldShow = dayDate.toDateString() === today.toDateString();
                break;
            case 'month':
            default:
                shouldShow = true;
                break;
        }

        day.style.display = shouldShow ? 'block' : 'none';
    });
}

async function filterDepartment(department) {
    currentFilter = department;

    // Update active filter button
    document.querySelectorAll('.filter-badge').forEach(badge => {
        if (badge.id.includes('filter')) {
            badge.classList.remove('active');
        }
    });

    const filterElementId = 'filter' + department.charAt(0).toUpperCase() + department.slice(1).replace(/\s+/g, '');
    const filterElement = document.getElementById(filterElementId);
    if (filterElement) {
        filterElement.classList.add('active');
    }

    await loadCalendarData();
}

// Navigation
async function changeMonth(direction) {
    currentDate.setMonth(currentDate.getMonth() + direction);
    await loadCalendarData();
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
    document.body.style.overflow = '';

    if (modalId === 'shiftModal') {
        resetShiftModal();
    }
}

function resetShiftModal() {
    editingShiftId = null;

    // Reset form
    document.getElementById('shiftForm').reset();
    document.getElementById('shiftNotes').value = '';

    // Reset modal title and buttons
    document.getElementById('shiftModalTitle').textContent = 'Create New Shift';
    document.getElementById('submitShiftBtn').textContent = 'Create Shift';
    document.getElementById('deleteShiftBtn').style.display = 'none';
    document.getElementById('editOnlyFields').style.display = 'none';
}

// Employee management
function updateEmployeeSelect() {
    const select = document.getElementById('shiftEmployee');
    select.innerHTML = '<option value="">Select Employee</option>';

    employees.forEach(emp => {
        const option = document.createElement('option');
        option.value = emp.id;
        option.textContent = `${emp.name} (${emp.department})`;
        select.appendChild(option);
    });
}

// Shift management
async function submitShift(event) {
    event.preventDefault();

    const formData = {
        user_id: parseInt(document.getElementById('shiftEmployee').value),
        shift_date: document.getElementById('shiftDate').value,
        shift_type: document.getElementById('shiftType').value,
        start_time: document.getElementById('shiftStart').value,
        end_time: document.getElementById('shiftEnd').value,
        notes: document.getElementById('shiftNotes').value,
    };

    if (editingShiftId) {
        formData.status = document.getElementById('shiftStatus').value;
    }

    try {
        const url = editingShiftId ?
            `${API_ENDPOINTS.shifts}/${editingShiftId}` :
            API_ENDPOINTS.shifts;

        const method = editingShiftId ? 'PUT' : 'POST';

        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (result.success) {
            showSuccess(result.message);
            closeModal('shiftModal');
            await loadCalendarData();
        } else {
            if (result.errors) {
                const errorMessages = Object.values(result.errors).flat().join(', ');
                showError(errorMessages);
            } else {
                showError(result.message || 'Failed to save shift');
            }
        }
    } catch (error) {
        showError('Network error: ' + error.message);
    }
}

async function editShift(id) {
    editingShiftId = id;

    try {
        const response = await fetch(`${API_ENDPOINTS.shifts}/${id}`, {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success) {
            const shift = result.shift;

            // Populate form with shift data
            document.getElementById('shiftEmployee').value = shift.employeeId;
            document.getElementById('shiftDate').value = shift.date;
            document.getElementById('shiftType').value = shift.type;
            document.getElementById('shiftStart').value = shift.start;
            document.getElementById('shiftEnd').value = shift.end;
            document.getElementById('shiftNotes').value = shift.notes || '';
            document.getElementById('shiftStatus').value = shift.status;

            // Update modal title and show edit fields
            document.getElementById('shiftModalTitle').textContent = 'Edit Shift';
            document.getElementById('submitShiftBtn').textContent = 'Update Shift';
            document.getElementById('deleteShiftBtn').style.display = 'block';
            document.getElementById('editOnlyFields').style.display = 'block';

            openModal('shiftModal');
        } else {
            showError(result.message || 'Failed to load shift details');
        }
    } catch (error) {
        showError('Network error: ' + error.message);
    }
}

async function deleteShift() {
    if (!editingShiftId) return;

    if (!confirm('Are you sure you want to delete this shift?')) return;

    try {
        const response = await fetch(`${API_ENDPOINTS.shifts}/${editingShiftId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success) {
            showSuccess(result.message);
            closeModal('shiftModal');
            await loadCalendarData();
        } else {
            showError(result.message || 'Failed to delete shift');
        }
    } catch (error) {
        showError('Network error: ' + error.message);
    }
}

// Statistics and overview
function updateStats(stats) {
    document.getElementById('totalEmployees').textContent = stats.totalEmployees;
    document.getElementById('totalShifts').textContent = stats.totalShifts;
    document.getElementById('coveragePercent').textContent = stats.coveragePercent + '%';
}

// Export functionality
async function exportSchedule() {
    try {
        const url = `${API_ENDPOINTS.export}?year=${currentDate.getFullYear()}&month=${currentDate.getMonth() + 1}&department=${currentFilter}`;

        const response = await fetch(url, {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            throw new Error('Export failed');
        }

        const blob = await response.blob();
        const downloadUrl = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = downloadUrl;

        const month = currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        a.download = `schedule-${month.toLowerCase().replace(' ', '-')}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(downloadUrl);

        showSuccess('Schedule exported successfully!');
    } catch (error) {
        showError('Export failed: ' + error.message);
    }
}

// Alert functions
function showSuccess(message) {
    const alert = document.getElementById('successAlert');
    const messageElement = document.getElementById('successMessage');

    messageElement.textContent = message;
    alert.style.display = 'block';

    setTimeout(() => {
        alert.style.display = 'none';
    }, 5000);
}

function showError(message) {
    const alert = document.getElementById('errorAlert');
    const messageElement = document.getElementById('errorMessage');

    messageElement.textContent = message;
    alert.style.display = 'block';

    setTimeout(() => {
        alert.style.display = 'none';
    }, 8000);
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        // Close any open modal
        document.querySelectorAll('.modal.active').forEach(modal => {
            modal.classList.remove('active');
        });
        document.body.style.overflow = '';
    }

    if (e.ctrlKey || e.metaKey) {
        switch(e.key) {
            case 's':
                e.preventDefault();
                openModal('shiftModal');
                break;
            case 'ArrowLeft':
                e.preventDefault();
                changeMonth(-1);
                break;
            case 'ArrowRight':
                e.preventDefault();
                changeMonth(1);
                break;
            case 'e':
                e.preventDefault();
                exportSchedule();
                break;
        }
    }
});

// Click outside modal to close
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
});

// Responsive calendar adjustments
function adjustCalendarForMobile() {
    if (window.innerWidth < 768) {
        document.querySelectorAll('.shift-block').forEach(block => {
            block.style.fontSize = '9px';
            block.style.padding = '1px 4px';
        });
    } else {
        document.querySelectorAll('.shift-block').forEach(block => {
            block.style.fontSize = '10px';
            block.style.padding = '2px 6px';
        });
    }
}

window.addEventListener('resize', adjustCalendarForMobile);

// Auto-refresh calendar data every 5 minutes
setInterval(() => {
    if (!isLoading && !document.querySelector('.modal.active')) {
        loadCalendarData();
    }
}, 300000);

// Initialize on page load
document.addEventListener('DOMContentLoaded', init);

</script>

@endsection
