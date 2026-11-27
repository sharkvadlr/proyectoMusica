<!-- Cabecera Principal -->
<header class="cm-header">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="<?=$base?>/" class="d-flex align-items-center gap-3 text-decoration-none text-white">
            <img src="<?=$base?>/resources/imagenes/logo.jpeg" alt="Logotipo de Catálogo Musical" class="logo-img rounded">
            <span class="h4 mb-0 fw-bold">Catálogo Musical</span>
        </a>
        <nav aria-label="Acceso de usuario">
            <?php if(empty($_SESSION)){ ?>
                <a href="<?=$base?>/user/login" class="btn btn-sm btn-accent px-3"><i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar sesión</a>
            <?php }else{
                $username = $_SESSION["userName"];
                $useremail = $_SESSION["userEmail"];
            ?>
                <span class="small text-white-50 me-2"><i class="fa-solid fa-circle-user me-1"></i><?=$useremail?></span>
                <a href="<?=$base?>/user/logout" class="btn btn-sm btn-outline-accent px-3"><i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión</a>
            <?php } ?>
        </nav>
    </div>
</header>
