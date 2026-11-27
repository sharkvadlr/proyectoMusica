<!-- Main Artist -->
<section id="artistas" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Artistas</h2>
            <p class="text-muted">Conoce a los artistas y grupos que forman parte del catálogo musical</p>
             <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-catalog" class="form-control" placeholder="🔍 Filtrar artista (ej. Queen)...">
                </div>
                <?php if(isset($_SESSION["login"])){ ?>
                <div class="col-md-3">
                    <a href="./new">
                        <button class="btn btn-outline-primary btn-sm mt-2">Agregar nuevo artista</button>
                    </a>
                </div>
                <?php } ?>
                <div class="col-md-12">
                    <!-- Sección de errores -->
                    <p class="text-error">
                        <?php foreach($errors as $error){ ?><h5 style="color: #F54927;"><?=$error?></h5><?php } ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="row g-4" id="catalog-list">
            <?php
            foreach($listArtist as $artist){?>
                <div class="col-md-4 catalog-card" data-nombre="<?=$artist->getName()?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <div class="cm-icon">
                                <i class="fa-solid fa-microphone fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-2"><?=$artist->getName()?></h3>
                            <p class="text-muted small"><?=$artist->getDescription()?></p>

                            <div class="card-actions">
                                <button class="btn btn-outline-primary btn-sm btn-ver-info" data-item="<?=$artist->getName()?>">Ver</button>
                                <?php if(isset($_SESSION["login"])){ ?>
                                <form method="post" action="./edit" class="m-0">
                                    <input type="hidden" id="id" name="id" class="form-control" placeholder="" value="<?=$artist->getId()?>" required>
                                    <button type="submit" class="btn btn-outline-accent btn-sm">Editar</button>
                                </form>
                                <form method="post" action="./delete" class="m-0">
                                    <input type="hidden" id="id" name="id" class="form-control" placeholder="" value="<?=$artist->getId()?>" required>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>

        </div>
    </div>
</section>
