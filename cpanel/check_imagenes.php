<?php
include('../assets/php/template.php');
$db = new Conexion();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verificar URLs de Imágenes</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #007bff; color: white; }
        .ok { color: green; }
        .error { color: red; }
        img { max-width: 100px; max-height: 100px; }
    </style>
</head>
<body>
    <h1>URLs de Imágenes en la Base de Datos</h1>

    <h2>Ministerios</h2>
    <?php
    $sql = $db->query("SELECT ID, NOMBRE, IMAGEN_URL FROM VRE_MINISTERIOS WHERE IMAGEN_URL IS NOT NULL AND IMAGEN_URL != '' LIMIT 5");
    if ($sql && $sql->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Nombre</th><th>URL en BD</th><th>Preview</th></tr>";
        while($row = $sql->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['ID'] . "</td>";
            echo "<td>" . $row['NOMBRE'] . "</td>";
            echo "<td>" . htmlspecialchars($row['IMAGEN_URL']) . "</td>";
            echo "<td><img src='" . htmlspecialchars($row['IMAGEN_URL']) . "' onerror='this.src=\"\"; this.alt=\"ERROR 404\"'></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>

    <h2>Clubes</h2>
    <?php
    $sql = $db->query("SELECT ID, NOMBRE, IMAGEN_URL FROM VRE_CLUBES WHERE IMAGEN_URL IS NOT NULL AND IMAGEN_URL != '' LIMIT 5");
    if ($sql && $sql->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Nombre</th><th>URL en BD</th><th>Preview</th></tr>";
        while($row = $sql->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['ID'] . "</td>";
            echo "<td>" . $row['NOMBRE'] . "</td>";
            echo "<td>" . htmlspecialchars($row['IMAGEN_URL']) . "</td>";
            echo "<td><img src='" . htmlspecialchars($row['IMAGEN_URL']) . "' onerror='this.src=\"\"; this.alt=\"ERROR 404\"'></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No hay clubes con imágenes</p>";
    }
    ?>

    <h2>Archivos Físicos en /uploads/</h2>
    <?php
    echo "<pre>";
    $uploads = glob("../../uploads/**/*.*");
    foreach($uploads as $file) {
        $relativePath = str_replace("../../", "/", $file);
        echo $relativePath . "\n";
    }
    echo "</pre>";
    ?>

    <h2>Archivos Físicos en /assets/uploads/</h2>
    <?php
    echo "<pre>";
    $assetsUploads = glob("../uploads/**/*.*");
    if (count($assetsUploads) > 0) {
        foreach($assetsUploads as $file) {
            $relativePath = str_replace("../", "/assets/", $file);
            echo $relativePath . "\n";
        }
    } else {
        echo "No hay archivos en /assets/uploads/\n";
    }
    echo "</pre>";
    ?>

</body>
</html>
