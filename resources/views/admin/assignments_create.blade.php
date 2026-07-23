@extends('layouts.dashboard')

@section('title', 'Assign Teacher')
@section('page-title', 'Assign Teacher to Subject and Class')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-plus me-2"></i>Assign Teacher to Subject and Class
                </h5>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {!! session('error') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Note:</strong> You can select multiple subjects and multiple classes. The teacher will be assigned to all selected combinations.
                    <br>
                    <span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i> Already assigned combinations will be skipped.</span>
                </div>

                <form action="{{ route('admin.assignments.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="teacher_id" class="form-label">Select Teacher <span class="text-danger">*</span></label>
                        <select class="form-control @error('teacher_id') is-invalid @enderror" 
                                id="teacher_id" 
                                name="teacher_id" 
                                required>
                            <option value="">-- Select Teacher --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }} ({{ $teacher->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                        <select class="form-control @error('academic_year_id') is-invalid @enderror" 
                                id="academic_year_id" 
                                name="academic_year_id" 
                                required>
                            <option value="">-- Select Academic Year --</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                    {{ $year->name }}
                                    @if($year->is_current)
                                        <span class="badge bg-success">Current</span>
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div id="existingAssignments" style="display: none;" class="mb-3">
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-info-circle me-2"></i>Existing Assignments for Selected Teacher:</h6>
                            <div id="existingAssignmentsList" class="mt-2"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject_ids" class="form-label">Select Subjects <span class="text-danger">*</span></label>
                        <select class="form-control @error('subject_ids') is-invalid @enderror" 
                                id="subject_ids" 
                                name="subject_ids[]" 
                                multiple 
                                required
                                style="height: 150px;">
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" class="subject-option" {{ in_array($subject->id, old('subject_ids', [])) ? 'selected' : '' }}>
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subject_ids')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple subjects</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="class_ids" class="form-label">Select Classes <span class="text-danger">*</span></label>
                        <select class="form-control @error('class_ids') is-invalid @enderror" 
                                id="class_ids" 
                                name="class_ids[]" 
                                multiple 
                                required
                                style="height: 150px;">
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" class="class-option" {{ in_array($class->id, old('class_ids', [])) ? 'selected' : '' }}>
                                    Form {{ $class->form }} {{ $class->stream }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_ids')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple classes</small>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="alert alert-secondary">
                                <strong>Summary:</strong>
                                <ul class="mb-0 mt-1">
                                    <li>Teacher: <span id="selectedTeacher">None selected</span></li>
                                    <li>Subjects: <span id="selectedSubjects">0 selected</span></li>
                                    <li>Classes: <span id="selectedClasses">0 selected</span></li>
                                    <li>Total Assignments: <span id="totalAssignments">0</span></li>
                                    <li class="text-danger">Already Assigned: <span id="alreadyAssignedCount">0</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Assign Teacher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const teacherSelect = document.getElementById('teacher_id');
        const academicYearSelect = document.getElementById('academic_year_id');
        const subjectSelect = document.getElementById('subject_ids');
        const classSelect = document.getElementById('class_ids');
        
        const selectedTeacher = document.getElementById('selectedTeacher');
        const selectedSubjects = document.getElementById('selectedSubjects');
        const selectedClasses = document.getElementById('selectedClasses');
        const totalAssignments = document.getElementById('totalAssignments');
        const alreadyAssignedCount = document.getElementById('alreadyAssignedCount');
        const existingAssignmentsDiv = document.getElementById('existingAssignments');
        const existingAssignmentsList = document.getElementById('existingAssignmentsList');

        let existingData = [];

        function fetchExistingAssignments() {
            const teacherId = teacherSelect.value;
            const academicYearId = academicYearSelect.value;
            
            if (!teacherId || !academicYearId) {
                existingAssignmentsDiv.style.display = 'none';
                return;
            }

            fetch(`/admin/assignments/teacher/${teacherId}/assignments?academic_year_id=${academicYearId}`)
                .then(response => response.json())
                .then(data => {
                    existingData = data;
                    
                    if (data.length > 0) {
                        existingAssignmentsDiv.style.display = 'block';
                        let html = '<div class="table-responsive"><table class="table table-sm table-bordered">';
                        html += '<thead><tr><th>Subject</th><th>Class</th></tr></thead><tbody>';
                        data.forEach(item => {
                            html += `<tr><td>${item.subject_name}</td><td>${item.class_name}</td></tr>`;
                        });
                        html += '</tbody></table></div>';
                        html += `<small>Total: ${data.length} existing assignment(s)</small>`;
                        existingAssignmentsList.innerHTML = html;
                    } else {
                        existingAssignmentsDiv.style.display = 'block';
                        existingAssignmentsList.innerHTML = '<p class="mb-0 text-success">No existing assignments for this teacher in the selected academic year.</p>';
                    }
                    
                    updateSummary();
                    highlightExisting();
                })
                .catch(error => {
                    console.error('Error fetching assignments:', error);
                });
        }

        function highlightExisting() {
            document.querySelectorAll('.subject-option').forEach(opt => {
                opt.style.border = 'none';
                opt.style.backgroundColor = 'transparent';
                opt.style.color = 'inherit';
            });
            document.querySelectorAll('.class-option').forEach(opt => {
                opt.style.border = 'none';
                opt.style.backgroundColor = 'transparent';
                opt.style.color = 'inherit';
            });

            if (existingData.length > 0) {
                const assignedSubjectIds = [...new Set(existingData.map(item => item.subject_id))];
                const assignedClassIds = [...new Set(existingData.map(item => item.class_id))];

                document.querySelectorAll('.subject-option').forEach(opt => {
                    if (assignedSubjectIds.includes(parseInt(opt.value))) {
                        opt.style.border = '2px solid #dc3545';
                        opt.style.backgroundColor = '#f8d7da';
                        opt.style.color = '#721c24';
                    }
                });

                document.querySelectorAll('.class-option').forEach(opt => {
                    if (assignedClassIds.includes(parseInt(opt.value))) {
                        opt.style.border = '2px solid #dc3545';
                        opt.style.backgroundColor = '#f8d7da';
                        opt.style.color = '#721c24';
                    }
                });
            }
        }

        function updateSummary() {
            const teacherOption = teacherSelect.options[teacherSelect.selectedIndex];
            selectedTeacher.textContent = teacherOption ? teacherOption.text.split(' (')[0] : 'None selected';
            
            const selectedSubjectIds = Array.from(subjectSelect.selectedOptions).map(opt => parseInt(opt.value));
            const selectedClassIds = Array.from(classSelect.selectedOptions).map(opt => parseInt(opt.value));
            
            const subjectCount = selectedSubjectIds.length;
            const classCount = selectedClassIds.length;
            selectedSubjects.textContent = subjectCount + ' selected';
            selectedClasses.textContent = classCount + ' selected';
            
            const total = subjectCount * classCount;
            totalAssignments.textContent = total;
            
            let assignedCount = 0;
            if (existingData.length > 0) {
                selectedSubjectIds.forEach(subjectId => {
                    selectedClassIds.forEach(classId => {
                        const exists = existingData.some(item => 
                            item.subject_id === subjectId && item.class_id === classId
                        );
                        if (exists) assignedCount++;
                    });
                });
            }
            alreadyAssignedCount.textContent = assignedCount;
            
            if (assignedCount > 0) {
                alreadyAssignedCount.style.color = '#dc3545';
                alreadyAssignedCount.style.fontWeight = 'bold';
            } else {
                alreadyAssignedCount.style.color = 'inherit';
                alreadyAssignedCount.style.fontWeight = 'normal';
            }
        }

        teacherSelect.addEventListener('change', function() {
            fetchExistingAssignments();
            updateSummary();
        });

        academicYearSelect.addEventListener('change', function() {
            if (teacherSelect.value) {
                fetchExistingAssignments();
            }
            updateSummary();
        });

        subjectSelect.addEventListener('change', updateSummary);
        classSelect.addEventListener('change', updateSummary);

        if (teacherSelect.value && academicYearSelect.value) {
            fetchExistingAssignments();
        }
        updateSummary();
    });
</script>
@endpush
@endsection