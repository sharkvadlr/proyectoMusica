<?php
//En que ruta se ejecuta el script
$base = preg_replace('#/public$#', '', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));
?>
<!-- Portada / Inicio -->
<section id="inicio-portada" class="hero-section py-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-badge mb-3">Aplicación web de música</span>
                <h2 class="display-4 fw-bold mb-3 text-white">Tu catálogo musical, en un solo lugar</h2>
                <p class="lead mb-4 text-white-50">Registra y consulta artistas y canciones. Los artistas son públicos; las canciones y los usuarios se administran al iniciar sesión.</p>
                <a href="<?=$base?>/artistas/main" class="btn btn-accent btn-lg px-4">Ver artistas <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            <div class="col-lg-5 d-none d-lg-block" aria-hidden="true">
                <div class="vinyl"></div>
            </div>
        </div>
    </div>
</section>

<!-- Descripción del proyecto y accesos rápidos -->
<section id="proyecto" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold mb-2">Sobre el proyecto</h2>
            <p class="text-muted">El propósito del sistema es llevar el control de un catálogo musical: los artistas pueden consultarse libremente y las canciones y los usuarios solo pueden administrarse después de iniciar sesión.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="cm-icon">
                            <i class="fa-solid fa-microphone fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Artistas</h3>
                        <p class="text-muted small">Consulta la lista de artistas. Con sesión iniciada puedes agregar, editar y eliminar.</p>
                        <a href="<?=$base?>/artistas/main" class="btn btn-outline-primary btn-sm">Ir a Artistas</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="cm-icon">
                            <i class="fa-solid fa-music fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Canciones</h3>
                        <p class="text-muted small">Sección disponible únicamente para usuarios que hayan iniciado sesión.</p>
                        <?php if(isset($_SESSION["login"])){ ?>
                            <a href="<?=$base?>/canciones/main" class="btn btn-outline-primary btn-sm">Ir a Canciones</a>
                        <?php }else{ ?>
                            <a href="<?=$base?>/user/login" class="btn btn-outline-primary btn-sm">Iniciar sesión</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Datos de la evidencia -->
<section id="institucion" class="py-5 border-top">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold mb-0">Datos del proyecto</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-graduation-cap me-2 text-primary"></i>Información académica</h3>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Institución</dt>
                            <dd class="col-sm-8">Universidad Politécnica del Estado de Morelos (UPEMOR)</dd>
                            <dt class="col-sm-4">Carrera</dt>
                            <dd class="col-sm-8">Ingeniería en Tecnologías de la Información e Innovación Digital</dd>
                            <dt class="col-sm-4">Asignatura</dt>
                            <dd class="col-sm-8">Aplicaciones Web</dd>
                            <dt class="col-sm-4">Evidencia</dt>
                            <dd class="col-sm-8 mb-0">U3. Desarrollo del Back-end</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-people-group me-2 text-primary"></i>Integrantes del equipo</h3>
                        <ul class="list-unstyled mb-3">
                            <li class="mb-1"><i class="fa-solid fa-user me-2 text-muted"></i>De La Rosa Victor Arturo</li>
                            <li><i class="fa-solid fa-user me-2 text-muted"></i>Pablo Esau Marcos Ortiz</li>
                        </ul>
                        <p class="mb-0"><i class="fa-brands fa-github me-2"></i><strong>Repositorio:</strong>
                            <a href="https://github.com/sharkvadlr/proyectoMusica" target="_blank" rel="noopener">github.com/sharkvadlr/proyectoMusica</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>