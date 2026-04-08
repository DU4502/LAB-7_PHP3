<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập Học Sinh</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5" style="max-width:600px">
    <h3 class="mb-4">Nhập Thông Tin Học Sinh</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('hs_store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" name="hoten" class="form-control @error('hoten') is-invalid @enderror"
                   value="{{ old('hoten') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Tuổi</label>
            <input type="number" name="tuoi" class="form-control @error('tuoi') is-invalid @enderror"
                   value="{{ old('tuoi') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Ngày sinh</label>
            <input type="date" name="ngaysinh" class="form-control @error('ngaysinh') is-invalid @enderror"
                   value="{{ old('ngaysinh') }}">
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
</div>
</body>
</html>
