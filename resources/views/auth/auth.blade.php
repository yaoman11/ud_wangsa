<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f6f5f7;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .auth-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25),
                0 10px 10px rgba(0, 0, 0, 0.22);
            position: relative;
            overflow: hidden;
            width: 768px;
            max-width: 100%;
            min-height: 480px;
        }

        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        .sign-in-container {
            left: 0;
            width: 50%;
            z-index: 2;
        }

        .sign-up-container {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
        }

        .auth-container.right-panel-active .sign-in-container {
            transform: translateX(100%);
        }

        .auth-container.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
        }

        form {
            background: #fff;
            display: flex;
            flex-direction: column;
            padding: 0 50px;
            justify-content: center;
            align-items: center;
            height: 100%;
            text-align: center;
        }

        /* Register form needs scroll due to many fields */
        #registerForm {
            justify-content: flex-start;
            padding-top: 20px;
            padding-bottom: 20px;
            overflow-y: auto;
        }

        input {
            background: #eee;
            border: none;
            padding: 12px 15px;
            margin: 8px 0;
            width: 100%;
        }

        button {
            border-radius: 20px;
            border: 1px solid #ff4b2b;
            background: #ff4b2b;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            padding: 12px 45px;
            letter-spacing: 1px;
            transition: background 0.3s ease-in-out;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #ff3a1f;
        }

        button.ghost {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
        }

        h1 {
            font-weight: 800;
            font-size: 24px;
            margin-bottom: 10px;
        }

        p {
            font-size: 14px;
            line-height: 1.4;
        }

        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }

        .overlay {
            background: #ff416c;
            background: linear-gradient(to right, #ff4b2b, #ff416c);
            color: #fff;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .auth-container.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }

        .auth-container.right-panel-active .overlay {
            transform: translateX(50%);
        }

        .overlay-panel {
            position: absolute;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 0 40px;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
        }

        .overlay-left {
            transform: none;
            left: 0;
        }

        .overlay-right {
            right: 0;
            transform: none;
        }

        /* Error message styling */
        .error-message {
            background: #ffe0e0;
            color: #c00;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 12px;
            width: 100%;
            margin-bottom: 10px;
            display: none;
            text-align: left;
        }

        .error-message.show {
            display: block;
        }

        /* Success message styling */
        .success-message {
            background: #e0ffe0;
            color: #080;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 12px;
            width: 100%;
            margin-bottom: 10px;
            display: none;
            text-align: left;
        }

        .success-message.show {
            display: block;
        }
    </style>
</head>

<body>
    <div class="auth-container" id="container">
        <div class="form-container sign-up-container">
            @include('auth.register')
        </div>
        <div class="form-container sign-in-container">
            @include('auth.login')
        </div>
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome Back!</h1>
                    <p>To keep connected, please login with your personal info</p>
                    <button type="button" class="ghost" id="signIn">Sign In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Hello, Friend!</h1>
                    <p>Enter your personal details and start journey with us</p>
                    <button type="button" class="ghost" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');

        signUpButton.addEventListener('click', () => container.classList.add("right-panel-active"));
        signInButton.addEventListener('click', () => container.classList.remove("right-panel-active"));

        // Handle Login Form dengan AJAX
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const errorDiv = document.getElementById('loginError');
            errorDiv.classList.remove('show');
            
            const formData = new FormData(this);
            
            fetch('{{ route("login") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    errorDiv.innerHTML = data.message;
                    errorDiv.classList.add('show');
                }
            })
            .catch(error => {
                errorDiv.innerHTML = 'Terjadi kesalahan, silakan coba lagi.';
                errorDiv.classList.add('show');
            });
        });

        // Handle Register Form dengan AJAX
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const errorDiv = document.getElementById('registerError');
            const successDiv = document.getElementById('registerSuccess');
            errorDiv.classList.remove('show');
            successDiv.classList.remove('show');
            
            const formData = new FormData(this);
            
            fetch('{{ route("register") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    successDiv.innerHTML = data.message;
                    successDiv.classList.add('show');
                    document.getElementById('registerForm').reset();
                    // Switch to login panel after 2 seconds
                    setTimeout(() => {
                        container.classList.remove("right-panel-active");
                        successDiv.classList.remove('show');
                    }, 2000);
                } else {
                    errorDiv.innerHTML = data.message;
                    errorDiv.classList.add('show');
                }
            })
            .catch(error => {
                errorDiv.innerHTML = 'Terjadi kesalahan, silakan coba lagi.';
                errorDiv.classList.add('show');
            });
        });
    </script>
</body>

</html>
