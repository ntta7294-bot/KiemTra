@extends('layouts.app')

@section('title', 'Danh sách lớp học')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4>Danh sách lớp học</h4>
        <p class="text-muted mb-0">Quản lý lớp học bằng chức năng thêm, sửa, xóa.</p>
    </div>
    <a href="{{ route('classrooms.create') }}" class="btn btn-primary">Thêm lớp học mới</a>
</div>

@if($classrooms->isEmpty())
    <div class="alert alert-info">Chưa có lớp học nào. Hãy thêm lớp học mới.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tên lớp</th>
                    <th>Giáo viên</th>
                    <th>Mô tả</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($classrooms as $classroom)
                    <tr>
                        <td>{{ $loop->iteration + ($classrooms->currentPage() - 1) * $classrooms->perPage() }}</td>
                        <td>{{ $classroom->name }}</td>
                        <td>{{ $classroom->teacher }}</td>
                        <td>{{ $classroom->description }}</td>
                        <td>
                            <a href="{{ route('classrooms.edit', $classroom->id) }}" class="btn btn-sm btn-secondary">Sửa</a>
                            <form action="{{ route('classrooms.destroy', $classroom->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Bạn có chắc muốn xóa lớp học này?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $classrooms->links() }}
@endif
@endsection
