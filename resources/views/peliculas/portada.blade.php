<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Películas - Portada</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        .pelicula-card { transition: transform 0.2s; }
        .pelicula-card:hover { transform: scale(1.03); }
        .pelicula-img { width: 100%; height: 320px; object-fit: cover; }
        .categoria-badge { position: absolute; top: 10px; right: 10px; z-index: 10; }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">
            <i class="bi bi-film"></i> Catálogo de Películas
        </a>

        <div>
            <a href="/admin/categorias" class="btn btn-outline-light btn-sm me-2">
                <i class="bi bi-tags"></i> Categorías
            </a>
            <a href="/admin/peliculas" class="btn btn-outline-light btn-sm">
                <i class="bi bi-gear"></i> Películas
            </a>
        </div>
    </div>
</nav>

<div class="container my-5">

    <!-- Selector de Categoría -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtrar por categoría:</h5>
                        </div>
                        <div class="col-md-9">
                            <select class="form-select form-select-lg" id="categoriaSelect" onchange="cargarPeliculasPorCategoria()">
                                <option value="">Todas las categorías</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Área de Películas -->
    <div id="areaPeliculas">
        
    </div>

    <div class="text-center py-5 d-none" id="cargandoPeliculas">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Cargando...</span>
        </div>
        <p class="mt-3 text-muted">Cargando películas...</p>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; 2025 Catálogo de Películas - Ejemplo didáctico de AJAX con Fetch API</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Cargar todas las películas al iniciar
    document.addEventListener('DOMContentLoaded', () => {
        cargarTodasPeliculas();
    });

    function mostrarCargando() {
        document.getElementById('cargandoPeliculas').classList.remove('d-none');
        document.getElementById('areaPeliculas').innerHTML = '';
    }

    function ocultarCargando() {
        document.getElementById('cargandoPeliculas').classList.add('d-none');
    }

    // Cargar TODAS las películas
    async function cargarTodasPeliculas() {
        try {
            mostrarCargando();

            const response = await fetch('/api/peliculas');

            if (!response.ok) {
                throw new Error('Error al cargar las películas');
            }

            const peliculas = await response.json();
            mostrarPeliculas(peliculas, 'Todas las Películas');
        } catch (error) {
            console.error('Error:', error);
            mostrarError('No se pudieron cargar las películas');
        } finally {
            ocultarCargando();
        }
    }

    // Cargar películas por categoría 
    async function cargarPeliculasPorCategoria() {
        const categoriaId = document.getElementById('categoriaSelect').value;

        if (!categoriaId) {
            cargarTodasPeliculas();
            return;
        }

        try {
            mostrarCargando();

            // Opción A (recomendada por ser flexible): /api/peliculas?categoria_id=ID
            let response = await fetch(`/api/peliculas?categoria_id=${categoriaId}`);

            if (!response.ok) {
                response = await fetch(`/api/peliculas/categoria/${categoriaId}`);
            }

            if (!response.ok) {
                throw new Error('Error al cargar las películas por categoría');
            }

            const peliculas = await response.json();

            const textoCategoria = document.querySelector(`#categoriaSelect option[value="${categoriaId}"]`)?.textContent || 'Categoría';
            mostrarPeliculas(peliculas, `Categoría: ${textoCategoria}`);
        } catch (error) {
            console.error('Error:', error);
            mostrarError('No se pudieron cargar las películas de esta categoría');
        } finally {
            ocultarCargando();
        }
    }

    // Pintar tarjetas
    function mostrarPeliculas(peliculas, titulo) {
        let html = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0"><i class="bi bi-collection-play"></i> ${titulo}</h3>
                <span class="badge bg-primary">${peliculas.length} resultados</span>
            </div>
            <div class="row g-4">
        `;

        if (!peliculas || peliculas.length === 0) {
            html += `
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <i class="bi bi-exclamation-triangle"></i> No hay películas para mostrar.
                    </div>
                </div>
            `;
        } else {
            peliculas.forEach(p => {
                const imagen = p.imagen ? p.imagen : 'https://via.placeholder.com/400x600?text=Sin+Imagen';
                const imdb = p.url_imdb ? p.url_imdb : '#';
                const nombreCategoria = p.categoria?.nombre ? p.categoria.nombre : 'Sin categoría';

                html += `
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card shadow pelicula-card position-relative h-100">
                            <span class="badge bg-dark categoria-badge">${nombreCategoria}</span>

                            <img src="${imagen}" class="pelicula-img card-img-top" alt="${p.nombre}">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">${p.nombre}</h5>

                                <div class="mt-auto">
                                    <a class="btn btn-primary w-100 ${imdb === '#' ? 'disabled' : ''}" href="${imdb}" target="_blank">
                                        <i class="bi bi-box-arrow-up-right"></i> Ver en IMDB
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        html += `</div>`;
        document.getElementById('areaPeliculas').innerHTML = html;
    }

    function mostrarError(mensaje) {
        document.getElementById('areaPeliculas').innerHTML = `
            <div class="alert alert-danger text-center">
                <i class="bi bi-bug"></i> ${mensaje}
            </div>
        `;
    }
</script>

</body>
</html>
