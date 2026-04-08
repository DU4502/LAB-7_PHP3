<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập Sinh Viên</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5" style="max-width:600px">
    <h3 class="mb-4">Nhập Thông Tin Sinh Viên</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('sv_store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="masv" class="form-control @error('masv') is-invalid @enderror"
                   value="{{ old('masv') }}">
            @error('masv')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" name="hoten" class="form-control @error('hoten') is-invalid @enderror"
                   value="{{ old('hoten') }}">
            @error('hoten')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tuổi</label>
            <input type="number" name="tuoi" class="form-control @error('tuoi') is-invalid @enderror"
                   value="{{ old('tuoi') }}">
            @error('tuoi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Ngày sinh</label>
            <input type="date" name="ngaysinh" class="form-control @error('ngaysinh') is-invalid @enderror"
                   value="{{ old('ngaysinh') }}">
            @error('ngaysinh')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">CMND (9 chữ số)</label>
            <input type="text" name="cmnd" class="form-control @error('cmnd') is-invalid @enderror"
                   value="{{ old('cmnd') }}">
            @error('cmnd')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
</div>
</body>
</html>
