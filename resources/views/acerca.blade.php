<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de esta Página</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .hero-pattern {
            background-color: #fdecef;
            background-image: url("data:image/svg+xml,%3Csvg width='52' height='26' viewBox='0 0 52 26' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23db2777' fill-opacity='0.1'%3E%3Cpath d='M10 10c0-2.21-1.79-4-4-4-3.314 0-6-2.686-6-6h2c0 2.21 1.79 4 4 4 3.314 0 6 2.686 6 6 0 2.21 1.79 4 4 4 3.314 0 6 2.686 6 6 0 2.21 1.79 4 4 4v2c-3.314 0-6-2.686-6-6 0-2.21-1.79-4-4-4-3.314 0-6-2.686-6-6zm25.464-1.95l8.486 8.486-1.414 1.414-8.486-8.486 1.414-1.414z' /%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .footer {
            background-color: #db2777;
        }
    </style>
</head>
<body class="bg-pink-50 text-gray-800 font-sans">

<header class="bg-pink-600 text-white p-3 header-nav sticky top-0 z-10">
    <div class="container mx-auto flex items-center justify-between">
        <div class="flex items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto">
            <span class="ml-2 font-semibold text-lg">Tienda Virtual</span>
        </div>
        <nav class="flex space-x-3 items-center">
            <!-- Login Button -->
            <div class="flex flex-wrap items-center gap-2 md:gap-4">
            <a href="/acerca" class="inline-block bg-white text-pink-600 py-2 px-4 md:px-6 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center shadow-md">
                <i class="fas fa-info-circle mr-2"></i> Acerca
            </a>
            <a href="/login" class="inline-block bg-white text-pink-600 py-2 px-6 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
                <i class="fas fa-user mr-2"></i> Iniciar Sesión <span class="text-xs ml-1 text-black font-normal">káans'e</span>
            </a>
            <a href="/register" class="inline-block bg-white text-pink-600 py-2 px-6 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
            <i class="fas fa-pencil-alt mr-2"></i> Registrarse <span class="text-xs ml-1 text-black font-normal"> ts'íib a ka'aba</span>
            </a>
        </nav>
    </div>
</header>

    <!-- Hero Section -->
    <div class="hero-pattern py-12 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-pink-600 mb-4">Acerca de Nosotros</h1>
            <p class="text-lg text-gray-700 mb-6">Conoce más sobre nuestra iniciativa para apoyar a la Red de Mujeres Agraristas de Yucatán</p>
            <div class="w-24 h-1 bg-pink-400 mx-auto rounded-full"></div>
        </div>
    </div>

    <!-- Contenedor principal -->
    <div class="max-w-4xl mx-auto -mt-8 mb-12 px-4">
        <div class="bg-white shadow-xl rounded-lg overflow-hidden">
            
            <!-- Flecha para regresar a la página anterior -->
            <div class="p-6 border-b border-pink-100">
                <a href="javascript:void(0);" onclick="window.history.back();" class="inline-flex items-center text-pink-600 hover:text-pink-800 transition duration-300">
                    <i class="fas fa-arrow-left mr-2 text-lg"></i>
                    <span>Regresar a la página anterior</span>
                </a>
            </div>

            <!-- Contenido principal -->
            <div class="p-6 md:p-8">
                <!-- Sección: Elaborado por -->
                <div class="mb-10 flex flex-col md:flex-row items-start gap-6">
                    <div class="flex-shrink-0 bg-pink-100 p-4 rounded-full">
                        <i class="fas fa-user-edit text-pink-600 text-4xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-semibold text-pink-600 mb-3">Elaborado por:</h2>
                        <p class="text-lg text-gray-700 leading-relaxed">
                            Esta página fue elaborada por <span class="font-medium">America Cutz</span>, ingeniera encargada del desarrollo y diseño de la plataforma.
                        </p>
                    </div>
                </div>

                <!-- Sección: Iniciativa del Registro Agrario Nacional -->
                <div class="mb-10 flex flex-col md:flex-row items-start gap-6">
                    <div class="flex-shrink-0 bg-pink-100 p-4 rounded-full">
                        <i class="fas fa-landmark text-pink-600 text-4xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-semibold text-pink-600 mb-3">Iniciativa del Registro Agrario Nacional</h2>
                        <p class="text-lg text-gray-700 leading-relaxed">
                            El Registro Agrario Nacional (RAN) tuvo la idea de crear esta plataforma con el objetivo de ayudar a la <span class="font-medium">Red de Mujeres Agraristas de Yucatán</span>, para que puedan ofrecer sus productos artesanales en un espacio accesible y sencillo.
                        </p>
                    </div>
                </div>

                <!-- Sección: Descargo de Responsabilidad -->
                <div class="mb-6 flex flex-col md:flex-row items-start gap-6">
                    <div class="flex-shrink-0 bg-pink-100 p-4 rounded-full">
                        <i class="fas fa-shield-alt text-pink-600 text-4xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-semibold text-pink-600 mb-3">Descargo de Responsabilidad</h2>
                        <p class="text-lg text-gray-700 leading-relaxed">
                            A partir de este momento, tanto el Registro Agrario Nacional (RAN) como la ingeniera America Cutz se deslindan de cualquier responsabilidad sobre el contenido y los productos que se suban a esta página. Todo el contenido y las acciones realizadas en esta plataforma son de total responsabilidad de las usuarias.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Call to Action -->
            <div class="bg-pink-50 p-6 md:p-8 text-center border-t border-pink-100">
                <h3 class="text-xl font-semibold text-pink-600 mb-4">¿Lista para unirte a nuestra comunidad?</h3>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="/register" class="inline-block bg-pink-600 text-white py-3 px-8 rounded-lg hover:bg-pink-700 transition duration-300 shadow-md">
                        Registrarse Ahora
                    </a>
                    <a href="/productos" class="inline-block bg-white text-pink-600 border border-pink-600 py-3 px-8 rounded-lg hover:bg-pink-50 transition duration-300 shadow-md">
                        Ver Productos
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer mejorado -->
    <footer class="footer text-white py-12 text-center">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            </div>
            <div class="border-t border-pink-400 mt-8 pt-8">
                <p>&copy; 2025 Tienda Virtual. Todos los derechos reservados.</p>
                <p class="maya-translation"><!-- TRADUCCIÓN MAYA: Todos los derechos reservados. --></p>
            </div>
        </div>
    </footer>

</body>
</html>