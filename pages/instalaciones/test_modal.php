<?php
include('../../assets/php/template.php');
$temp = new Template('Test Modal');

if (!$temp->validate_session()) {
    header('Location: ' . $temp->siteURL . 'login/');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es" data-footer="true">
<head>
    <?php $temp->head() ?>
</head>
<body>
    <div id="root">
        <?php $temp->nav() ?>
        <main>
            <div class="container">
                <h1>Test Modal - Instalaciones</h1>

                <div class="mb-3">
                    <button type="button" class="btn btn-primary" onclick="testFunction()">
                        Test 1: Función Simple
                    </button>
                </div>

                <div class="mb-3">
                    <button type="button" class="btn btn-success" onclick="abrirFormularioCrear()">
                        Test 2: Función Original
                    </button>
                </div>

                <div class="mb-3">
                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalInstalacion">
                        Test 3: Bootstrap Directo
                    </button>
                </div>

                <div id="output" class="mt-3 p-3 bg-light"></div>
            </div>
        </main>
        <?php $temp->footer() ?>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalInstalacion" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Test Modal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Si ves esto, el modal funciona!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <?php $temp->modalSettings() ?>
    <?php $temp->modalSearch() ?>
    <?php $temp->scripts() ?>

    <script>
        const output = document.getElementById('output');

        function log(msg) {
            output.innerHTML += '<p>' + msg + '</p>';
            console.log(msg);
        }

        function testFunction() {
            log('✅ Test 1: La función JavaScript funciona');
            alert('Función simple funciona!');
        }

        let modalInstalacion;

        function abrirFormularioCrear() {
            log('🔄 Test 2: Intentando abrir modal...');

            try {
                if (!modalInstalacion) {
                    log('⚠️ Modal no inicializado, inicializando ahora...');
                    const modalElement = document.getElementById('modalInstalacion');

                    if (!modalElement) {
                        log('❌ ERROR: No se encuentra el elemento modalInstalacion');
                        return;
                    }

                    log('✅ Elemento encontrado, creando instancia de Bootstrap Modal');
                    modalInstalacion = new bootstrap.Modal(modalElement);
                }

                log('✅ Mostrando modal...');
                modalInstalacion.show();
                log('✅ Modal.show() ejecutado');

            } catch(error) {
                log('❌ ERROR: ' + error.message);
                console.error(error);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            log('📄 DOM Cargado');

            try {
                const modalElement = document.getElementById('modalInstalacion');
                if (modalElement) {
                    log('✅ Modal element encontrado en DOM');
                    modalInstalacion = new bootstrap.Modal(modalElement);
                    log('✅ Modal inicializado correctamente');
                } else {
                    log('❌ ERROR: Modal element NO encontrado');
                }
            } catch(error) {
                log('❌ ERROR al inicializar: ' + error.message);
                console.error(error);
            }
        });
    </script>
</body>
</html>
