@extends('layouts.app')

@section('title', 'Thêm lớp học')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Thêm lớp học</h4>
                <a href="{{ route('classrooms.index') }}" class="btn btn-sm btn-outline-secondary">Quay lại</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('classrooms.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Tên lớp</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giáo viên</label>
                        <input type="text" name="teacher" class="form-control @error('teacher') is-invalid @enderror" value="{{ old('teacher') }}" required>
                        @error('teacher')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-success">Lưu</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
