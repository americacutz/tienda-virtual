<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Virtual</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f2f7;
        }
        /* Estilo del botón */
        .button {
            background-color: #ec4899; /* Rosa fuerte */
            color: white;
            transition: all 0.3s ease;
        }
        .button:hover {
            background-color: #db2777; /* Rosa un poco más oscuro */
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(219, 39, 119, 0.3);
        }
        .section-title {
            color: #ec4899; /* Rosa fuerte */
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: #ec4899;
        }
        .highlight {
            color: #db2777; /* Rosa más oscuro */
        }
        
        /* MEJORA: Carrusel principal con tamaño fijo */
        .main-carousel .carousel-item img {
            object-fit: cover;
            width: 100%;
            height: 580px; /* Altura fija para todas las imágenes */
        }
        
        .carousel-inner {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        /* Estilo del filtro rosa transparente */
        .carousel-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(236, 72, 153, 0.3); /* Rosa transparente más sutil */
            z-index: 1;
        }
        
        /* Hero Section con fondo blanco */
        .hero {
            background-color: #ffffff; /* Fondo blanco */
            color: #ec4899; /* Rosa fuerte para el texto */
            padding-top: 100px;
            padding-bottom: 100px;
            border-radius: 16px;
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #6a11cb;
        }
        .cta {
            background-color: #f8f9fa;
        }
        .app-screenshot {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
        }
        /* Botones en blanco */
        .btn-white {
            background-color: white;
            color: #ec4899; /* Rosa fuerte */
            border: 2px solid #ec4899;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-white:hover {
            background-color: #ec4899;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(236, 72, 153, 0.3);
        }
        
        /* MEJORA: Estilos para las tarjetas de productos con carrusel */
        .product-card {
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-10px);
        }
        .product-carousel {
            flex-grow: 1;
        }
        .product-carousel .carousel-item img {
            height: 250px;
            object-fit: cover;
            width: 100%;
        }
        .product-title {
            background: linear-gradient(135deg, #ec4899, #db2777);
            color: white;
            padding: 12px;
            border-radius: 0 0 12px 12px;
        }
        
        /* Mejoras en la navegación */
        .header-nav {
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        /* Mejoras en el footer */
        .footer {
            background: linear-gradient(135deg, #ec4899, #db2777);
        }
        .social-icon {
            font-size: 1.5rem;
            margin: 0 10px;
            transition: all 0.3s ease;
        }
        .social-icon:hover {
            transform: translateY(-5px);
            color: #f9f2f7;
        }
        /* Estilo para las traducciones en maya */
        .maya-translation {
            font-style: italic;
            color: #555;
            margin-top: 5px;
            margin-bottom: 15px;
            display: block;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-pink-50">

    <!-- Header con logo y navegación mejorado -->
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

    <!-- Hero Section con Carrusel de Imágenes MEJORADO con tamaño fijo -->
    <section class="hero bg-white rounded-lg shadow-lg my-8 py-16">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3 text-pink-600">Bienvenidos a nuestra Tienda Virtual</h1>
                    <p class="maya-translation">malo a ta'a tée tu'ux ku ko'onal ba'alob</p>
                    
                    <p class="lead mb-4">Descubre los productos de mujeres emprendedoras de Yucatán</p>
                    <p class="maya-translation">ko'oten a kajóol lé ba'alob ku beet'ko le ko'olelo way yucatane</p>
                </div>
                <div class="col-lg-6 py-4">
                    <!-- Carrusel de imágenes MEJORADO -->
                    <div id="mainCarousel" class="carousel slide carousel-fade main-carousel" data-bs-ride="carousel" data-bs-interval="3000">
                        <div class="carousel-overlay"></div>
                        <div class="carousel-inner rounded-lg overflow-hidden">
                            <div class="carousel-item active">
                                <img src="/images/logo.png" class="d-block w-100" alt="Imagen 1">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto11.jpg" class="d-block w-100" alt="Imagen 2">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto2.jpg" class="d-block w-100" alt="Imagen 3">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto10.jpg" class="d-block w-100" alt="Imagen 4">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto3.jpg" class="d-block w-100" alt="Imagen 5">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto9.jpg" class="d-block w-100" alt="Imagen 6">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto4.jpg" class="d-block w-100" alt="Imagen 7">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto8.jpg" class="d-block w-100" alt="Imagen 8">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto5.jpg" class="d-block w-100" alt="Imagen 9">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto6.jpg" class="d-block w-100" alt="Imagen 10">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto7.jpg" class="d-block w-100" alt="Imagen 11">
                            </div>
                        </div>
                        <!-- Controles del carrusel -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección sobre la tienda mejorada con animación -->
    <section id="nosotros" class="py-16 text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-semibold section-title mb-8">Nuestra Historia</h2>
            <p class="maya-translation">ktia xo'okil ba'ax uctia'an</p>
            
            <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg">
                <p class="mt-4 text-lg leading-relaxed text-gray-700 block text-black font-normal">Somos una tienda conformada por integrantes de la <strong>Red de Mujeres Agraristas de Yucatán</strong>
                , ofreciéndoles una plataforma de productos únicos elaboradas por nosotras mismas, desde artesanías hasta alimentos, apoyando el crecimiento de la producción y economia de nuestros ejidos.</p>
                <p class="maya-translation">ya'an to'on jumpe tienda tu'ux ku meyaj che'en ko'olelo u ka'aba integrantes de la <strong>red de ko'olelo agrarista we'll yucatane</strong>, tu'ux ko'onik ya'a ba'ax betan tumen ko'olelo, ya'an artesanias ta'ak janaj, ta'ak a'antaj ma'as meyaj tia ku ma'as na'alo tux ka'janobon.</p>
                
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-4 rounded-lg bg-pink-50">
                        <i class="fas fa-heart text-4xl text-pink-600 mb-3"></i>
                        <h3 class="text-lg font-semibold text-pink-600">Hecho con Amor</h3>
                        <p class="maya-translation"><!-- TRADUCCIÓN MAYA: Hecho con Amor --></p>
                        
                        <p class="text-gray-600 mt-2 block text-black font-normal">Cada producto elaborado con dedicación y pasión</p>
                        <p class="maya-translation">tuláakle ko'onolo jats'uts tumen ustie chio u meyaj.</p>
                    </div>
                    <div class="p-4 rounded-lg bg-pink-50">
                        <i class="fas fa-hands-helping text-4xl text-pink-600 mb-3"></i>
                        <h3 class="text-lg font-semibold text-pink-600">Apoyo Comunitario</h3>
                        <p class="maya-translation"><!-- TRADUCCIÓN MAYA: Apoyo Comunitario --></p>
                        
                        <p class="text-gray-600 mt-2 block text-black font-normal">Impulsamos el desarrollo económico local</p>
                        <p class="maya-translation">yanda te'e ka'o tia que ya'and ya meyaj tia que anda ma'as na'al.</p>
                    </div>
                    <div class="p-4 rounded-lg bg-pink-50">
                        <i class="fas fa-leaf text-4xl text-pink-600 mb-3"></i>
                        <h3 class="text-lg font-semibold text-pink-600">Sostenibilidad</h3>
                        <p class="maya-translation"><!-- TRADUCCIÓN MAYA: Sostenibilidad --></p>
                        
                        <p class="text-gray-600 mt-2 block text-black font-normal">Comprometidas con prácticas respetuosas</p>
                        <p class="maya-translation"><!-- TRADUCCIÓN MAYA: Comprometidas con prácticas respetuosas --></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de productos MEJORADA con carruseles individuales -->
    <section id="productos" class="bg-pink-50 py-16 text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-semibold section-title mb-8">Lo que encontrarás</h2>
            <p class="maya-translation">tu'ux kána'a ilé</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 mt-8">
                <!-- Producto 1 con Carrusel NUEVO -->
                <div class="product-card bg-white rounded-lg shadow-lg overflow-hidden">
                    <div id="artesaniasCarousel" class="carousel slide product-carousel" data-bs-ride="carousel" data-bs-interval="4000">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="/images/artesania.jpg" alt="Artesanías 1" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/arte2.jpg" alt="Artesanías 2" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/arte4.jpg" alt="Artesanías 3" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/arte5.jpg" alt="Ropa 3" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/arte7.jpg" alt="Artesanías 3" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/arte8.jpg" alt="Artesanías 3" class="w-100">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#artesaniasCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#artesaniasCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                    <div class="product-title">
                        <h3 class="text-xl font-semibold">Artesanías</h3>
                        <p class="maya-translation block text-black font-normal">artesanias</p>
                    </div>
                </div>
                
                <!-- Producto 2 con Carrusel NUEVO -->
                <div class="product-card bg-white rounded-lg shadow-lg overflow-hidden">
                    <div id="ropaCarousel" class="carousel slide product-carousel" data-bs-ride="carousel" data-bs-interval="4500">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="/images/ropa.jpg" alt="Ropa 1" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/ropa1.jpg" alt="Ropa 2" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/bolso.jpg" alt="Ropa 3" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/ropa6.jpg" alt="Ropa 3" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/foto10.jpg" alt="Ropa 3" class="w-100">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#ropaCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#ropaCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                    <div class="product-title">
                        <h3 class="text-xl font-semibold">Ropa y accesorios</h3>
                        <p class="maya-translation block text-black font-normal">nook</p>
                    </div>
                </div>
                
                <!-- Producto 3 con Carrusel NUEVO -->
                <div class="product-card bg-white rounded-lg shadow-lg overflow-hidden">
                    <div id="gastronomiaCarousel" class="carousel slide product-carousel" data-bs-ride="carousel" data-bs-interval="5000">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="/images/gastronomia.jpg" alt="Gastronomía 1" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/gas1.jpg" alt="Gastronomía 2" class="w-100">
                            </div>
                            <div class="carousel-item">
                                <img src="/images/gas2.jpg" alt="Gastronomía 3" class="w-100">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#gastronomiaCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#gastronomiaCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                    <div class="product-title">
                        <h3 class="text-xl font-semibold">Gastronomía</h3>
                        <p class="maya-translation block text-black font-normal">janaj y ya'abas ma'as</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de misión y visión mejorada -->
    <section class="py-16 text-center bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-semibold section-title mb-12">Quiénes Somos</h2>
            
            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-pink-50 p-8 rounded-lg shadow-lg transform transition hover:scale-105">
                    <div class="inline-block p-3 bg-pink-600 rounded-full text-white mb-4">
                        <i class="fas fa-heart text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-pink-600">Misión</h3>
                    <p class="maya-translation">meyaj</p>
                    
                    <p class="text-gray-700 mt-4 leading-relaxed block text-black font-normal">Trabajar incansablemente para erradicar las formas de machismo, racismo y clasismo, que desestabilizan la vida de nuestros ejidos y comunidades agrarias, así como enfrentar las violencias ejercidas contra nosotras por instituciones y poderes externos.</p>
                    <p class="maya-translation">yan yah meyaj tiaqueq jo'oskes le formasobo le machismo, le racismo, le clasismo, ku kash kun do u forma u kuxtaj te'e ka'ajnobo meyaj tiaqueq ka'as bix antal tiaqueq tso'oko le'e kasa'ani ku be'etan ton te'e ka u</p>
                    
                    <p class="text-gray-700 mt-4 leading-relaxed block text-black font-normal">Nos enfocamos en crear conciencia y movilizar tanto a la sociedad, como a las instituciones en la búsqueda de la igualdad de género, el respeto a la diversidad y justicia social en el ámbito agrario.</p>
                    <p class="maya-translation">ta'an ilic vix'su tuclico tia ku' péeke le sociedado be'ey le instituciones ta'nu kaxhku je tux que xiqueché ke tratarta x igual</p>
                </div>
                <div class="bg-pink-50 p-8 rounded-lg shadow-lg transform transition hover:scale-105">
                    <div class="inline-block p-3 bg-pink-600 rounded-full text-white mb-4">
                        <i class="fas fa-eye text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-pink-600">Visión</h3>
                    <p class="maya-translation">il</p>
                    
                    <p class="text-gray-700 mt-4 leading-relaxed block text-black font-normal">Un futuro donde las mujeres en las comunidades agrarias y ejidos de México vivan libres de opresión, discriminación y violencia de género.</p>
                    <p class="maya-translation">tia'que sa'amale le ko'olel máu beta'a tio' kash je tux'h ka'ajne'e</p>
                    
                    <p class="text-gray-700 mt-4 leading-relaxed block text-black font-normal">Proyectamos un entorno donde las mujeres sean reconocidas como agentes de cambio y líderes en sus comunidades, con igualdad de oportunidades, acceso a recursos y participación en la toma de decisiones.</p>
                    <p class="maya-translation">kabe'et be'etic jumpe'e lugar tu'us u' kajonda de que le ko'olelo u' pata u' betic ya'a ba'as te'e ka'al tu'ux ka'ajno</p>
                </div>
            </div>
        </div>
    </section>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script para hacer la navegación fija al hacer scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('bg-pink-600/90');
            } else {
                header.classList.remove('bg-pink-600/90');
            }
        });
        
        // Inicializar todos los carruseles
        document.addEventListener('DOMContentLoaded', function() {
            // Carrusel principal
            new bootstrap.Carousel(document.querySelector('#mainCarousel'));
            
            // Carruseles de productos
            new bootstrap.Carousel(document.querySelector('#artesaniasCarousel'));
            new bootstrap.Carousel(document.querySelector('#ropaCarousel'));
            new bootstrap.Carousel(document.querySelector('#gastronomiaCarousel'));
        });
    </script>
</body>
</html>