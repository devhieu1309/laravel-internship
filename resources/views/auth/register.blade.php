<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Đăng ký</title>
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
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary mb-2">
                                <i class="bi bi-person-plus me-2"></i>Đăng ký
                            </h2>
                            <p class="text-muted">Tạo tài khoản mới để bắt đầu</p>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong><i class="bi bi-exclamation-triangle me-2"></i>Vui lòng kiểm tra lại thông tin!</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form id="registerForm" action="{{ route('register') }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    Họ và tên <span class="text-danger">*</span>
                                </label>
                                <div class="input-group @error('name') is-invalid @enderror">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" 
                                           name="name" 
                                           id="name"
                                           class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="Nhập họ và tên"
                                           value="{{ old('name') }}"
                                           minlength="2"
                                           maxlength="255"
                                           autocomplete="name"
                                           required>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback d-block" id="name-error">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @else
                                    <div class="invalid-feedback" id="name-error"></div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <div class="input-group @error('email') is-invalid @enderror">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           name="email" 
                                           id="email"
                                           class="form-control @error('email') is-invalid @enderror" 
                                           placeholder="Nhập email của bạn"
                                           value="{{ old('email') }}"
                                           maxlength="255"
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
                                <div class="input-group @error('password') is-invalid @enderror">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" 
                                           name="password" 
                                           id="password"
                                           class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)"
                                           minlength="6"
                                           maxlength="255"
                                           autocomplete="new-password"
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
                                @if(!$errors->has('password'))
                                    <small class="form-text text-muted">
                                        <i class="bi bi-info-circle me-1"></i>Mật khẩu phải có ít nhất 6 ký tự
                                    </small>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">
                                    Xác nhận mật khẩu <span class="text-danger">*</span>
                                </label>
                                <div class="input-group @error('password_confirmation') is-invalid @enderror">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input type="password" 
                                           name="password_confirmation" 
                                           id="password_confirmation"
                                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                                           placeholder="Nhập lại mật khẩu"
                                           minlength="6"
                                           maxlength="255"
                                           autocomplete="new-password"
                                           required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirmation">
                                        <i class="bi bi-eye" id="eyeIconConfirmation"></i>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <div class="invalid-feedback d-block" id="password_confirmation-error">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @else
                                    <div class="invalid-feedback" id="password_confirmation-error"></div>
                                @enderror
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                    <i class="bi bi-person-plus me-2"></i>Đăng ký
                                </button>
                            </div>

                            <div class="text-center">
                                <p class="mb-0">
                                    Đã có tài khoản?
                                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Đăng nhập ngay</a>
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
            const form = document.getElementById('registerForm');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const togglePasswordConfirmationBtn = document.getElementById('togglePasswordConfirmation');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeIconConfirmation = document.getElementById('eyeIconConfirmation');
            const submitBtn = document.getElementById('submitBtn');

            // Toggle password visibility
            function setupPasswordToggle(button, input, icon) {
                if (button && input && icon) {
                    button.addEventListener('click', function() {
                        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                        input.setAttribute('type', type);
                        icon.classList.toggle('bi-eye');
                        icon.classList.toggle('bi-eye-slash');
                    });
                }
            }

            setupPasswordToggle(togglePasswordBtn, passwordInput, eyeIcon);
            setupPasswordToggle(togglePasswordConfirmationBtn, passwordConfirmationInput, eyeIconConfirmation);

            // Real-time validation
            function validateField(input, errorElement) {
                const value = input.value.trim();
                let isValid = true;
                let errorMessage = '';

                input.classList.remove('is-invalid', 'is-valid');

                if (input === nameInput) {
                    if (!value) {
                        errorMessage = 'Họ và tên không được để trống.';
                        isValid = false;
                    } else if (value.length < 2) {
                        errorMessage = 'Họ và tên phải có ít nhất 2 ký tự.';
                        isValid = false;
                    } else if (value.length > 255) {
                        errorMessage = 'Họ và tên không được vượt quá 255 ký tự.';
                        isValid = false;
                    }
                } else if (input === emailInput) {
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
                    } else if (value.length > 255) {
                        errorMessage = 'Mật khẩu không được vượt quá 255 ký tự.';
                        isValid = false;
                    }
                } else if (input === passwordConfirmationInput) {
                    if (!value) {
                        errorMessage = 'Xác nhận mật khẩu không được để trống.';
                        isValid = false;
                    } else if (value !== passwordInput.value) {
                        errorMessage = 'Mật khẩu xác nhận không khớp.';
                        isValid = false;
                    }
                }

                if (isValid) {
                    input.classList.add('is-valid');
                    input.classList.remove('is-invalid');
                    if (errorElement) {
                        errorElement.textContent = '';
                        errorElement.classList.remove('d-block');
                    }
                } else {
                    input.classList.add('is-invalid');
                    input.classList.remove('is-valid');
                    if (errorElement) {
                        errorElement.textContent = errorMessage;
                        errorElement.classList.add('d-block');
                    }
                }

                return isValid;
            }

            // Validate password confirmation when password changes
            passwordInput.addEventListener('input', function() {
                if (passwordConfirmationInput.value) {
                    const errorElement = document.getElementById('password_confirmation-error');
                    validateField(passwordConfirmationInput, errorElement);
                }
            });

            // Initialize error display for server-side errors
            function initializeServerErrors() {
                [nameInput, emailInput, passwordInput, passwordConfirmationInput].forEach(input => {
                    const errorElement = document.getElementById(input.id + '-error');
                    if (errorElement && errorElement.textContent.trim() && input.classList.contains('is-invalid')) {
                        // Server error already displayed, keep it
                        return;
                    }
                });
            }

            // Add event listeners
            [nameInput, emailInput, passwordInput, passwordConfirmationInput].forEach(input => {
                if (input) {
                    const errorElement = document.getElementById(input.id + '-error');
                    
                    // Validate on blur
                    input.addEventListener('blur', function() {
                        validateField(input, errorElement);
                    });

                    // Real-time validation for email (validate while typing)
                    if (input === emailInput) {
                        let validationTimeout;
                        input.addEventListener('input', function() {
                            clearTimeout(validationTimeout);
                            
                            // Clear previous error if it's client-side
                            if (this.classList.contains('is-invalid') && errorElement && !errorElement.classList.contains('d-block')) {
                                this.classList.remove('is-invalid');
                                if (errorElement) {
                                    errorElement.textContent = '';
                                    errorElement.classList.remove('d-block');
                                }
                            }
                            
                            // Validate after user stops typing (debounce)
                            validationTimeout = setTimeout(() => {
                                if (this.value.trim()) {
                                    validateField(input, errorElement);
                                }
                            }, 500);
                        });
                    } else {
                        // For other fields, just clear error on input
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
                }
            });

            // Initialize on page load
            initializeServerErrors();

            // Form submission validation
            form.addEventListener('submit', function(e) {
                let isFormValid = true;
                const errorElements = {
                    name: document.getElementById('name-error'),
                    email: document.getElementById('email-error'),
                    password: document.getElementById('password-error'),
                    password_confirmation: document.getElementById('password_confirmation-error')
                };

                if (!validateField(nameInput, errorElements.name)) {
                    isFormValid = false;
                }
                if (!validateField(emailInput, errorElements.email)) {
                    isFormValid = false;
                }
                if (!validateField(passwordInput, errorElements.password)) {
                    isFormValid = false;
                }
                if (!validateField(passwordConfirmationInput, errorElements.password_confirmation)) {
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
