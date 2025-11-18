<?php
include('../../../assets/php/template.php');
$temp = new Template('Cambiar contraseña');
if (!$temp->validate_session()) {
    header('Location: ' . $temp->siteURL . 'login/');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es" data-footer="true" data-override='{"showSettings":false,"attributes": {"placement": "vertical" }}'>

<head>
    <?php $temp->head() ?>
</head>

<body>
    <div id="root">
        <?php $temp->nav() ?>

        <main>
            <div class="container">
                <!-- Title and Top Buttons Start -->
                <div class="page-title-container">
                    <div class="row">
                        <!-- Title Start -->
                        <div class="col-12 col-md-7">
                            <h1 class="mb-0 pb-0 display-4" id="title"><?php echo $temp->titulo ?></h1>
                            <nav class="breadcrumb-container d-inline-block" aria-label="breadcrumb">
                                <ul class="breadcrumb pt-0">
                                    <li class="breadcrumb-item"><a href="<?php echo $temp->siteURL ?>">Inicio</a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo $temp->siteURL ?>configuracion/">Cambiar contraseña</a></li>
                                </ul>
                            </nav>
                        </div>
                        <!-- Title End -->
                    </div>
                </div>
                <!-- Title and Top Buttons End -->

                <!-- Content Start -->
                <div class="row">
                    <div id="col-create" class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <form autocomplete="off" id="form-crear">
                                    <input type="hidden" name="nombre" value="<?php echo $temp->usuario_nombre ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Contraseña actual</label>
                                        <input name="pass_ant" type="password" class="form-control" />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Contraseña nueva</label>
                                        <input name="pass" id="pass1" type="password" class="form-control" />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Repetir contraseña nueva</label>
                                        <input id="pass2" type="password" class="form-control" />
                                    </div>
                                </form>
                                <button type="button" class="btn btn-primary" id="btnCrear" onclick="crear()">Actualizar</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">

                    </div>
                </div>
                <!-- Content End -->
            </div>
        </main>
        <!-- Layout Footer Start -->
        <?php $temp->footer() ?>
        <!-- Layout Footer End -->
    </div>
    <!-- Theme Settings Modal Start -->
    <?php $temp->modalSettings() ?>
    <!-- Theme Settings Modal End -->

    <!-- Search Modal Start -->
    <?php $temp->modalSearch() ?>
    <!-- Search Modal End -->

    <?php $temp->scripts() ?>
    <script>
        function crear() {
            var ruta = '/cpanel/assets/API/usuarios/cambiarPassword/';
            const data = new FormData(document.getElementById('form-crear'));
            // POST
            if ($("#pass1").val() === $("#pass2").val()) {
                fetch(ruta, {
                        method: "POST",
                        body: data
                    })
                    .then(response => response.json())
                    .then(response => {
                        console.log(response);
                        if (response['success'] == 1) {
                            jQuery.notify({
                                title: '¡Exito!',
                                message: response['message']
                            },{
                                type: 'success',
                                delay: 5000,
                                placement: {
                                    from: 'top',
                                    align: 'right',
                                }
                            });
                        } else {
                            jQuery.notify({
                                title: '¡Error!',
                                message: 'Por favor, verifique las contraseñas proporcionadas.'
                            }, {
                                type: 'warning',
                                delay: 5000,
                                placement: {
                                    from: 'top',
                                    align: 'right',
                                }
                            });
                        }
                    });
            } else {
                jQuery.notify({
                    title: '¡Error!',
                    message: response['message']
                }, {
                    type: 'warning',
                    delay: 5000,
                    placement: {
                        from: 'top',
                        align: 'right',
                    },
                }, );
            }
        }
    </script>
</body>

</html>