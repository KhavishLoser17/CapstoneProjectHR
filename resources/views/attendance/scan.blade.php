@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="mx-auto w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">
                @if($actionType === 'time_out')
                    Time Out
                @elseif($actionType === 'completed')
                    Attendance Completed
                @else
                    Time In
                @endif
            </h1>
            @if($isLoggedIn && $employeeData)
                <p class="text-blue-600 font-medium">Welcome, {{ $employeeData['name'] }}</p>
            @endif
            <p class="text-gray-600 mt-1">{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</p>
            <div class="mt-2 text-sm text-gray-500">
                Current Time: <span id="current-time" class="font-semibold text-blue-600"></span>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <p class="text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <ul class="text-red-800 space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- User Info Card (for logged-in users) -->
        @if($isLoggedIn && $employeeData)
        <div class="mb-6 bg-white rounded-xl shadow-lg border border-gray-200 p-5">
            <h3 class="font-medium text-gray-900 mb-3 flex items-center">
                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Employee Information
            </h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Name:</span>
                    <span class="font-medium">{{ $employeeData['name'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Employee ID:</span>
                    <span class="font-medium">{{ $employeeData['employee_id'] }}</span>
                </div>
                @if($employeeData['department'])
                <div class="flex justify-between">
                    <span class="text-gray-600">Department:</span>
                    <span class="font-medium">{{ $employeeData['department'] }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Attendance Status Card -->
        @if($hasTimeIn)
        <div class="mb-6 bg-white rounded-xl shadow-lg border border-gray-200 p-5">
            <h3 class="font-medium text-gray-900 mb-3 flex items-center">
                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Today's Attendance Status
            </h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Time In:</span>
                    <span class="font-medium">{{ \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Status:</span>
                    <span class="font-medium capitalize
                        @if($attendance->status == 'on_time') text-green-600
                        @elseif($attendance->status == 'late') text-red-600
                        @elseif($attendance->status == 'early') text-yellow-600
                        @endif">
                        {{ str_replace('_', ' ', $attendance->status) }}
                    </span>
                </div>
                @if($hasTimeOut)
                <div class="flex justify-between">
                    <span class="text-gray-600">Time Out:</span>
                    <span class="font-medium">{{ \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Working Hours:</span>
                    <span class="font-medium text-blue-600">{{ number_format($attendance->working_hours, 2) }} hours</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Quick Action Button (for logged-in users) -->
        @if($isLoggedIn && $actionType !== 'completed')
        <div class="mb-6">
            <button id="quick-attendance-btn"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span id="quick-btn-text">
                    {{ $actionType === 'time_out' ? 'Quick Time Out' : 'Quick Time In' }}
                </span>
            </button>
            <p class="text-xs text-gray-500 text-center mt-2">
                One-click attendance using your logged-in account
            </p>
        </div>

        <!-- Separator -->
        <div class="flex items-center my-6">
            <div class="flex-1 border-t border-gray-300"></div>
            <span class="px-4 text-sm text-gray-500 bg-gray-50 rounded-full">or fill manually</span>
            <div class="flex-1 border-t border-gray-300"></div>
        </div>
        @endif

        <!-- Manual Attendance Form -->
        @if($actionType !== 'completed')
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ $isLoggedIn ? 'Manual Entry' : 'Attendance Form' }}
            </h3>

            <form action="{{ route('attendance.process-scan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="attendance_date" value="{{ $date }}">
                <input type="hidden" name="action_type" id="action_type" value="{{ $actionType }}">

                @if(!$isLoggedIn)
                    <!-- Employee Name (for non-logged users) -->
                    <div>
                        <label for="employee_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="employee_name"
                               id="employee_name"
                               required
                               value="{{ old('employee_name') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('employee_name') border-red-500 @enderror"
                               placeholder="Enter your full name">
                    </div>

                    <!-- Employee ID (for non-logged users) -->
                    <div>
                        <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Employee ID <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="employee_id"
                               id="employee_id"
                               required
                               value="{{ old('employee_id') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('employee_id') border-red-500 @enderror"
                               placeholder="Enter your employee ID">
                    </div>

                    <!-- Department (for non-logged users) -->
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">
                            Department
                        </label>
                        <input type="text"
                               name="department"
                               id="department"
                               value="{{ old('department') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Enter your department">
                    </div>
                @endif

                <!-- Selfie Upload Section -->
                <div id="selfie-section">
                    <label for="selfie_image" class="block text-sm font-medium text-gray-700 mb-2">
                        Verification Photo {{ $actionType === 'time_out' ? '(Time Out)' : '' }}
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center bg-gray-50 hover:bg-gray-100 transition-colors">
                        <div class="py-4">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <label for="selfie_image" class="cursor-pointer">
                                <span class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                                    📷 Take/Upload Photo (Optional)
                                </span>
                                <input type="file"
                                       name="selfie_image"
                                       id="selfie_image"
                                       accept="image/*"
                                       capture="user"
                                       class="hidden">
                            </label>
                        </div>

                        <!-- Preview -->
                        <div id="image-preview" class="hidden mt-4">
                            <img id="preview-image"
                                 src=""
                                 alt="Photo preview"
                                 class="w-full max-w-sm mx-auto rounded-lg border border-gray-300 shadow-sm">
                            <div class="flex items-center justify-center mt-3">
                                <svg class="w-4 h-4 text-green-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <p class="text-sm text-green-600 font-medium">Image selected successfully</p>
                            </div>
                            <button type="button"
                                    id="remove-image"
                                    class="mt-2 text-sm text-red-600 hover:text-red-800 underline">
                                Remove image
                            </button>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">
                        Optional: Upload a verification photo for {{ $actionType === 'time_out' ? 'time out' : 'time in' }} record.
                    </p>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notes (Optional)
                    </label>
                    <textarea name="notes"
                              id="notes"
                              rows="3"
                              maxlength="1000"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                              placeholder="Any additional notes or remarks...">{{ old('notes') }}</textarea>
                    <div class="flex justify-between mt-1">
                        <p class="text-xs text-gray-500">Maximum 1000 characters</p>
                        <p id="char-counter" class="text-xs text-gray-500">0/1000</p>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        id="manual-submit-btn"
                        class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-4 px-4 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg id="submit-icon" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span id="submit-text">
                        {{ $actionType === 'time_out' ? 'Record Time Out' : 'Record Time In' }}
                    </span>
                </button>
            </form>
        </div>
        @else
        <!-- Completed State -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Attendance Completed</h3>
            <p class="text-gray-600 mb-4">You have successfully recorded both time in and time out for today.</p>

            <!-- Summary Card -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mt-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-green-700 font-medium">Time In:</span>
                        <div class="text-green-800">{{ \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') }}</div>
                    </div>
                    <div>
                        <span class="text-green-700 font-medium">Time Out:</span>
                        <div class="text-green-800">{{ \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') }}</div>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-green-200">
                    <span class="text-green-700 font-medium">Total Hours Worked:</span>
                    <div class="text-lg font-bold text-green-800">{{ number_format($attendance->working_hours, 2) }} hours</div>
                </div>
            </div>

            <!-- Action Buttons for completed attendance -->
            <div class="mt-6 flex gap-3">
                <a href="{{ route('attendance.records', ['date' => $date]) }}"
                   class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition-colors text-center">
                    📊 View Records
                </a>
                <button onclick="window.print()"
                        class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-medium py-3 px-4 rounded-lg transition-colors">
                    🖨️ Print
                </button>
            </div>
        </div>
        @endif

        <!-- Attendance Guidelines -->
        <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <h3 class="font-medium text-gray-900 mb-3 flex items-center">
                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Attendance Guidelines
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-600">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3 flex-shrink-0"></div>
                    <span><strong class="text-green-700">On Time:</strong> 7:30 AM - 8:15 AM</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-red-500 rounded-full mr-3 flex-shrink-0"></div>
                    <span><strong class="text-red-700">Late:</strong> After 8:15 AM</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3 flex-shrink-0"></div>
                    <span><strong class="text-yellow-700">Early:</strong> Before 7:30 AM</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3 flex-shrink-0"></div>
                    <span><strong class="text-blue-700">Expected Out:</strong> 5:00 PM</span>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 text-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
        <p class="text-gray-700">Processing attendance...</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize components
    initializeTime();
    initializeImagePreview();
    initializeCharacterCounter();
    initializeFocusHandling();
    initializeQuickAttendance();
    initializeFormSubmission();
    initializeKeyboardShortcuts();

    // Update time every second
    setInterval(updateTime, 1000);
});

function initializeTime() {
    updateTime();
}

function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', {
        hour12: true,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        timeZone: 'Asia/Manila'
    });
    const timeElement = document.getElementById('current-time');
    if (timeElement) {
        timeElement.textContent = timeString;
    }
}

function initializeImagePreview() {
    const fileInput = document.getElementById('selfie_image');
    if (!fileInput) return;

    const preview = document.getElementById('image-preview');
    const previewImage = document.getElementById('preview-image');
    const removeButton = document.getElementById('remove-image');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validate file size (5MB max)
            if (file.size > 5 * 1024 * 1024) {
                showAlert('File size must be less than 5MB', 'error');
                e.target.value = '';
                return;
            }

            // Validate file type
            if (!file.type.startsWith('image/')) {
                showAlert('Please select a valid image file', 'error');
                e.target.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('hidden');
        }
    });

    if (removeButton) {
        removeButton.addEventListener('click', function() {
            fileInput.value = '';
            preview.classList.add('hidden');
        });
    }
}

function initializeCharacterCounter() {
    const notesTextarea = document.getElementById('notes');
    const charCounter = document.getElementById('char-counter');

    if (!notesTextarea || !charCounter) return;

    function updateCounter() {
        const length = notesTextarea.value.length;
        const maxLength = 1000;
        charCounter.textContent = `${length}/${maxLength}`;

        if (length > maxLength * 0.9) {
            charCounter.classList.add('text-orange-500');
            charCounter.classList.remove('text-gray-500');
        } else {
            charCounter.classList.add('text-gray-500');
            charCounter.classList.remove('text-orange-500');
        }
    }

    notesTextarea.addEventListener('input', updateCounter);
    updateCounter();
}

function initializeFocusHandling() {
    // Focus on first input for non-logged users
    @if(!$isLoggedIn)
    const firstInput = document.getElementById('employee_name');
    if (firstInput && !firstInput.readOnly) {
        firstInput.focus();
    }
    @endif

    // Add visual feedback for inputs
    document.querySelectorAll('input, textarea, select').forEach(element => {
        element.addEventListener('focus', function() {
            this.classList.add('ring-2', 'ring-blue-500', 'border-transparent');
        });

        element.addEventListener('blur', function() {
            this.classList.remove('ring-2', 'ring-blue-500', 'border-transparent');
        });
    });
}

function initializeQuickAttendance() {
    const quickBtn = document.getElementById('quick-attendance-btn');
    if (!quickBtn) return;

    quickBtn.addEventListener('click', function() {
        const btnText = document.getElementById('quick-btn-text');
        const originalText = btnText.textContent;

        // Show loading state
        showLoadingState(quickBtn, btnText, 'Processing...');
        showLoadingOverlay();

        // Create form data
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('attendance_date', '{{ $date }}');
        formData.append('action_type', '{{ $actionType }}');

        // Add notes if available
        const notesField = document.getElementById('notes');
        if (notesField) {
            formData.append('notes', notesField.value);
        }

        // Send request
        fetch('{{ route("attendance.process-scan") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(async response => {
            const text = await response.text();

            if (response.ok) {
                // Success - reload page to show updated state
                window.location.reload();
            } else {
                throw new Error('Server error: ' + response.status);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.', 'error');

            // Reset button state
            resetButtonState(quickBtn, btnText, originalText);
            hideLoadingOverlay();
        });
    });
}

function initializeFormSubmission() {
    const manualForm = document.querySelector('form[action*="process-scan"]');
    if (!manualForm) return;

    manualForm.addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('manual-submit-btn');
        const submitText = document.getElementById('submit-text');
        const submitIcon = document.getElementById('submit-icon');

        if (submitBtn && submitText) {
            showLoadingState(submitBtn, submitText, 'Processing...');
            showLoadingOverlay();

            // Add loading icon
            if (submitIcon) {
                submitIcon.innerHTML = `
                    <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                `;
            }
        }
    });
}

function initializeKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Alt + Q for quick attendance (if available)
        if (e.altKey && e.key === 'q') {
            e.preventDefault();
            const quickBtn = document.getElementById('quick-attendance-btn');
            if (quickBtn && !quickBtn.disabled) {
                quickBtn.click();
            }
        }

        // Alt + R for records
        if (e.altKey && e.key === 'r') {
            e.preventDefault();
            window.location.href = '{{ route("attendance.records", ["date" => $date]) }}';
        }

        // Alt + H for home/dashboard
        if (e.altKey && e.key === 'h') {
            e.preventDefault();
            window.location.href = '{{ route("attendance.index") }}';
        }
    });
}

// Utility functions
function showLoadingState(button, textElement, loadingText) {
    button.disabled = true;
    textElement.textContent = loadingText;
    button.classList.add('opacity-75', 'cursor-not-allowed');
}

function resetButtonState(button, textElement, originalText) {
    button.disabled = false;
    textElement.textContent = originalText;
    button.classList.remove('opacity-75', 'cursor-not-allowed');
}

function showLoadingOverlay() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
    }
}

function hideLoadingOverlay() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
    }
}

function showAlert(message, type = 'info') {
    // Create alert element
    const alertDiv = document.createElement('div');
    const alertClass = type === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-blue-50 border-blue-200 text-blue-800';
    const iconPath = type === 'error' ? 'M6 18L18 6M6 6l12 12' : 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';

    alertDiv.innerHTML = `
        <div class="mb-4 ${alertClass} border rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${iconPath}"></path>
                </svg>
                <p class="font-medium">${message}</p>
            </div>
        </div>
    `;

    // Insert at top of container
    const container = document.querySelector('.max-w-md');
    if (container && container.children.length > 1) {
        container.insertBefore(alertDiv.firstElementChild, container.children[1]);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            const alertElement = container.querySelector('.mb-4');
            if (alertElement) {
                alertElement.remove();
            }
        }, 5000);
    }
}

// Add PWA-like functionality for mobile users
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        // Register service worker for offline functionality (optional)
        // navigator.serviceWorker.register('/sw.js');
    });
}

// Add to home screen prompt
let deferredPrompt;
window.addEventListener('beforeinstallprompt', (e) => {
    deferredPrompt = e;
    // You can show custom install button here
});
</script>

<!-- Print Styles -->
<style media="print">
    body * { visibility: hidden; }
    .print-area, .print-area * { visibility: visible; }
    .print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .no-print { display: none !important; }
</style>

@endsection
