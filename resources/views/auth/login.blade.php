<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Đăng nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary mb-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                            </h2>
                            <p class="text-muted">Chào mừng bạn trở lại!</p>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form id="loginForm" action="{{ route('login') }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           name="email" 
                                           id="email"
                                           class="form-control @error('email') is-invalid @enderror" 
                                           placeholder="Nhập email của bạn"
                                           value="{{ old('email') }}"
                                           autocomplete="email"
                                           required>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block" id="email-error">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @else
                                    <div class="invalid-feedback" id="email-error"></div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">
                                    Mật khẩu <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" 
                                           name="password" 
                                           id="password"
                                           class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="Nhập mật khẩu"
                                           autocomplete="current-password"
                                           minlength="6"
                                           required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye" id="eyeIcon"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block" id="password-error">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @else
                                    <div class="invalid-feedback" id="password-error"></div>
                                @enderror
                            </div>

                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="remember" 
                                           id="remember"
                                           value="1"
                                           {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        Ghi nhớ đăng nhập
                                    </label>
                                </div>
                                <a href="#" class="text-decoration-none small">Quên mật khẩu?</a>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                                </button>
                            </div>

                            <div class="text-center">
                                <p class="mb-0">
                                    Chưa có tài khoản?
                                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Đăng ký ngay</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');
            const submitBtn = document.getElementById('submitBtn');

            // Toggle password visibility
            if (togglePasswordBtn) {
                togglePasswordBtn.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    eyeIcon.classList.toggle('bi-eye');
                    eyeIcon.classList.toggle('bi-eye-slash');
                });
            }

            // Real-time validation
            function validateField(input, errorElement) {
                const value = input.value.trim();
                let isValid = true;
                let errorMessage = '';

                input.classList.remove('is-invalid', 'is-valid');

                if (input === emailInput) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!value) {
                        errorMessage = 'Email không được để trống.';
                        isValid = false;
                    } else if (!emailRegex.test(value)) {
                        errorMessage = 'Email không hợp lệ.';
                        isValid = false;
                    } else if (value.length > 255) {
                        errorMessage = 'Email không được vượt quá 255 ký tự.';
                        isValid = false;
                    }
                } else if (input === passwordInput) {
                    if (!value) {
                        errorMessage = 'Mật khẩu không được để trống.';
                        isValid = false;
                    } else if (value.length < 6) {
                        errorMessage = 'Mật khẩu phải có ít nhất 6 ký tự.';
                        isValid = false;
                    }
                }

                if (isValid) {
                    input.classList.add('is-valid');
                    errorElement.textContent = '';
                } else {
                    input.classList.add('is-invalid');
                    errorElement.textContent = errorMessage;
                }

                return isValid;
            }

            // Initialize error display for server-side errors
            function initializeServerErrors() {
                [emailInput, passwordInput].forEach(input => {
                    const errorElement = document.getElementById(input.id + '-error');
                    if (errorElement && errorElement.textContent.trim() && input.classList.contains('is-invalid')) {
                        // Server error already displayed, keep it
                        return;
                    }
                });
            }

            // Add event listeners
            [emailInput, passwordInput].forEach(input => {
                if (input) {
                    const errorElement = document.getElementById(input.id + '-error');
                    
                    input.addEventListener('blur', function() {
                        validateField(input, errorElement);
                    });

                    input.addEventListener('input', function() {
                        // Only clear if it's a client-side error (not server-side)
                        if (this.classList.contains('is-invalid') && errorElement && !errorElement.classList.contains('d-block')) {
                            this.classList.remove('is-invalid');
                            if (errorElement) {
                                errorElement.textContent = '';
                                errorElement.classList.remove('d-block');
                            }
                        }
                    });
                }
            });

            // Initialize on page load
            initializeServerErrors();

            // Form submission validation
            form.addEventListener('submit', function(e) {
                let isFormValid = true;
                const errorElements = {
                    email: document.getElementById('email-error'),
                    password: document.getElementById('password-error')
                };

                if (!validateField(emailInput, errorElements.email)) {
                    isFormValid = false;
                }
                if (!validateField(passwordInput, errorElements.password)) {
                    isFormValid = false;
                }

                if (!isFormValid) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                } else {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
                }
            });
        });
    </script>
</body>

</html>
