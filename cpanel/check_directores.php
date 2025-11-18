<?php
include('../assets/php/template.php');
$db = new Conexion();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verificar Directores</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 5px; }
        h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background: #007bff; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .null { color: red; font-weight: bold; }
        .ok { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Verificación de Directores de Clubes</h1>

    <div class="section">
        <h2>1. Usuarios Directores Específicos</h2>
        <?php
        $sql = $db->query("SELECT ID, NOMBRE, EMAIL, ID_CLUB_ASIGNADO, ACTIVO
                           FROM SYSTEM_USUARIOS
                           WHERE NOMBRE IN ('director_guias', 'director_aventureros')");

        if ($sql && $sql->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Usuario</th><th>Email</th><th>Club Asignado</th><th>Activo</th></tr>";
            while($row = $sql->fetch_assoc()) {
                $club_asignado = $row['ID_CLUB_ASIGNADO']
                    ? "<span class='ok'>" . $row['ID_CLUB_ASIGNADO'] . "</span>"
                    : "<span class='null'>NULL/Sin asignar</span>";
                echo "<tr>";
                echo "<td>" . $row['ID'] . "</td>";
                echo "<td>" . $row['NOMBRE'] . "</td>";
                echo "<td>" . $row['EMAIL'] . "</td>";
                echo "<td>" . $club_asignado . "</td>";
                echo "<td>" . $row['ACTIVO'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No se encontraron usuarios con esos nombres.</p>";
        }
        ?>
    </div>

    <div class="section">
        <h2>2. Últimos 5 Clubes Creados</h2>
        <?php
        $sql_clubes = $db->query("SELECT c.ID, c.NOMBRE, c.ID_DIRECTOR_USUARIO, c.IMAGEN_URL, u.NOMBRE as DIRECTOR_NOMBRE
                                  FROM VRE_CLUBES c
                                  LEFT JOIN SYSTEM_USUARIOS u ON c.ID_DIRECTOR_USUARIO = u.ID
                                  ORDER BY c.ID DESC
                                  LIMIT 5");

        if ($sql_clubes && $sql_clubes->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID Club</th><th>Nombre Club</th><th>ID Director</th><th>Nombre Director</th><th>Imagen URL</th></tr>";
            while($club = $sql_clubes->fetch_assoc()) {
                $id_director = $club['ID_DIRECTOR_USUARIO']
                    ? "<span class='ok'>" . $club['ID_DIRECTOR_USUARIO'] . "</span>"
                    : "<span class='null'>NULL</span>";
                $nombre_director = $club['DIRECTOR_NOMBRE']
                    ? $club['DIRECTOR_NOMBRE']
                    : "<span class='null'>N/A</span>";
                $imagen = $club['IMAGEN_URL']
                    ? "<span class='ok'>" . $club['IMAGEN_URL'] . "</span>"
                    : "<span class='null'>NULL</span>";

                echo "<tr>";
                echo "<td>" . $club['ID'] . "</td>";
                echo "<td>" . $club['NOMBRE'] . "</td>";
                echo "<td>" . $id_director . "</td>";
                echo "<td>" . $nombre_director . "</td>";
                echo "<td style='font-size:10px;'>" . $imagen . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        ?>
    </div>

    <div class="section">
        <h2>3. Última Directiva de Clubes</h2>
        <?php
        $sql_directiva = $db->query("SELECT * FROM VRE_DIRECTIVA_CLUBES ORDER BY ID DESC LIMIT 5");

        if ($sql_directiva && $sql_directiva->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID Directiva</th><th>ID Club</th><th>Director Nombre</th><th>Director Email</th><th>Estado</th></tr>";
            while($dir = $sql_directiva->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $dir['ID'] . "</td>";
                echo "<td>" . $dir['ID_CLUB'] . "</td>";
                echo "<td>" . ($dir['DIRECTOR_NOMBRE'] ? $dir['DIRECTOR_NOMBRE'] : '<span class="null">N/A</span>') . "</td>";
                echo "<td>" . ($dir['DIRECTOR_EMAIL'] ? $dir['DIRECTOR_EMAIL'] : '<span class="null">N/A</span>') . "</td>";
                echo "<td>" . ($dir['ESTADO'] ? $dir['ESTADO'] : '<span class="null">N/A</span>') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        ?>
    </div>

    <div class="section">
        <h2>4. Verificación Cruzada: Usuarios con Club Asignado</h2>
        <?php
        $sql_con_club = $db->query("SELECT u.ID, u.NOMBRE, u.EMAIL, u.ID_CLUB_ASIGNADO, c.NOMBRE as CLUB_NOMBRE
                                    FROM SYSTEM_USUARIOS u
                                    LEFT JOIN VRE_CLUBES c ON u.ID_CLUB_ASIGNADO = c.ID
                                    WHERE u.ID_CLUB_ASIGNADO IS NOT NULL
                                    ORDER BY u.ID DESC
                                    LIMIT 10");

        if ($sql_con_club && $sql_con_club->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID Usuario</th><th>Nombre Usuario</th><th>Email</th><th>ID Club</th><th>Nombre Club</th></tr>";
            while($row = $sql_con_club->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['ID'] . "</td>";
                echo "<td>" . $row['NOMBRE'] . "</td>";
                echo "<td>" . $row['EMAIL'] . "</td>";
                echo "<td class='ok'>" . $row['ID_CLUB_ASIGNADO'] . "</td>";
                echo "<td>" . ($row['CLUB_NOMBRE'] ? $row['CLUB_NOMBRE'] : '<span class="null">CLUB NO EXISTE</span>') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='null'>No hay usuarios con club asignado!</p>";
        }
        ?>
    </div>

</body>
</html>
