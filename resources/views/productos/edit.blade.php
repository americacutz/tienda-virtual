<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Incluir Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Incluir Font Awesome para los iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf2f8;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%23f9a8d4' fill-opacity='0.1'%3E%3Cpath opacity='.5' d='M96 95h4v1h-4v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9zm-1 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm9-10v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm9-10v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm9-10v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9z'/%3E%3Cpath d='M6 5V0H5v5H0v1h5v94h1V6h94V5H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .form-container {
            background: linear-gradient(135deg, #ffffff 0%, #fdf2f8 100%);
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.2);
            border-top: 5px solid #ec4899;
        }
        .input-field {
            transition: all 0.3s ease;
            border: 2px solid transparent;
            background-color: #fdf2f8;
        }
        .input-field:focus {
            border-color: #ec4899;
            background-color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(236, 72, 153, 0.1);
        }
        .label-float {
            position: absolute;
            pointer-events: none;
            left: 16px;
            top: 12px;
            transition: 0.2s ease all;
            color: #9ca3af;
        }
        .input-field:focus ~ .label-float,
        .input-field:not(:placeholder-shown) ~ .label-float {
            top: -10px;
            left: 10px;
            font-size: 12px;
            color: #ec4899;
            background-color: white;
            padding: 0 5px;
        }
        .btn-submit {
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(219, 39, 119, 0.3);
        }
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(219, 39, 119, 0.4);
        }
        .header-nav {
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
            box-shadow: 0 4px 12px rgba(219, 39, 119, 0.25);
        }
        .nav-btn {
            position: relative;
            overflow: hidden;
            z-index: 1;
            transition: all 0.3s ease;
        }
        .nav-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            z-index: -1;
        }
        .nav-btn:hover::before {
            left: 0;
        }
        .file-upload-container {
            position: relative;
            overflow: hidden;
            border: 2px dashed #ec4899;
            border-radius: 10px;
            background-color: #fdf2f8;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .file-upload-container:hover {
            background-color: #fbcfe8;
        }
        .file-upload-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        .file-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        .preview-item {
            width: 80px;
            height: 80px;
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }
        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .section-title {
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            width: 30%;
            height: 3px;
            background-color: #ec4899;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 10px;
        }
        .tooltip {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }
        .tooltip .tooltiptext {
            visibility: hidden;
            width: 200px;
            background-color: #ec4899;
            color: white;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .tooltip .tooltiptext::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #ec4899 transparent transparent transparent;
        }
        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }
        .maya-subtitle {
            font-size: 0.85rem;
            color: #be185d;
            font-style: italic;
            margin-top: -3px;
            margin-bottom: 8px;
            opacity: 0.9;
            font-weight: 500;
        }
        .current-image {
            border: 2px solid #ec4899;
            border-radius: 8px;
            padding: 2px;
            transition: transform 0.3s ease;
        }
        .current-image:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-pink-50">
    <!-- Banner superior con logo, nombre del usuario y botones -->
    <div class="bg-pink-600 text-white p-5 flex items-center justify-between">
    <!-- Logo a la izquierda -->
    <div class="flex items-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto mr-4">
        <h1 class="text-lg font-bold">Tienda Virtual <span class="text-black text-sm"></span></h1>
        <div>
        </div>
    </div>
    <!-- Nombre y botones alineados a la derecha -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('profile') }}" class="nav-btn inline-block bg-white text-pink-600 py-2 px-6 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
            <i class="fas fa-user mr-2"></i>Perfil <span class="text-xs ml-1 text-black font-normal">/ perfil</span>
        </a>
        <a href="{{ route('tienda') }}" class="nav-btn inline-block bg-white text-pink-600 py-2 px-6 rounded-lg hover:bg-pink-100 transition duration-300 flex items-center">
            <i class="fas fa-store mr-2"></i>Tienda <span class="text-xs ml-1 text-black font-normal">/ tu'ux quiucho co'ono</span>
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
        <div class="hidden md:flex items-center space-x-2">
            <div class="flex flex-col items-end">
                <p class="font-semibold text-white text-sm">{{ Auth::user()->nombre }} {{ Auth::user()->apellido }}</p>
            </div>
            <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('images/profile.jpg') }}" 
                alt="Foto de perfil" 
                class="w-10 h-10 rounded-full object-cover border-2 border-white">
        </div>
    </div>
</div>

    <div class="max-w-4xl mx-auto form-container mt-10 p-8 mb-10">
        <h1 class="text-3xl font-semibold text-pink-600 mb-2 text-center section-title">Editar Producto <span class="text-xs ml-1 text-black font-normal">ts'o'oksa'aj co'ono</span></h1>
        <p class="text-xs ml-1 text-black font-normal"></p>
        
        <!-- Mensajes de éxito y error -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2 text-xl"></i>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-2 text-xl"></i>
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif
        
        <!-- Enlace para regresar al catálogo -->
        <a href="{{ route('productos.index') }}" class="text-pink-600 hover:text-pink-800 mb-8 inline-flex items-center transition-all duration-300 hover:pl-2">
            <i class="fas fa-arrow-left mr-2"></i> Volver al catálogo de mis productos
            <span class="text-xs ml-1 text-black">(Suut ta tsool nu'ukulo'ob)</span>
        </a>
        
        <!-- Consejos -->
        <div class="bg-pink-50 p-5 rounded-lg border border-pink-200">
            <h3 class="text-lg font-semibold text-pink-600 mb-1 flex items-center">
                <i class="fas fa-lightbulb mr-2 text-yellow-500"></i> Consejos para editar tu producto
            </h3>
            <p class="text-xs ml-1 text-black font-medium">U t'aano'ob utia'al ts'o'oksa'aj a co'ono</p>
            <ul class="space-y-2 text-gray-600 text-sm">
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Mantén tu información actualizada para atraer más compradores</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Si cambias el precio, asegúrate de que siga siendo competitivo</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Actualiza la imagen solo si la nueva muestra mejor tu producto</span>
                </li>
            </ul>
        </div>

        <!-- Formulario -->
        <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Sección de Información Básica -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-pink-100">
                <h2 class="text-xl font-semibold text-pink-600 mb-1 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i> Información Básica
                </h2>
                <p class="maya-subtitle mb-4"></p>
                
                <!-- Fila para Nombre y Descripción -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre -->
                    <div class="relative">
                        <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}" class="input-field w-full p-3 pl-4 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 pr-10" placeholder=" " required>
                        <label for="nombre" class="label-float">Nombre del Producto <span class="text-xs ml-1 text-black font-normal">(U k'aaba')</span></label>
                        <i class="fas fa-tag absolute right-3 top-5 text-pink-400"></i>
                        <p class="text-xs text-gray-500 mt-1 ml-2">Un nombre claro y descriptivo</p>
                    </div>
                    
                    <!-- Descripción -->
                    <div class="relative">
                        <textarea name="descripcion" id="descripcion" rows="4" class="input-field w-full p-3 pl-4 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 pr-10" placeholder=" " required>{{ old('descripcion', $producto->descripcion) }}</textarea>
                        <label for="descripcion" class="label-float">Descripción <span class="text-xs ml-1 text-black font-normal">(tsool)</span></label>
                        <i class="fas fa-align-left absolute right-3 top-5 text-pink-400"></i>
                        <p class="text-xs text-gray-500 mt-1 ml-2">Detalla las características de tu producto</p>
                    </div>
                </div>
                
                <!-- Fila para Precio y Categoría -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Precio -->
                    <div class="relative">
                        <div class="flex">
                            <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-pink-300 bg-pink-50 text-pink-500">
                                <i class="fas fa-dollar-sign"></i>
                            </span>
                            <input type="text" name="precio" id="precio" value="{{ old('precio', $producto->precio) }}" class="input-field w-full p-3 rounded-r-lg border border-pink-300 focus:outline-none focus:ring-2 focus:ring-pink-500" placeholder="0.00" required>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 ml-2 flex items-center">
                            <span>Precio en pesos mexicanos <span class="text-xs ml-1 text-black font-normal">(U tojol)</span></span>
                            <span class="tooltip ml-1">
                                <i class="fas fa-question-circle text-pink-400"></i>
                                <span class="tooltiptext">Usa punto para decimales, ej: 199.99</span>
                            </span>
                        </p>
                    </div>
                    
                    <!-- Categoría -->
                    <div class="relative">
                        <div class="flex">
                            <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-pink-300 bg-pink-50 text-pink-500">
                                <i class="fas fa-tag"></i>
                            </span>
                            <select name="id_categoria" id="id_categoria" class="input-field w-full p-3 rounded-r-lg border border-pink-300 focus:outline-none focus:ring-2 focus:ring-pink-500 pr-10" required>
                                <option value="">Selecciona una categoría <span class="text-xs ml-1 text-black font-normal">(Ba'ax nu'ukulil)</span></option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ (old('id_categoria', $producto->id_categoria) == $categoria->id) ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 ml-2">Selecciona la categoría más adecuada</p>
                    </div>
                </div>
            </div>
            
            <!-- Sección de Imágenes -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-pink-100">
                <h2 class="text-xl font-semibold text-pink-600 mb-1 flex items-center">
                    <i class="fas fa-images mr-2"></i> Imagen del Producto
                </h2>
                <p class="text-xs ml-1 text-black font-normal">oochel u joochil</p>
                
                <!-- Imagen actual -->
                @if($producto->imagen)
                <div class="mb-4">
                    <p class="text-sm text-pink-600 mb-2 font-medium">Imagen actual:</p>
                    <div class="flex items-center">
                        <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen actual del producto" class="h-32 w-32 object-cover rounded-lg current-image">
                        <p class="text-xs text-gray-500 ml-4">Para mantener esta imagen, deja el campo vacío abajo.</p>
                    </div>
                </div>
                @endif
                
                <div class="file-upload-container">
                    <i class="fas fa-cloud-upload-alt text-pink-500 text-4xl mb-3"></i>
                    <input type="file" name="imagen" id="imagen">
                    <p class="text-sm text-pink-600 my-2">Subir nueva imagen (opcional)</p>
                    <p class="text-xs text-gray-400">Formatos permitidos: JPG, PNG</p>
                    
                    <!-- Vista previa de imágenes -->
                    <div class="file-preview" id="imagePreview"></div>
                </div>
            </div>
            
            <!-- Botón de Submit -->
            <div class="text-center">
                <button type="submit" class="btn-submit py-3 px-8 bg-pink-600 text-white font-semibold rounded-full hover:bg-pink-500 transition duration-300 flex items-center mx-auto">
                    <i class="fas fa-save mr-2"></i>
                    <span>Guardar</span>
                    <span class="text-xs ml-1 text-black font-normal">(ta'ake)</span>
                </button>
            </div>
        </form>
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

    <script>
        // Script para previsualizar imágenes
        document.getElementById('imagen').addEventListener('change', function(event) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = ''; // Limpiar la vista previa anterior
            
            const files = event.target.files;
            for (let i = 0; i < Math.min(files.length, 5); i++) {
                const file = files[i];
                if (!file.type.match('image.*')) continue;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'preview-item';
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    div.appendChild(img);
                    
                    preview.appendChild(div);
                }
                reader.readAsDataURL(file);
            }
        });
        
        // Efecto para el floating label
        const inputFields = document.querySelectorAll('.input-field');
        inputFields.forEach(input => {
            if (input.value) {
                input.classList.add('has-value');
            }
            input.addEventListener('input', function() {
                if (this.value) {
                    this.classList.add('has-value');
                } else {
                    this.classList.remove('has-value');
                }
            });
        });

        // Activar los floating labels al cargar la página si tienen valor
        window.addEventListener('DOMContentLoaded', (event) => {
            document.querySelectorAll('.input-field').forEach(field => {
                if (field.value.trim() !== '') {
                    field.classList.add('has-value');
                }
            });
        });
    </script>
</body>
</html>