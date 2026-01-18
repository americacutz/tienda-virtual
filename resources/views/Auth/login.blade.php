<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8e4ed, #f1c6d7);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            max-width: 1200px;
            padding: 0 15px;
        }

        .login-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .logo-container {
            background-color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .logo-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(216, 63, 135, 0.1), rgba(241, 198, 215, 0.3));
            z-index: 0;
        }

        .logo-image {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 500px;
            transition: all 0.5s ease;
        }

        .logo-image:hover {
            transform: scale(1.05);
        }

        .form-container {
            padding: 3rem;
        }

        .form-title {
            color: #d83f87;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
        }

        .form-title:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background: linear-gradient(90deg, #d83f87, #f1c6d7);
            bottom: -10px;
            left: 0;
            border-radius: 10px;
        }

        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-control {
            border: 2px solid #f1c6d7;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(216, 63, 135, 0.25);
            border-color: #d83f87;
        }

        .btn-login {
            background: linear-gradient(135deg, #d83f87, #a8216b);
            border: none;
            border-radius: 30px;
            color: white;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 12px 30px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(216, 63, 135, 0.4);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #a8216b, #d83f87);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(216, 63, 135, 0.6);
        }

        .register-link {
            color: #d83f87;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .register-link:hover {
            color: #a8216b;
            text-decoration: underline;
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #d83f87;
            cursor: pointer;
            z-index: 10;
        }

        .social-login {
            margin-top: 2rem;
            text-align: center;
        }

        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin: 0 10px;
            font-size: 1.2rem;
            color: white;
            transition: all 0.3s ease;
        }

        .social-btn:hover {
            transform: translateY(-3px);
        }

        .facebook {
            background: #3b5998;
        }

        .google {
            background: #db4437;
        }

        .separator {
            display: flex;
            align-items: center;
            margin: 2rem 0;
        }

        .separator-line {
            flex: 1;
            height: 1px;
            background-color: #f1c6d7;
        }

        .separator-text {
            padding: 0 15px;
            color: #a8216b;
            font-weight: 500;
        }

        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .remember-me input {
            margin-right: 8px;
        }

        .form-check-label {
            color: #a8216b;
            font-weight: 500;
        }

        @media (max-height: 800px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-card">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 logo-container">
                    <img src="/images/logo_001.png" alt="Logo" class="logo-image" />
                </div>
                <div class="col-md-6 form-container">
                    <h3 class="form-title text-center">INICIAR SESIÓN</h3>
                    
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="form-floating">
                            <input type="email" id="email" class="form-control" name="email" placeholder="Correo Electrónico" required />
                            <label for="email"><i class="fas fa-envelope me-2"></i>Correo Electrónico</label>
                        </div>
                        
                        <div class="form-floating input-with-icon">
                            <input type="password" id="password" class="form-control" name="password" placeholder="Contraseña" required />
                            <label for="password"><i class="fas fa-lock me-2"></i>Contraseña</label>
                            <span class="input-icon" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </span>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i>Ingresar
                            </button>
                        </div>
                        
                        <div class="text-center mt-4">
                            <span>¿No tienes una cuenta? </span>
                            <a href="{{ route('register') }}" class="register-link">Regístrate aquí</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>