<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CMH Medical College Lahore - Reset Password</title>
    <link rel="preconnect" href="{{ config('app.url') }}">
    @vite('resources/js/reset.js')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 50%, #f5f7fa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(139, 38, 33, 0.05) 0%, transparent 70%);
            border-radius: 50%;
            top: -250px;
            right: -250px;
            animation: float 20s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(139, 38, 33, 0.03) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -200px;
            left: -200px;
            animation: float 15s ease-in-out infinite reverse;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            50% {
                transform: translate(30px, -30px) rotate(180deg);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #app {
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .login-container {
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            animation: fadeInUp 0.6s ease-out;
        }

        .login-logo-1 {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem 2rem 0.5rem 2rem;
            margin: 0;
        }

        .logo {
            width: 120px;
            height: auto;
            filter: drop-shadow(0 2px 8px rgba(139, 38, 33, 0.15));
            transition: transform 0.3s ease;
            display: block;
            margin: 0 auto;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(139, 38, 33, 0.15);
        }

        .login-card-header {
            background: linear-gradient(135deg, #8b2621 0%, #6e1e1a 100%);
            padding: 0.75rem 2rem 1.25rem 2rem;
            text-align: center;
            color: white;
        }

        .login-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.25rem 0;
            color: white;
        }

        .login-box-msg {
            font-size: 0.875rem;
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 400;
        }

        .login-card-body {
            padding: 1.5rem 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            font-size: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            color: #495057;
        }

        .form-input:focus {
            outline: none;
            border-color: #8b2621;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(139, 38, 33, 0.1);
        }

        .form-input.is-invalid {
            border-color: #dc3545;
            background-color: #fff5f5;
        }

        .form-input::placeholder {
            color: #adb5bd;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            pointer-events: none;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-input:focus+.input-icon {
            color: #8b2621;
        }

        .input-icon svg {
            width: 100%;
            height: 100%;
        }

        .error-message {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #dc3545;
        }

        .error-message svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .success-message {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 12px;
            color: #155724;
            margin-bottom: 1.25rem;
        }

        .success-message svg {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .success-message strong {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .success-message p {
            margin: 0;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .back-to-login {
            text-align: center;
            margin-top: 1.25rem;
        }

        .forgot-password-link {
            font-size: 0.875rem;
            color: #8b2621;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .forgot-password-link:hover {
            color: #6e1e1a;
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            padding: 0.875rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg, #8b2621 0%, #6e1e1a 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 38, 33, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .login-button:hover:not(:disabled) {
            background: linear-gradient(135deg, #6e1e1a 0%, #5a1815 100%);
            box-shadow: 0 6px 20px rgba(139, 38, 33, 0.4);
            transform: translateY(-2px);
        }

        .login-button:active:not(:disabled) {
            transform: translateY(0);
        }

        .login-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .login-button svg {
            width: 18px;
            height: 18px;
        }

        .login-button .spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #6c757d;
            font-size: 0.875rem;
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .login-container {
                padding: 1rem;
            }

            .login-card-header {
                padding: 1.5rem;
            }

            .login-title {
                font-size: 1.25rem;
            }

            .login-card-body {
                padding: 1.5rem;
            }

            .logo {
                width: 100px;
            }

            .login-logo-1 {
                padding: 1rem 1.5rem 0.5rem 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div id="app" data-email="{{ $request->input('email', '') }}" data-token="{{ $request->route('token', '') }}">
    </div>
    <script>
        // Pass email and token to Vue component via window
        window.resetPasswordData = {
            email: "{{ $request->input('email', '') }}",
            token: "{{ $request->route('token', '') }}"
        };
    </script>
</body>

</html>