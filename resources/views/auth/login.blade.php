<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GDCT - Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="login-container">
        <header class="header-section text-center">
            <img src="{{ asset('logo/logo_390.png') }}" alt="logo" width="120px">
            <h1 class="main-title">GDCT-390</h1>
            <p class="sub-title" style="color: yellow">PHẦN MỀM GIÁO DỤC CHÍNH TRỊ</p>
        </header>

        <main class="login-card">
            <!-- Hiển thị lỗi chung -->
            @if ($errors->any())
                <div
                    style="color: #ffc107; background: rgba(0,0,0,0.5); padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.8rem;">
                    <i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label for="username">TÀI KHOẢN QUÂN NHÂN</label>
                    <div class="input-wrapper @error('username') border-danger @enderror">
                        <i class="fa-regular fa-user"></i>
                        <input type="text" name="username" id="username" value="{{ old('username') }}"
                            placeholder="Nhập ID quân nhân" required autofocus>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">MẬT KHẨU</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label style="color: white; font-size: 0.8rem; cursor: pointer;">
                        <input type="checkbox" name="remember"> Duy trì đăng nhập
                    </label>
                </div>

                <button type="submit" class="btn-authenticate">ĐĂNG NHẬP</button>
            </form>
        </main>

        <footer class="footer-text" style="color: yellow">
            CHỈ NHÂN VIÊN ĐƯỢC ỦY QUYỀN <br> TẤT CẢ TRUY CẬP ĐƯỢC GIÁM SÁT
        </footer>
    </div>
</body>

</html>
@include('auth.login_lib')
