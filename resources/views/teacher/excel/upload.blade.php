@extends('layouts.teacher')

@section('title', 'Import/Export Marks')
@section('page-title', 'Import/Export Marks')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-excel me-2"></i>Import/Export Marks
                </h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{!! session('success') !!}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{!! session('error') !!}</div>
                @endif

                <div class="alert alert-info">
                    <strong>Format ya Excel:</strong>
                    <ul>
                        <li>admission_number | student_name | subject1 | subject2 | ...</li>
                        <li>Kila mwanafunzi ni row moja</li>
                        <li>Kila somo ni column yake</li>
                    </ul>
                </div>

                <!-- Download Template -->
                <form action="{{ route('teacher.excel.download') }}" method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Class --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->form }} {{ $class->stream }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="term_id" class="form-select" required>
                            <option value="">-- Term --</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->id }}">{{ $term->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="academic_year_id" class="form-select" required>
                            <option value="">-- Year --</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-download"></i> Template</button>
                    </div>
                </form>

                <!-- Export Results -->
                <form action="{{ route('teacher.excel.export-results') }}" method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Class --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->form }} {{ $class->stream }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="term_id" class="form-select" required>
                            <option value="">-- Term --</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->id }}">{{ $term->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="academic_year_id" class="form-select" required>
                            <option value="">-- Year --</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-file-excel"></i> Export</button>
                    </div>
                </form>

                <!-- Upload -->
                <form action="{{ route('teacher.excel.upload.post') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Class --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->form }} {{ $class->stream }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="term_id" class="form-select" required>
                            <option value="">-- Term --</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->id }}">{{ $term->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="academic_year_id" class="form-select" required>
                            <option value="">-- Year --</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="file" name="file" class="form-control" accept=".csv,.xlsx,.xls" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-warning"><i class="fas fa-upload"></i> Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection