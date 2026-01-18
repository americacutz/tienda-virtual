<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8e4ed,hsl(336, 60.60%, 86.10%));
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
            padding: 0;
        }

        .main-container {
            padding: 2rem;
        }

        .card-registration {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card-registration:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .card-body {
            padding: 2.5rem;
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
            background: linear-gradient(90deg, #d83f87,#f1c6d7);
            bottom: -10px;
            left: 0;
            border-radius: 10px;
        }

        .form-label {
            color: #d83f87;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border: 2px solid #f1c6d7;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(216, 63, 135, 0.25);
            border-color: #d83f87;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #d83f87;
            z-index: 10;
        }

        .input-with-icon {
            padding-left: 3rem;
        }

        .btn-register {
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

        .btn-register:hover {
            background: linear-gradient(135deg, #a8216b, #d83f87);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(216, 63, 135, 0.6);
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
            width: 80%;
            max-width: 400px;
            transition: all 0.5s ease;
        }

        .logo-image:hover {
            transform: scale(1.05);
        }

        @media (max-width: 1200px) {
            .logo-container {
                height: 300px;
            }
        }

        .form-section {
            margin-bottom: 1.5rem;
        }

        .form-section-title {
            color: #a8216b;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-floating .form-control {
            padding-top: 1.625rem;
            padding-bottom: 0.625rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid main-container">
        <div class="row justify-content-center align-items-center">
            <div class="col-12 col-lg-10">
                <div class="card card-registration my-4">
                    <div class="row g-0">
                        <div class="col-xl-6 d-none d-xl-block">
                            <div class="logo-container">
                                <img src="/images/logo_001.png" alt="Logo" class="logo-image" />
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card-body">
                                <h3 class="form-title text-center">FORMULARIO DE REGISTRO</h3>
                                
                                <form action="{{ route('register') }}" method="POST">
                                    @csrf
                                    <div class="form-section">
                                        <h5 class="form-section-title"><i class="fas fa-user-circle me-2"></i>Información Personal</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text" id="nombre" class="form-control" name="nombre" value="{{ old('nombre') }}" placeholder="Nombre" required />
                                                    <label for="nombre">Nombre(s)</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text" id="apellido" class="form-control" name="apellido" value="{{ old('apellido') }}" placeholder="Apellido" required />
                                                    <label for="apellido">Apellido(s)</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-section">
                                        <h5 class="form-section-title"><i class="fas fa-envelope me-2"></i>Información de Contacto</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Email" required />
                                                    <label for="email">Email</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="password" id="password" class="form-control" name="password" placeholder="Contraseña" required />
                                                    <label for="password">Contraseña</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text" id="telefono" class="form-control" name="telefono" value="{{ old('telefono') }}" placeholder="Teléfono" required />
                                                    <label for="telefono">Teléfono</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text" id="direccion" class="form-control" name="direccion" value="{{ old('direccion') }}" placeholder="Dirección" required />
                                                    <label for="direccion">Dirección</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-section">
    <div class="row">
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" id="municipio" class="form-control" name="municipio" value="{{ old('municipio') }}" placeholder="Municipio" required />
                <label for="municipio">Municipio</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" id="ejido" class="form-control" name="ejido" value="{{ old('ejido') }}" placeholder="Ejido" required />
                <label for="ejido">Ejido</label>
            </div>
        </div>
    </div>
</div>


                                    <div class="d-grid gap-2 mt-4">
                                        <button type="submit" class="btn btn-register">
                                            <i class="fas fa-user-plus me-2"></i>Completar Registro
                                        </button>
                                    </div>

                                    <div class="text-center mt-4">
                            <span>Ya tengo una cuenta - </span>
                            <a href="{{ route('login') }}" class="register-link">Logearse</a>
                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>