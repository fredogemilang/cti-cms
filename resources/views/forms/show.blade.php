<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $form->name }}</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f8f9fa;
            color: #212529;
            line-height: 1.5;
            margin: 0;
            padding: 40px 16px;
        }
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .form-card {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 40px;
        }
        .form-title {
            color: #212529;
            margin: 0 0 10px;
            font-size: 1.85rem;
            font-weight: 700;
        }
        .form-description {
            color: #6c757d;
            margin: 0 0 30px;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-left: -8px;
            margin-right: -8px;
        }
        .row > [class*="col-"] {
            padding-left: 8px;
            padding-right: 8px;
            width: 100%;
        }
        .g-2 {
            row-gap: 8px;
        }
        @media (min-width: 768px) {
            .col-md-6 { width: 50% !important; }
            .col-md-4 { width: 33.333333% !important; }
            .col-md-3 { width: 25% !important; }
        }
        .form-group, .mb-3 {
            margin-bottom: 18px;
        }
        .mb-0 { margin-bottom: 0; }
        .mb-1 { margin-bottom: 4px; }
        .mb-2 { margin-bottom: 8px; }
        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
        .mt-4 { margin-top: 24px; }
        .my-2 { margin-top: 8px; margin-bottom: 8px; }
        .my-4 { margin-top: 24px; margin-bottom: 24px; }
        .pt-4 { padding-top: 24px; }
        .border-top { border-top: 1px solid #dee2e6; }
        .text-center { text-align: center; }
        .d-flex { display: flex; }
        .align-items-start { align-items: flex-start; }
        .justify-content-between { justify-content: space-between; }
        .gap-1 { gap: 4px; }
        .gap-2\.5 { gap: 10px; }
        .shrink-0 { flex-shrink: 0; }
        .form-label {
            display: inline-block;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            display: block;
            width: 100%;
            padding: 10px 12px;
            font-size: 1rem;
            font-family: inherit;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 6px;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-control:focus, .form-select:focus {
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
        }
        .was-validated .form-control:invalid,
        .was-validated .form-select:invalid {
            border-color: #dc3545;
        }
        .form-range {
            width: 100%;
        }
        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .form-check-input {
            width: 16px;
            height: 16px;
            margin: 0;
            cursor: pointer;
        }
        .form-check-label {
            cursor: pointer;
        }
        .form-text, .help-text, .text-muted {
            font-size: 0.875rem;
            color: #6c757d;
        }
        .required-mark, .text-danger {
            color: #dc3545;
        }
        .text-warning {
            color: #f59e0b;
        }
        .btn {
            display: inline-block;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
            cursor: pointer;
            user-select: none;
            border: 1px solid transparent;
            padding: 10px 24px;
            font-size: 1rem;
            border-radius: 6px;
            transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
        }
        .btn-sm {
            padding: 4px 10px;
            font-size: 0.875rem;
        }
        .btn-primary, .btn-submit {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .btn-primary:hover, .btn-submit:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        .btn-outline-secondary { color: #6c757d; border-color: #6c757d; background: transparent; }
        .btn-outline-danger { color: #dc3545; border-color: #dc3545; background: transparent; }
        .btn-outline-warning { color: #d97706; border-color: #f59e0b; background: transparent; }
        .btn-outline-success { color: #198754; border-color: #198754; background: transparent; }
        .btn-outline-danger.active { color: #fff; background-color: #dc3545; }
        .btn-outline-warning.active { color: #fff; background-color: #f59e0b; }
        .btn-outline-success.active { color: #fff; background-color: #198754; }
        .alert {
            position: relative;
            padding: 14px 40px 14px 16px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 6px;
        }
        .alert-success {
            color: #0f5132;
            background-color: #d1e7dd;
            border-color: #badbcc;
        }
        .alert-danger {
            color: #842029;
            background-color: #f8d7da;
            border-color: #f5c2c7;
        }
        .btn-close {
            position: absolute;
            top: 12px;
            right: 12px;
            background: transparent;
            border: 0;
            font-size: 1.25rem;
            line-height: 1;
            color: inherit;
            opacity: 0.6;
            cursor: pointer;
        }
        .btn-close::before {
            content: "×";
        }
        .btn-close:hover {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-card">
            <h1 class="form-title">{{ $form->name }}</h1>
            
            @if($form->description)
            <p class="form-description">{{ $form->description }}</p>
            @endif

            @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible" role="alert">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            {!! $form->renderForm(['class' => 'needs-validation', 'novalidate' => true, 'enctype' => 'multipart/form-data']) !!}
        </div>

        <div class="text-center mt-4">
            <small class="text-muted">
                {{ setting('site_name', config('app.name')) }}
            </small>
        </div>
    </div>

    <script>
        (function() {
            'use strict';

            // Safe same-origin redirect helper preventing open redirects and javascript: URIs
            window.safeInternalRedirect = function(targetUrl) {
                if (!targetUrl || typeof targetUrl !== 'string') return;
                const trimmed = targetUrl.trim();
                if (!trimmed || trimmed.startsWith('//') || trimmed.startsWith('/\\')) return;
                try {
                    const resolved = new URL(trimmed, window.location.origin);
                    if (
                        resolved.origin === window.location.origin &&
                        (resolved.protocol === 'http:' || resolved.protocol === 'https:')
                    ) {
                        window.location.href = resolved.href;
                    }
                } catch (e) {
                    // Reject malformed redirect URLs
                }
            };

            // Dismissible alert buttons
            document.querySelectorAll('.btn-close').forEach(btn => {
                btn.addEventListener('click', function() {
                    const alertBox = this.closest('.alert');
                    if (alertBox) alertBox.remove();
                });
            });

            // Client-side HTML5 form validation
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
