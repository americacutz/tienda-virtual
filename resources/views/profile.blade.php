<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-color: #d81b60;
            --primary-dark: #c2185b;
            --primary-light: #f8bbd0;
            --primary-ultralight: #fce4ec;
            --accent-color: #ff4081;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f9f9f9;
            background-image: linear-gradient(135deg, #ffffff 0%, #fce4ec 100%);
            margin: 0;
            padding: 0;
            color: #333;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-container {
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(216, 27, 96, 0.12);
            overflow: hidden;
            border: 1px solid rgba(216, 27, 96, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(216, 27, 96, 0.15);
        }

        .profile-header {
            background: linear-gradient(45deg, var(--primary-dark), var(--accent-color));
            padding: 40px 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(45deg);
            pointer-events: none;
        }

        .profile-photo {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 6px solid white;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transition: all 0.4s ease;
            margin-bottom: 20px;
            position: relative;
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .profile-photo:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 35px rgba(216, 27, 96, 0.25);
        }

        .profile-photo:hover img {
            transform: scale(1.1);
        }

        .profile-photo::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            box-shadow: inset 0 0 15px rgba(0, 0, 0, 0.2);
            pointer-events: none;
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(216, 27, 96, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s ease;
            z-index: -1;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(216, 27, 96, 0.3);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-secondary {
            background-color: white;
            color: #555;
            border: 2px solid var(--primary-light);
            border-radius: 12px;
            padding: 13px 26px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .btn-secondary:hover {
            background-color: var(--primary-ultralight);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(216, 27, 96, 0.1);
            color: var(--primary-dark);
        }

        .info-card {
            background-color: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(216, 27, 96, 0.1);
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--accent-color));
        }

        .info-card:hover {
            box-shadow: 0 12px 25px rgba(216, 27, 96, 0.1);
            transform: translateY(-5px);
        }

        .info-label {
            font-weight: 700;
            color: var(--primary-color);
            display: block;
            margin-bottom: 6px;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            position: relative;
            padding-left: 22px;
        }

        .info-label::before {
            content: '\f101';
            font-family: 'Font Awesome 5 Free';
            position: absolute;
            left: 0;
            top: 0;
        }

        .info-value {
            font-size: 1.1rem;
            color: #444;
            margin-bottom: 20px;
            padding: 8px 12px;
            background-color: var(--primary-ultralight);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .info-value:hover {
            background-color: #f8d7e7;
            transform: translateX(5px);
        }

        .edit-form {
            display: none;
            padding: 35px;
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(216, 27, 96, 0.15);
            margin-top: 40px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(216, 27, 96, 0.1);
        }

        .edit-form::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: linear-gradient(45deg, transparent, var(--primary-ultralight));
            border-radius: 0 0 0 100%;
            pointer-events: none;
        }

        .edit-form h2 {
            font-size: 2rem;
            background: linear-gradient(to right, var(--primary-dark), var(--accent-color));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 30px;
            font-weight: 800;
            position: relative;
            display: inline-block;
        }

        .edit-form h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(to right, var(--primary-dark), var(--accent-color));
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #d81b60;
            transition: color 0.3s ease;
        }

        .form-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f9f9f9;
        }

        .form-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(216, 27, 96, 0.1);
            outline: none;
            background-color: white;
        }

        .form-input:focus + .form-label {
            color: var(--primary-color);
        }

        .form-input:hover {
            border-color: var(--primary-light);
        }

        .form-input[type="file"] {
            padding: 12px;
            border: 2px dashed var(--primary-light);
            background-color: var(--primary-ultralight);
            cursor: pointer;
        }

        .form-input[type="file"]:hover {
            background-color: #f8d7e7;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .header-logo {
            transition: transform 0.3s ease;
        }

        .header-logo:hover {
            transform: scale(1.05);
        }

        /* Animación para el formulario cuando aparece */
        @keyframes formAppear {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-appear {
            animation: formAppear 0.5s ease forwards;
        }

        /* Estilos para el encabezado */
        .page-header {
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        }

        /* Efecto de hover para los campos de información */
        .info-row {
            transition: all 0.3s ease;
        }

        .info-row:hover {
            background-color: var(--primary-ultralight);
            border-radius: 10px;
            padding: 5px;
            transform: translateX(5px);
        }
    </style>
</head>

<div class="bg-gradient-to-r from-pink-600 to-pink-500 text-white py-3 px-6 flex items-center justify-between sticky top-0 z-10 shadow-lg" style="backdrop-filter: blur(10px);">
    <!-- Logo y título -->
    <div class="flex items-center space-x-3">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto">
        <h1 class="text-lg font-bold">Tienda Virtual <span class="text-black text-sm"></span></h1>
    </div>

    <!-- Navegación y perfil -->
    <div class="flex items-center space-x-3">
    <a href="{{ route('tienda') }}" class="inline-block bg-white text-pink-600 py-2 px-6 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
                <i class="fas fa-store mr-2"></i> Tienda <span class="text-xs ml-1 text-black font-normal"> tu'ux quiucho co'ono</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-block bg-white text-pink-600 py-2 px-6 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
                            <i class="fas fa-sign-out-alt mr-2"></i> 
                            <span class="bilingual-text hidden sm:block">
                                <span class="spanish">Salir</span>
                                <span class="text-xs ml-1 text-black font-normal">jóok'ol jóok'en</span>
                            </span>
                        </button>
                    </form>

        <!-- Usuario y foto -->
        <div class="flex items-center space-x-2">
            <div class="flex flex-col items-end">
                <p class="font-semibold text-white text-sm">{{ Auth::user()->nombre }} {{ Auth::user()->apellido }}</p>
            </div>
            <img src="{{ $user && $user->photo ? asset('storage/' . $user->photo) : asset('images/profile.jpg') }}" 
                alt="Foto de perfil" 
                class="w-10 h-10 rounded-full object-cover border-2 border-white">
        </div>
    </div>
</div>


    <div class="container">
        <!-- Contenedor del Perfil -->
        <div class="profile-container">
            <div class="profile-header">
                <h1 class="text-4xl font-bold mb-3 page-header flex items-center">
                    <i class="fas fa-user-circle mr-3"></i>
                    ¡Hola, {{ $user->nombre }} {{ $user->apellido }}! / Bix a beel, {{ $user->nombre }} {{ $user->apellido }}!
                </h1>
                <p class="text-white opacity-90 text-lg ml-10">Aquí puedes ver y actualizar tu perfil /<span class="text-s ml-1 text-black font-normal"> we'ey puede ver a wilk a bejil</span></p>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Left column - Foto y acciones -->
                    <div class="md:col-span-1 flex flex-col items-center justify-start text-center bg-white p-6 rounded-xl shadow-sm border border-pink-100">
                    <div class="profile-photo mx-auto w-32 h-32 overflow-hidden rounded-full border-4 border-pink-500">
    <img class="w-full h-full object-cover" 
        src="{{ $user->photo ? asset('storage/' . $user->photo) : asset('images/profile.jpg') }}" 
        alt="Foto de perfil / K'i'ik' táan">
</div>
                        <h3 class="text-lg font-semibold mb-6 text-pink-600">{{ $user->nombre }} {{ $user->apellido }}</h3>

                        <button id="editProfileBtn" class="btn-primary w-full mb-5">
                            <i class="fas fa-edit mr-2"></i> Editar Perfil /<span class="text-s ml-1 text-black font-normal"> jelbes</span>
                        </button>
                        
                        <a href="{{ route('productos.index') }}" class="btn-primary w-full">
                            <i class="fas fa-box-open mr-2"></i> Mis Productos /<span class="text-s ml-1 text-black font-normal"> in co'ono</span>
                        </a>
                    </div>

                    <!-- Right column - Información del usuario -->
                    <div class="md:col-span-2">
                        <div class="info-card">
                            <h2 class="text-2xl font-bold mb-6 text-pink-600 flex items-center">
                                <i class="fas fa-info-circle mr-3"></i>
                                Información Personal /<span class="text-s ml-1 text-black font-normal">ts'aa t'aan</span>
                            </h2>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-envelope mr-2"></i>Correo Electrónico</span>
                                    <div class="info-value">{{ $user->email }}</div>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-phone mr-2"></i>Teléfono</span>
                                    <div class="info-value">{{ $user->telefono }}</div>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-map-marker-alt mr-2"></i>Dirección /<span class="text-s ml-1 text-black font-normal">u bejil</span></span>
                                    <div class="info-value">{{ $user->direccion }}</div>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-city mr-2"></i>Municipio /<span class="text-s ml-1 text-black font-normal">kaaj</span></span>
                                    <div class="info-value">{{ $user->municipio }}</div>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-home mr-2"></i>Ejido /<span class="text-s ml-1 text-black font-normal">u k'áaxil kaaj</span></span>
                                    <div class="info-value">{{ $user->ejido }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario para editar -->
        <div class="edit-form" id="editForm">
            <h2>Editar Perfil / jelbes</h2>
            
            <form action="{{ url('/profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="nombre" class="form-label"><i class="fas fa-user mr-2"></i>Nombre /<span class="text-s ml-1 text-black font-normal">k'aaba'</span></label>
                        <input type="text" id="nombre" name="nombre" value="{{ $user->nombre }}" required class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="apellido" class="form-label"><i class="fas fa-user mr-2"></i>Apellido /<span class="text-s ml-1 text-black font-normal">u k'aaba' chi'i'ibal</span></label>
                        <input type="text" id="apellido" name="apellido" value="{{ $user->apellido }}" required class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="telefono" class="form-label"><i class="fas fa-phone mr-2"></i>Teléfono /<span class="text-s ml-1 text-black font-normal">telefono</span></label>
                        <input type="text" id="telefono" name="telefono" value="{{ $user->telefono }}" required class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="direccion" class="form-label"><i class="fas fa-map-marker-alt mr-2"></i>Dirección /<span class="text-s ml-1 text-black font-normal">u bejil</span></label>
                        <input type="text" id="direccion" name="direccion" value="{{ $user->direccion }}" required class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="municipio" class="form-label"><i class="fas fa-city mr-2"></i>Municipio /<span class="text-s ml-1 text-black font-normal">kaaj</span></label>
                        <input type="text" id="municipio" name="municipio" value="{{ $user->municipio }}" required class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="ejido" class="form-label"><i class="fas fa-home mr-2"></i>Ejido /<span class="text-s ml-1 text-black font-normal">u k'áaxil kaaj</span></label>
                        <input type="text" id="ejido" name="ejido" value="{{ $user->ejido }}" required class="form-input">
                    </div>
                </div>
                
                <div class="form-group mt-4">
                    <label for="photo" class="form-label"><i class="fas fa-camera mr-2"></i>Foto de Perfil /<span class="text-s ml-1 text-black font-normal">oochel</span></label>
                    <input type="file" id="photo" name="photo" class="form-input">
                </div>
                
                <div class="flex justify-end space-x-4 mt-8">
                    <button type="button" id="cancelBtn" class="btn-secondary">
                        <i class="fas fa-times mr-2"></i> Cancelar / chaj
                    </button>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save mr-2"></i> Guardar / ta'ake
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('editProfileBtn').addEventListener('click', function() {
            const editForm = document.getElementById('editForm');
            editForm.style.display = 'block';
            editForm.classList.add('form-appear');
            // Smooth scroll to the form
            editForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        document.getElementById('cancelBtn').addEventListener('click', function() {
            document.getElementById('editForm').style.display = 'none';
        });
    </script>

        <!-- Footer -->
    <footer class="bg-pink-600 text-white py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4"></h3>
                    <p class="text-pink-100"></p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4"></h3>
                    <p class="flex items-center mb-2"></i></p>
                    <p class="flex items-center"></i></p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4"></h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-white hover:text-pink-200"></a>
                        <a href="#" class="text-white hover:text-pink-200"></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-pink-400 mt-8 pt-4 text-center text-pink-100">
                &copy; 2025 La Tienda. Todos los derechos reservados.
            </div>
        </div>
    </footer>

</body>
</html>