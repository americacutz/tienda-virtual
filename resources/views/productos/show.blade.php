<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-pink-200 via-pink-100 to-white min-h-screen font-['Roboto', sans-serif]">

   <!-- Banner superior con logo, botones y usuario -->
<div class="bg-pink-600 text-white p-4 flex items-center justify-between shadow-lg">
    <!-- Contenedor izquierdo: Logo -->
    <div>
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto">
    </div>

    <!-- Contenedor derecho: Botones y perfil del usuario -->
    <div class="flex items-center space-x-6">
        <a href="{{ route('profile') }}" class="bg-white text-pink-600 py-2 px-4 rounded-lg font-semibold flex items-center">
            <i class="fas fa-user mr-2"></i> Perfil /<span class="text-xs ml-1 text-black font-normal">perfil</span>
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

        <!-- Perfil del usuario -->
        <div class="flex items-center space-x-3">
            <div class="profile-photo">
                <img src="{{ Auth::user() && Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('images/profile.jpg') }}" 
                    alt="Foto de perfil / K'i'ik' táan" 
                    class="w-10 h-10 rounded-full object-cover border-2 border-white">
            </div>
            <p class="font-semibold text-white hidden sm:block">
                {{ Auth::user()->nombre }} {{ Auth::user()->apellido }}
            </p>
        </div>
    </div>
</div>


    <!-- Contenedor principal -->
    <div class="max-w-5xl mx-auto p-8 bg-white rounded-2xl shadow-2xl mt-12 relative">
        <!-- Botón para regresar al catálogo -->
        <a href="{{ route('tienda') }}" class="text-pink-600 hover:text-pink-800 mb-6 inline-block">
            <i class="fas fa-arrow-left mr-2"></i> Volver a la tienda /<span class="text-xs ml-1 text-black font-normal">Suut ti' u kúuchil konol</span>
        </a>

        <!-- Título del producto -->
        <h1 class="text-4xl font-extrabold text-center text-pink-800 mb-8 mt-4">
            {{ $producto->nombre }}
        </h1>

        <!-- Contenedor de imagen y detalles -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Imagen del producto -->
            <div class="flex justify-center">
                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-96 h-96 object-cover rounded-2xl shadow-lg">
            </div>

            <!-- Detalles del producto -->
            <div class="flex flex-col justify-between">
                <div>
                    <h2 class="text-xl font-bold text-pink-700 mb-2">Descripción /<span class="text-s ml-1 text-black font-normal">tsool</span></h2>
                    <p class="text-lg text-gray-700 mb-6">{{ $producto->descripcion }}</p>
                </div>
                
                <div>
                    <h2 class="text-xl font-bold text-pink-700 mb-2">Precio <span class="text-s ml-1 text-black font-normal">/ tojol</span></h2>
                    <p class="text-3xl font-semibold text-pink-700 mb-6">${{ $producto->precio }} MXN</p>
                </div>

                <!-- Información del vendedor -->
                <div class="bg-pink-50 p-6 rounded-xl shadow-lg mt-6">
                    <h2 class="text-2xl font-bold text-pink-800 mb-4">
                        Contacto del Vendedor
                        <div class="text-xs ml-1 text-black font-normal">U yojéeltik máax ku konik</div>
                    </h2>
                    <div class="space-y-3 text-gray-700">
                        <p>
                            <i class="fas fa-user text-pink-600 mr-2"></i>
                            <strong>Nombre /<span class="text-xs text-pink-600">K'aaba'</span>:</strong> 
                            {{ $producto->user->nombre }} {{ $producto->user->apellido }}
                        </p>
                        <p>
                            <i class="fas fa-phone-alt text-pink-600 mr-2"></i>
                            <strong>Teléfono <span class="text-xs text-pink-600">/ telefono</span>:</strong> 
                            {{ $producto->user->telefono }}
                        </p>
                        <p>
                            <i class="fas fa-map-marker-alt text-pink-600 mr-2"></i>
                            <strong>Municipio <span class="text-xs text-pink-600">/ kaaj</span>:</strong> 
                            {{ $producto->user->municipio }}
                        </p>
                        <p>
                            <i class="fas fa-tree text-pink-600 mr-2"></i>
                            <strong>Ejido <span class="text-xs text-pink-600">/ u k'áaxil kaaj</span>:</strong> 
                            {{ $producto->user->ejido }}
                        </p>
                        <p>
                            <i class="fas fa-home text-pink-600 mr-2"></i>
                            <strong>Dirección <span class="text-xs text-pink-600">/ u bejil</span>:</strong> 
                            {{ $producto->user->direccion }}
                        </p>
                    </div>
                    <!-- Código QR de WhatsApp -->
                    <div class="text-center mt-6">
                        <p class="text-lg font-semibold text-pink-700 mb-2">
                            Escanea el Código QR para contactar por WhatsApp
                            <span class="block text-sm ml-1 text-black font-medium">Xak'alt le código QR utia'al a t'aan yéetel WhatsApp</span>
                        </p>
                        <div class="flex justify-center">
                            {!! $qrCode !!}
                        </div>
                    </div>
                </div>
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