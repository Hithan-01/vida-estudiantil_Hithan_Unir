<?php
include('../../assets/php/template.php');
$temp = new Template('Test Permisos');

// Validar sesión
if (!$temp->validate_session()) {
    echo "Sesión inválida";
    exit();
}

echo "<h1>Test de Permisos - Instalaciones</h1>";
echo "<pre>";
echo "Usuario: " . $temp->usuario_nombre . "\n";
echo "Categoría: " . $temp->usuario_categoria . "\n";
echo "\n";
echo "Permisos Instalaciones:\n";
echo "- Ver: " . ($temp->tiene_permiso('instalaciones', 'ver') ? 'SÍ ✅' : 'NO ❌') . "\n";
echo "- Crear: " . ($temp->tiene_permiso('instalaciones', 'crear') ? 'SÍ ✅' : 'NO ❌') . "\n";
echo "- Editar: " . ($temp->tiene_permiso('instalaciones', 'editar') ? 'SÍ ✅' : 'NO ❌') . "\n";
echo "- Eliminar: " . ($temp->tiene_permiso('instalaciones', 'eliminar') ? 'SÍ ✅' : 'NO ❌') . "\n";
echo "\n";
echo "Permisos Galería:\n";
echo "- Ver: " . ($temp->tiene_permiso('galeria', 'ver') ? 'SÍ ✅' : 'NO ❌') . "\n";
echo "</pre>";

$puede_crear = $temp->tiene_permiso('instalaciones', 'crear');
echo "<h2>Resultado:</h2>";
echo "<p>\$puede_crear = " . ($puede_crear ? 'true' : 'false') . "</p>";

if($puede_crear) {
    echo '<button type="button" class="btn btn-primary" onclick="alert(\'Funciona!\')">Test Button</button>';
} else {
    echo '<p style="color:red;">El botón NO se renderizará porque no tienes permiso de CREAR</p>';
}
?>
