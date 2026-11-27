<!-- Navegación Principal -->
<nav class="navbar navbar-expand-lg cm-nav sticky-top" aria-label="Navegación principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación principal</h2>
        <a class="navbar-brand d-lg-none fw-bold text-dark" href="<?=$base?>/">Catálogo Musical</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?=$base?>/"><i class="fa-solid fa-house me-1"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?=$base?>/#proyecto"><i class="fa-solid fa-circle-info me-1"></i> Proyecto</a></li>
                <li class="nav-item"><a class="nav-link" href="<?=$base?>/artistas/main"><i class="fa-solid fa-microphone me-1"></i> Artistas</a></li>
                <li class="nav-item"><a class="nav-link" href="#contacto"><i class="fa-solid fa-envelope me-1"></i> Contacto</a></li>
                <?php if(isset($_SESSION["login"])){ ?>
                    <li class="nav-item"><a class="nav-link" href="<?=$base?>/canciones/main"><i class="fa-solid fa-music me-1"></i> Canciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?=$base?>/user/main"><i class="fa-solid fa-users me-1"></i> Usuarios</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>
