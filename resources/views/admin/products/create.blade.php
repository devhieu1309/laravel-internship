@extends('admin.layouts.master')

@section('title', 'Thêm sản phẩm')

@section('content')

    <div class="container mt-4">

        <h2 class="mb-4 fw-bold">Thêm sản phẩm</h2>

        <div class="card shadow-sm" style="max-width: 600px;">
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Vui lòng kiểm tra lại thông tin!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="productForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               class="form-control @error('name') is-invalid @enderror" 
                               placeholder="Nhập tên sản phẩm" 
                               value="{{ old('name') }}"
                               minlength="3"
                               maxlength="255"
                               required>
                        <div class="invalid-feedback" id="name-error"></div>
                        @error('name')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label fw-semibold">Giá <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="price" 
                               id="price"
                               class="form-control @error('price') is-invalid @enderror" 
                               placeholder="Nhập giá sản phẩm" 
                               value="{{ old('price') }}"
                               min="0"
                               max="999999999"
                               step="0.01"
                               required>
                        <div class="invalid-feedback" id="price-error"></div>
                        @error('price')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Mô tả sản phẩm <span class="text-danger">*</span></label>
                        <textarea name="description" 
                                  id="description"
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="4" 
                                  placeholder="Nhập mô tả sản phẩm"
                                  minlength="10"
                                  maxlength="2000"
                                  required>{{ old('description') }}</textarea>
                        <div class="invalid-feedback" id="description-error"></div>
                        @error('description')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                            <i class="bi bi-check-lg"></i> Thêm sản phẩm
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary px-4">
                            <i class="bi bi-x-lg"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        // Client-side validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('productForm');
            const nameInput = document.getElementById('name');
            const priceInput = document.getElementById('price');
            const descriptionInput = document.getElementById('description');
            const descriptionCount = document.getElementById('description-count');
            const submitBtn = document.getElementById('submitBtn');

            // Update description character count
            if (descriptionInput && descriptionCount) {
                descriptionInput.addEventListener('input', function() {
                    const length = this.value.length;
                    descriptionCount.textContent = length;
                    
                    if (length < 10) {
                        descriptionCount.classList.add('text-danger');
                        descriptionCount.classList.remove('text-success');
                    } else if (length > 2000) {
                        descriptionCount.classList.add('text-danger');
                        descriptionCount.classList.remove('text-success');
                    } else {
                        descriptionCount.classList.remove('text-danger');
                        descriptionCount.classList.add('text-success');
                    }
                });
                
                // Initialize count
                descriptionCount.textContent = descriptionInput.value.length;
            }

            // Real-time validation
            function validateField(input, errorElement) {
                const value = input.value.trim();
                let isValid = true;
                let errorMessage = '';

                // Remove previous error classes
                input.classList.remove('is-invalid', 'is-valid');

                if (input === nameInput) {
                    if (!value) {
                        errorMessage = 'Tên sản phẩm không được để trống.';
                        isValid = false;
                    } else if (value.length < 3) {
                        errorMessage = 'Tên sản phẩm phải có ít nhất 3 ký tự.';
                        isValid = false;
                    } else if (value.length > 255) {
                        errorMessage = 'Tên sản phẩm không được vượt quá 255 ký tự.';
                        isValid = false;
                    }
                } else if (input === priceInput) {
                    const price = parseFloat(value);
                    if (!value) {
                        errorMessage = 'Giá sản phẩm không được để trống.';
                        isValid = false;
                    } else if (isNaN(price)) {
                        errorMessage = 'Giá sản phẩm phải là số.';
                        isValid = false;
                    } else if (price < 0) {
                        errorMessage = 'Giá sản phẩm phải lớn hơn hoặc bằng 0.';
                        isValid = false;
                    } else if (price > 999999999) {
                        errorMessage = 'Giá sản phẩm không được vượt quá 999,999,999.';
                        isValid = false;
                    }
                } else if (input === descriptionInput) {
                    if (!value) {
                        errorMessage = 'Mô tả sản phẩm không được để trống.';
                        isValid = false;
                    } else if (value.length < 10) {
                        errorMessage = 'Mô tả sản phẩm phải có ít nhất 10 ký tự.';
                        isValid = false;
                    } else if (value.length > 2000) {
                        errorMessage = 'Mô tả sản phẩm không được vượt quá 2000 ký tự.';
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

            // Add event listeners for real-time validation
            [nameInput, priceInput, descriptionInput].forEach(input => {
                if (input) {
                    const errorElement = document.getElementById(input.id + '-error');
                    
                    input.addEventListener('blur', function() {
                        validateField(input, errorElement);
                    });

                    input.addEventListener('input', function() {
                        // Clear error on input, but don't show success until blur
                        if (this.classList.contains('is-invalid')) {
                            this.classList.remove('is-invalid');
                            if (errorElement) errorElement.textContent = '';
                        }
                    });
                }
            });

            // Form submission validation
            form.addEventListener('submit', function(e) {
                let isFormValid = true;
                const errorElements = {
                    name: document.getElementById('name-error'),
                    price: document.getElementById('price-error'),
                    description: document.getElementById('description-error')
                };

                // Validate all fields
                if (!validateField(nameInput, errorElements.name)) {
                    isFormValid = false;
                }
                if (!validateField(priceInput, errorElements.price)) {
                    isFormValid = false;
                }
                if (!validateField(descriptionInput, errorElements.description)) {
                    isFormValid = false;
                }

                if (!isFormValid) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Focus on first invalid field
                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                } else {
                    // Disable submit button to prevent double submission
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
                }
            });
        });
    </script>
    @endpush

@endsection