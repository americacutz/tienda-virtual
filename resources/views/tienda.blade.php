<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', 'Arial', sans-serif;
            background-color: #fdf2f8;
        }

        .producto {
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            border-radius: 12px;
            overflow: hidden;
        }

        .producto:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.15);
        }

        .imagen-container {
            height: 280px; /* Imagen más grande */
            overflow: hidden;
        }

        .descripcion {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            height: 2.5rem;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
        }

        .producto-info {
            display: flex;
            flex-direction: column;
            flex: 1;
            justify-content: space-between;
        }

        .producto-footer {
            margin-top: auto;
            width: 100%;
        }

        .producto-contenido {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 1rem;
        }

        .precio {
            margin-bottom: 0.75rem;
        }

        /* Estilos Bilingües */
        .bilingual-text {
            display: flex;
            flex-direction: column;
        }

        .bilingual-text .spanish {
            font-weight: bold;
        }

        .bilingual-text .maya {
            color: #ffff;
            font-size: 0.8em;
            margin-top: 2px;
            font-style: italic;
        }
        
        /* Nuevo Banner */
        .banner {
            background: linear-gradient(to right, #db2777, #ec4899);
            box-shadow: 0 4px 12px rgba(219, 39, 119, 0.3);
        }
        
        /* Botones */
        .btn-primary {
            background-color: #db2777;
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        /*boton de categorias*/
        .btn-primary:hover { 
            background-color: #db2777;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(219, 39, 119, 0.3);
        }
        
        .btn-outline {
            background-color: transparent;
            color: #ec4899;
            border: 2px solid #ec4899;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            background-color: #ec4899;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(219, 39, 119, 0.2);
        }
        
        /* Categorías */
        .categoria-btn {
            display: block;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }
        
        .categoria-btn:hover, .categoria-btn.active {
            background-color: #fce7f3;
            border-left: 3px solid #ec4899;
        }
        
        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
    </style>
</head>
<body class="bg-pink-50">

    <!-- Banner superior rediseñado -->
<div class="banner text-white p-4 sticky top-0 z-10">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto">
                <h1 class="text-lg font-bold">Tienda Virtual <span class="text-black text-sm"></span></h1>
                    <span class="bilingual-text">
                    </span>
                </h1>
            </div>
            
            <div class="flex items-center space-x-4 ml-auto">
                
                <div class="flex items-center space-x-4 justify-start">

                <a href="{{ route('profile') }}" class="inline-block bg-white text-pink-600 py-2 px-4 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
                        <i class="fas fa-user mr-2"></i> 
                        <span class="bilingual-text hidden sm:block">
                            <span class="spanish">Perfil</span>
                        </span>
                    </a>


                    <!-- Nuevo botón para ir al catálogo de productos -->
                    <a href="{{ route('productos.index') }}" class="inline-block bg-white text-pink-600 py-2 px-4 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
                        <i class="fas fa-boxes mr-2"></i> 
                        <span class="bilingual-text hidden sm:block">
                            <span class="spanish">Mis Productos</span>
                            <span class="maya text-black font-normal">in co'ono</span>
                        </span>
                    </a>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-block bg-white text-pink-600 py-2 px-4 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
                            <i class="fas fa-sign-out-alt mr-2"></i> 
                            <span class="bilingual-text hidden sm:block">
                                <span class="spanish">Salir</span>
                                <span class="maya text-black font-normal">jóok'ol jóok'en</span>
                            </span>
                        </button>
                    </form>

                    <div class="flex items-center space-x-2">
                        <div class="hidden md:block">
                            <p class="font-semibold text-white text-right">
                                <span class="bilingual-text">
                                    <span class="spanish">{{ Auth::user()->nombre }} {{ Auth::user()->apellido }}</span>
                                </span>
                            </p>
                        </div>
                        <div class="profile-photo">
                            <img src="{{ $user && $user->photo ? asset('storage/' . $user->photo) : asset('images/profile.jpg') }}" 
                                alt="Foto de perfil / K'i'ik' táan" 
                                class="w-10 h-10 rounded-full object-cover border-2 border-white">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Contenido de la tienda -->
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-pink-600">
                <span class="bilingual-text">
                    <span class="spanish">Bienvenido a nuestra Tienda Virtual</span>
                    <span class="maya text-black font-normal">malo a ta'a tée tu'ux ku ko'onal ba'alob</span>
                </span>
            </h2>
        </div>

        <!-- Barra lateral de filtros y productos con diseño mejorado -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Filtros mejorados -->
            <div class="col-span-1">
                <div class="bg-white p-6 rounded-lg shadow-md sticky top-24">
                    <h5 class="font-bold text-xl mb-4 text-pink-600">
                        <span class="bilingual-text">
                            <span class="spanish">Categorías</span>
                            <span class="maya text-black font-normal">tsool</span>
                        </span>
                    </h5>

                    <form method="GET" action="{{ route('tienda') }}">
                        <div class="mb-4">
                            <select name="categoria" class="w-full p-3 border border-pink-200 rounded-md focus:ring focus:ring-pink-200 focus:outline-none">
                                <option value="">Todas las categorías</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ request('categoria') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="w-full btn-primary flex justify-center items-center py-3">
                            <i class="fas fa-filter mr-2"></i>
                            <span class="bilingual-text">
                                <span class="spanish">Filtrar</span>
                                <span class="maya block text-black font-normal">ch'aaj</span>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Productos mejorados con imágenes más grandes -->
            <div class="col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($productos as $index => $producto)
                    <div class="producto bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-all animate-fade-in h-full" style="animation-delay: {{ $index * 0.1 }}s">
                        <div class="imagen-container">
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-full h-full object-cover">
                        </div>
                        <div class="producto-contenido">
                            <h3 class="text-lg text-pink-600 font-semibold truncate mb-1">
                                <span class="bilingual-text">
                                    <span class="spanish">{{ $producto->nombre }}</span>
                                </span>
                            </h3>
                            
                            <p class="descripcion text-gray-600">
                                <span class="bilingual-text">
                                    <span class="spanish">{{ $producto->descripcion }}</span>
                                </span>
                            </p>

                            <div class="producto-info">
                                <p class="text-lg font-bold text-gray-900 precio flex items-center">
                                    <i class="fas fa-tag text-pink-500 mr-2"></i>
                                    <span class="bilingual-text">
                                        <span class="spanish">${{ $producto->precio }} MXN</span>
                                    </span>
                                </p>
                                <div class="producto-footer">
                                    <a href="{{ route('productos.show', $producto->id) }}" class="block w-full">
                                        <button class="bg-pink-600 text-white py-2 px-4 rounded-md text-sm hover:bg-pink-700 w-full flex items-center justify-center">
                                            <i class="fas fa-eye mr-2"></i>
                                            <span class="bilingual-text">
                                                <span class="spanish">Ver detalles</span>
                                                <span class="maya text-black font-normal">ko'ox il ba'ax ya'an</span>
                                            </span>
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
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