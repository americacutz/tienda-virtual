<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Productos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Incluir Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Incluir Font Awesome para los iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50">
    <!-- Banner superior con logo, nombre del usuario y botones -->
    <div class="bg-pink-600 text-white p-5 flex items-center justify-between">
        <!-- Logo a la izquierda -->
        <div class="flex items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto mr-4">
            <h1 class="text-lg font-bold">Tienda Virtual <span class="text-black text-sm"></span></h1>
        </div>
        <!-- Nombre y botones alineados a la derecha -->
        <div class="flex items-center space-x-4">
            <a href="{{ route('profile') }}" class="inline-block bg-white text-pink-600 py-2 px-6 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
                <i class="fas fa-user mr-2"></i> Perfil <span class="text-xs ml-1 text-black font-normal"></span>
            </a>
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
                <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('images/profile.jpg') }}" 
                    alt="Foto de perfil" 
                    class="w-10 h-10 rounded-full object-cover border-2 border-white">
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto bg-white shadow-lg rounded-lg mt-10 p-6">
        <!-- Botón para regresar al perfil -->
        <div class="mb-4">
            <a href="{{ route('profile') }}" class="inline-flex items-center text-pink-600 hover:text-pink-800 transition duration-300">
                <i class="fas fa-arrow-left mr-2 text-lg"></i>
                <span>Regresar a perfil / <span class="text-xs ml-1 text-black font-normal">suutuk ti' le cuenta</span></span>
            </a>
        </div>
        
        <h1 class="text-4xl font-semibold text-pink-600 mb-2">Mis Productos <span class="text-xs ml-1 text-black font-normal"> /in co'ono</span></h1>
        <p class="font-semibold mb-4">¡Bienvenido a tu panel de productos! <span class="text-sm font-medium text-pink-600 ml-2">/ malo a táa tux a co'ono</span></p>
        
        <!-- Mensajes de éxito o error -->
        @if(session('success'))
            <div class="bg-pink-200 text-pink-800 p-4 mb-4 rounded-lg">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-200 text-red-800 p-4 mb-4 rounded-lg">
                {{ session('error') }}
            </div>
        @endif
        
        <!-- Botón para agregar un nuevo producto -->
        <div class="flex justify-end mb-4">
            <a href="{{ route('productos.create') }}" class="inline-block bg-pink-600 text-white py-2 px-6 rounded-lg hover:bg-pink-500 transition duration-300 flex items-center">
                <i class="fas fa-plus mr-2"></i> Agregar Nuevo Producto
                <span class="text-xs ml-1 ">/ Ts'áa u'la co'ono</span>
            </a>
        </div>
        
        <!-- Tabla de productos -->
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full table-auto">
                <thead class="bg-pink-600 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            Producto
                            <span class="block text-xs font-normal">u joochil</span>
                        </th>
                        <th class="px-6 py-3 text-left">
                            Descripción
                            <span class="block text-xs font-normal">u tsool</span>
                        </th>
                        <th class="px-6 py-3 text-left">
                            Precio
                            <span class="block text-xs font-normal">u tojol</span>
                        </th>
                        <th class="px-6 py-3 text-left">
                            Categoria
                            <span class="block text-xs font-normal">categoria</span>
                        </th>
                        <th class="px-6 py-3 text-left">
                            Imagen
                            <span class="block text-xs font-normal">U oochel</span>
                        </th>
                        <th class="px-6 py-3 text-left">
                            Acciones
                            <span class="block text-xs font-normal">péek</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $producto)
                        <tr class="border-b hover:bg-pink-50">
                            <td class="px-6 py-4 text-gray-800">{{ $producto->nombre }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $producto->descripcion }}</td>
                            <td class="px-6 py-4 text-pink-600 font-semibold">${{ number_format($producto->precio, 2, '.', '.') }} MXN</td>
                            <td class="px-6 py-4 text-gray-600">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                            <td class="px-6 py-4">
                                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen de producto" class="w-20 h-20 object-cover rounded-md">
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('productos.edit', $producto->id) }}" class="text-pink-600 hover:underline flex items-center mb-2">
                                    <i class="fas fa-edit mr-2"></i> Editar
                                    <span class="text-xs ml-1">/ be'et</span>
                                </a>
                                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline flex items-center">
                                        <i class="fas fa-trash-alt mr-2"></i> Eliminar
                                        <span class="text-xs ml-1">/ luk's</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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