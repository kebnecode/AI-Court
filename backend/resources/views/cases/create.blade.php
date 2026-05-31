@extends('layouts.court')

@section('title', 'File New Case')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-white">
            <i class="fas fa-plus-circle"></i> File New Case
        </h1>
        <a href="{{ route('cases.index') }}" class="btn btn-court">
            <i class="fas fa-arrow-left"></i> Back to Cases
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="table-container">
                <form method="POST" action="{{ route('cases.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Case Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Case Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="court_id" class="form-label">Court <span class="text-danger">*</span></label>
                            <select class="form-select @error('court_id') is-invalid @enderror" 
                                    id="court_id" name="court_id" required>
                                <option value="">Select Court</option>
                                @foreach($courts as $court)
                                    <option value="{{ $court->id }}" {{ old('court_id') == $court->id ? 'selected' : '' }}>
                                        {{ $court->name }} - {{ $court->location }}
                                    </option>
                                @endforeach
                            </select>
                            @error('court_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="assigned_judge_id" class="form-label">Assigned Judge</label>
                            <select class="form-select" id="assigned_judge_id" name="assigned_judge_id">
                                <option value="">Unassigned</option>
                                @foreach($judges as $judge)
                                    <option value="{{ $judge->id }}" {{ old('assigned_judge_id') == $judge->id ? 'selected' : '' }}>
                                        {{ $judge->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                            <select class="form-select @error('priority') is-invalid @enderror" 
                                    id="priority" name="priority" required>
                                <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                                <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="filing_date" class="form-label">Filing Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('filing_date') is-invalid @enderror" 
                                   id="filing_date" name="filing_date" value="{{ old('filing_date', date('Y-m-d')) }}" required>
                            @error('filing_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="hearing_date" class="form-label">Hearing Date</label>
                        <input type="date" class="form-control" id="hearing_date" name="hearing_date" 
                               value="{{ old('hearing_date') }}">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Additional Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-gold btn-lg">
                            <i class="fas fa-save"></i> File Case
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="table-container">
                <h5><i class="fas fa-info-circle"></i> Filing Guidelines</h5>
                <hr>
                <div class="small">
                    <p><strong>Before filing:</strong></p>
                    <ul>
                        <li>Ensure all required documents are ready</li>
                        <li>Verify court jurisdiction</li>
                        <li>Check filing fees and requirements</li>
                        <li>Confirm party information is accurate</li>
                    </ul>
                    
                    <p class="mt-3"><strong>Required Documents:</strong></p>
                    <ul>
                        <li>Statement of Claim</li>
                        <li>Witness Statements</li>
                        <li>Evidence Documents</li>
                        <li>Legal Precedents (if any)</li>
                    </ul>

                    <div class="alert alert-info mt-3">
                        <i class="fas fa-lightbulb"></i> 
                        <strong>Tip:</strong> You can upload documents after filing the case.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
