@extends('admin.app')

@section('styles')
<style>
    .subjects-list, .proctors-list {
        max-height: 300px;
        overflow-y: auto;
        border: 1px solid #e5e6e7;
        padding: 10px;
        border-radius: 4px;
    }

    .subject-item, .proctor-item {
        padding: 8px;
        border-bottom: 1px solid #f3f3f4;
    }

    .subject-item:last-child, .proctor-item:last-child {
        border-bottom: none;
    }

    .time-slots-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 10px;
        max-height: 300px;
        overflow-y: auto;
        padding: 10px;
        border: 1px solid #e5e6e7;
        border-radius: 4px;
    }

    .time-slot {
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .time-slot:hover {
        background-color: #f5f5f5;
    }

    .time-slot.selected {
        background-color: #1ab394;
        color: white;
        border-color: #1ab394;
    }

    .time-slot.disabled {
        background-color: #f3f3f4;
        cursor: not-allowed;
        opacity: 0.7;
    }

    input[type="radio"]:disabled + label {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')
    <div class="wrapper wrapper-content">
        <button type="button" class="btn btn-primary mb-2" data-toggle="modal" data-target="#addScheduleModal">
            <i class="fa fa-plus"></i> Add Schedule
        </button>

        <div class="modal inmodal fade" id="addScheduleModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.schedules.store') }}">
                        @csrf
                        <input type="hidden" name="section_id" value="{{ $section->id }}">
                        <div class="modal-header">
                            <h4 class="modal-title">Add Schedule</h4>
                            <button type="button" class="close" data-dismiss="modal">
                                <span aria-hidden="true">&times;</span>
                                <span class="sr-only">Close</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            <div class="form-group">
                                <label>Academic Year</label>
                                <select name="ay" class="form-control" required id="academicYearSelect">
                                    <option value="">Select Academic Year</option>
                                    @php
                                        $academicYears = \App\Models\Exam::where('status' , 'pending')->get();
                                    @endphp
                                    @foreach($academicYears as $ay)
                                        <option value="{{ $ay->id }}">{{ $ay->ay }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Exam Date</label>
                                <input type="date" name="exam_date" class="form-control" required 
                                       min="{{ date('Y-m-d') }}" onchange="updateAvailableTimes()">
                            </div>

                            <div class="form-group">
                                <label>Subject</label>
                                <div class="subjects-list">
                                    @foreach($subjects as $subject)
                                        <div class="subject-item">
                                            <input type="radio" name="subject_id" value="{{ $subject->id }}" 
                                                   id="subject_{{ $subject->id }}" required
                                                   data-subject-code="{{ $subject->subject_code }}"
                                                   onchange="updateAvailableTimes()">
                                            <label for="subject_{{ $subject->id }}">
                                                {{ $subject->subject_code }} - {{ $subject->subject_name }}
                                                <span class="badge badge-warning scheduled-badge" style="display: none;">Already Scheduled</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Room</label>
                                <select name="room_id" class="form-control" required id="roomSelect" onchange="updateAvailableTimes()">
                                    <option value="">Select Room</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}">{{ $room->room_number }} - {{ $room->location }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Duration</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="durationHours" name="duration_hours" 
                                                   min="0" max="4" value="1" required onchange="updateAvailableTimes()">
                                            <div class="input-group-append">
                                                <span class="input-group-text">Hours</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="durationMinutes" name="duration_minutes" 
                                                   min="0" max="59" value="0" required onchange="updateAvailableTimes()">
                                            <div class="input-group-append">
                                                <span class="input-group-text">Minutes</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Available Start Time</label>
                                <select class="form-control" id="availableStartTime" required onchange="updateAvailableProctors()">
                                    <option value="">No times available</option>
                                </select>
                                <small id="timeMessage" class="text-muted">Available times will be shown after selecting room and duration</small>
                            </div>

                            <div class="form-group">
                                <label>Proctor</label>
                                <div class="proctors-list" id="proctorsList">
                                    @foreach($proctors as $proctor)
                                        <div class="proctor-item">
                                            <input type="radio" name="proctor_id" value="{{ $proctor->id }}" 
                                                   id="proctor_{{ $proctor->id }}" class="proctor-radio" required disabled>
                                            <label for="proctor_{{ $proctor->id }}">
                                                {{ $proctor->proctor_name }}
                                                <span class="badge badge-danger proctor-status" data-proctor-id="{{ $proctor->id }}" style="display: none;">Unavailable</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <small id="proctorMessage" class="text-muted">Select a time slot to see available proctors</small>
                            </div>

                            <!-- Hidden inputs for selected time -->
                            <input type="hidden" name="start_time" id="selectedStartTime" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover dataTables-example text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Room</th>
                            <th>Proctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($schedules as $schedule)
                            <tr class="gradeX">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $schedule->subject->subject_code }} - {{ $schedule->subject->subject_name }}</td>
                                <td>{{ $schedule->room->room_number }}</td>
                                <td>{{ $schedule->proctor->proctor_name }}</td>
                                <td>{{ $schedule->start_time->format('M d, Y') }}</td>
                                <td>{{ $schedule->start_time->format('h:i A') }} - {{ $schedule->end_time->format('h:i A') }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-danger" onclick="deleteSchedule({{ $schedule->id }})">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
// Store scheduled subjects data
const scheduledSubjects = @json($scheduledSubjects);

console.log('=== SUBJECT AVAILABILITY DEBUG ===');
console.log('Scheduled subjects by exam:', scheduledSubjects);
console.log('Type of scheduledSubjects:', typeof scheduledSubjects);
console.log('Is Array?', Array.isArray(scheduledSubjects));
console.log('Keys:', Object.keys(scheduledSubjects));

// Function to update available subjects
function updateAvailableSubjects() {
    const examId = $('#academicYearSelect').val();
    
    console.log('--- updateAvailableSubjects called ---');
    console.log('Selected exam ID:', examId, 'Type:', typeof examId);

    if (!examId) {
        console.log('No exam selected, enabling all subjects');
        // Reset all subjects to enabled when no exam is selected
        $('.subject-item input[type="radio"]').prop('disabled', false);
        $('.scheduled-badge').hide();
        return;
    }

    const scheduledForExam = scheduledSubjects[examId] || [];
    console.log('Already scheduled subject IDs for exam', examId, ':', scheduledForExam);
    console.log('Type:', typeof scheduledForExam, 'Is Array?', Array.isArray(scheduledForExam));

    let processedCount = 0;
    let disabledCount = 0;
    
    $('.subject-item input[type="radio"]').each(function() {
        const subjectId = parseInt($(this).val());
        const isScheduled = scheduledForExam.includes(subjectId);
        
        processedCount++;
        console.log(`  Subject ${subjectId}: ${isScheduled ? 'SCHEDULED (will disable)' : 'available'}`);
        
        $(this).prop('disabled', isScheduled);
        $(this).closest('.subject-item')
            .find('.scheduled-badge')
            .toggle(isScheduled);
        
        if (isScheduled) {
            $(this).prop('checked', false);
            disabledCount++;
        }
    });
    
    console.log(`Processed ${processedCount} subjects, disabled ${disabledCount}`);
}

function updateAvailableProctors() {
    const examDate = $('input[name="exam_date"]').val();
    const startTime = $('#availableStartTime').val();
    const durationHours = parseInt($('#durationHours').val()) || 0;
    const durationMinutes = parseInt($('#durationMinutes').val()) || 0;
    const $proctorMessage = $('#proctorMessage');

    console.log('updateAvailableProctors called with:', {
        examDate,
        startTime,
        durationHours,
        durationMinutes
    });

    if (!examDate || !startTime) {
        $proctorMessage.text('Select exam date and time slot first');
        $('.proctor-radio').prop('disabled', true);
        $('.proctor-status').hide();
        return;
    }

    if (durationHours === 0 && durationMinutes === 0) {
        $proctorMessage.text('Set exam duration first');
        $('.proctor-radio').prop('disabled', true);
        $('.proctor-status').hide();
        return;
    }

    $proctorMessage.text('Checking proctor availability...');

    const ajaxUrl = "{{ route('admin.schedules.available-proctors') }}";
    console.log('Making request to:', ajaxUrl);

    $.ajax({
        url: ajaxUrl,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            exam_date: examDate,
            start_time: startTime,
            duration_hours: durationHours,
            duration_minutes: durationMinutes
        },
        success: function(response) {
            console.log('Proctor availability:', response);
            
            // Reset all proctors first
            $('.proctor-radio').prop('disabled', false).prop('checked', false);
            $('.proctor-status').hide();

            let availableCount = 0;
            
            if (response.proctors && response.proctors.length > 0) {
                response.proctors.forEach(function(proctor) {
                    const $radio = $(`#proctor_${proctor.id}`);
                    const $badge = $(`[data-proctor-id="${proctor.id}"]`);
                    
                    if (!proctor.available) {
                        $radio.prop('disabled', true);
                        $badge.text('Unavailable').removeClass('badge-info badge-success').addClass('badge-danger').show();
                    } else {
                        $radio.prop('disabled', false);
                        $badge.hide();
                        availableCount++;
                    }
                });

                if (availableCount > 0) {
                    $proctorMessage.text(`${availableCount} proctor(s) available for this time slot`).removeClass('text-danger').addClass('text-success');
                } else {
                    $proctorMessage.text('No proctors available for this time slot').removeClass('text-success').addClass('text-danger');
                }
            } else {
                $proctorMessage.text('Could not load proctor availability').addClass('text-danger');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading proctor availability:', {
                status: status,
                error: error,
                response: xhr.responseText,
                statusCode: xhr.status,
                url: ajaxUrl
            });
            
            let errorMessage = 'Error loading proctor availability';
            if (xhr.responseJSON && xhr.responseJSON.error) {
                errorMessage = xhr.responseJSON.error;
                console.error('Server error message:', xhr.responseJSON.error);
            } else if (xhr.status === 404) {
                errorMessage = 'Route not found. Please refresh the page.';
            } else if (xhr.status === 500) {
                errorMessage = 'Server error. Check console for details.';
            } else if (xhr.status === 0) {
                errorMessage = 'Network error. Check your connection.';
            }
            
            $proctorMessage.text(errorMessage).addClass('text-danger');
        }
    });
}

function updateAvailableTimes() {
    const roomId = $('#roomSelect').val();
    const examDate = $('input[name="exam_date"]').val();
    const sectionId = $('input[name="section_id"]').val();
    const durationHours = parseInt($('#durationHours').val()) || 0;
    const durationMinutes = parseInt($('#durationMinutes').val()) || 0;
    const $startTimeSelect = $('#availableStartTime');
    const $timeMessage = $('#timeMessage');

    console.log('Checking inputs:', {
        roomId,
        sectionId,
        examDate,
        durationHours,
        durationMinutes
    });

    if (!roomId) {
        $startTimeSelect.html('<option value="">Please select a room first</option>');
        return;
    }
    if (!examDate) {
        $startTimeSelect.html('<option value="">Please select an exam date first</option>');
        return;
    }
    if (durationHours === 0 && durationMinutes === 0) {
        $startTimeSelect.html('<option value="">Please set the exam duration</option>');
        return;
    }

    $timeMessage.text('Loading available times...');
    $startTimeSelect.prop('disabled', true).html('<option value="">Loading...</option>');

    $.ajax({
        url: "{{ route('admin.schedules.available-times') }}",
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            room_id: roomId,
            section_id: sectionId,
            exam_date: examDate,
            duration_hours: durationHours,
            duration_minutes: durationMinutes
        },
        success: function(response) {
            console.log('Received response:', response);
            $startTimeSelect.empty();
            
            if (response.available_times && response.available_times.length > 0) {
                response.available_times.forEach(function(time) {
                    $startTimeSelect.append(
                        $('<option></option>')
                            .val(time.value)
                            .attr('data-end-time', time.end_time)
                            .text(time.label + ' - ' + time.end_time)
                    );
                });
                
                // Set initial values for the hidden fields
                var selectedOption = $startTimeSelect.find('option:first');
                $('#selectedStartTime').val(selectedOption.val());
                $('#selectedEndTime').val(selectedOption.attr('data-end-time'));
                
                $timeMessage.text('Select a start time');
                
                // Automatically update available proctors for the first time slot
                updateAvailableProctors();
            } else {
                $startTimeSelect.html('<option value="">No available times for this duration</option>');
                $timeMessage.text('Try a different duration or date');
                
                // Reset proctors if no times available
                $('.proctor-radio').prop('disabled', true).prop('checked', false);
                $('.proctor-status').hide();
                $('#proctorMessage').text('No time slots available');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', {
                status: status,
                error: error,
                response: xhr.responseText
            });
            $startTimeSelect.html('<option value="">Error loading times</option>');
            $timeMessage.text('Could not load available times. Please try again.');
        },
        complete: function() {
            $startTimeSelect.prop('disabled', false);
        }
    });
}

$(document).ready(function() {
    // Initialize on page load if room is already selected
    if ($('#roomSelect').val()) {
        updateAvailableTimes();
    }

    // Update available times when room, date, or duration changes
    $('#roomSelect, input[name="exam_date"], #durationHours, #durationMinutes, input[name="subject_id"]').on('change', function() {
        updateAvailableTimes();
    });

    // Update hidden fields when time is selected
    $('#availableStartTime').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        $('#selectedStartTime').val(selectedOption.val());
        $('#selectedEndTime').val(selectedOption.attr('data-end-time'));
        
        // Update available proctors when time changes
        updateAvailableProctors();
    });

    // Form validation
    $('form').on('submit', function(e) {
        const startTime = $('#availableStartTime').val();
        const durationHours = parseInt($('#durationHours').val()) || 0;
        const durationMinutes = parseInt($('#durationMinutes').val()) || 0;
        const proctorId = $('input[name="proctor_id"]:checked').val();
        const selectedStartTime = $('#selectedStartTime').val();

        console.log('Form submit validation:', {
            startTime,
            selectedStartTime,
            durationHours,
            durationMinutes,
            proctorId
        });

        if (!startTime || (durationHours === 0 && durationMinutes === 0)) {
            e.preventDefault();
            alert('Please select a start time and specify a duration');
            return;
        }

        if (!selectedStartTime) {
            e.preventDefault();
            alert('Start time not properly set. Please select the time slot again.');
            return;
        }

        if (!proctorId) {
            e.preventDefault();
            alert('Please select an available proctor');
            return;
        }

        // Check if selected proctor is disabled (unavailable)
        if ($('input[name="proctor_id"]:checked').is(':disabled')) {
            e.preventDefault();
            alert('Selected proctor is not available for this time slot');
            return;
        }

        // Do a final check before submit to ensure the time is still available
        $.ajax({
            url: "{{ route('admin.schedules.verify-time') }}",
            method: 'POST',
            async: false,
            data: {
                _token: '{{ csrf_token() }}',
                room_id: $('#roomSelect').val(),
                exam_date: $('input[name="exam_date"]').val(),
                start_time: startTime,
                duration_hours: durationHours,
                duration_minutes: durationMinutes
            },
            success: function(response) {
                if (!response.available) {
                    e.preventDefault();
                    alert('This time slot is no longer available. Please choose another time.');
                    updateAvailableTimes(); // Refresh the available times
                }
            }
        });
    });

    // Initialize modal on close to reset form
    $('#addScheduleModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
        $('.proctor-radio').prop('disabled', true).prop('checked', false);
        $('.proctor-status').hide();
        $('#proctorMessage').text('Select a time slot to see available proctors').removeClass('text-success text-danger');
        $('#timeMessage').text('Available times will be shown after selecting room and duration').removeClass('text-success text-danger');
        $('#availableStartTime').html('<option value="">No times available</option>');
    });

    // Initialize modal on open to ensure proctors are disabled
    $('#addScheduleModal').on('shown.bs.modal', function() {
        $('.proctor-radio').prop('disabled', true);
        $('#proctorMessage').text('Select a time slot to see available proctors').removeClass('text-success text-danger');
    });

    // Update subjects when academic year changes
    $('#academicYearSelect').on('change', function() {
        console.log('Academic year select changed');
        updateAvailableSubjects();
    });

    // Initialize subject availability
    updateAvailableSubjects();
});

function deleteSchedule(id) {
        swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/schedules/${id}`;
                
                var csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                var methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                
                form.submit();
            }
        });
    }
</script>
@endsection