<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buscar jugadores por nacionalidad</title>
</head>
<body>
    <h1>Buscar jugadores por nacionalidad</h1>

    <form action="search_player.php" method="GET">
        Nacionalidad: <input type="text" name="nacionalidad" />
        <input type="submit" name="buscar" value="Buscar">
    </form>

    <br/>

    <?php
    if (isset($_GET['nacionalidad'])) {
        $busqueda = trim($_GET['nacionalidad']);

        if ($busqueda != "") {
            echo "<h2>Resultados para: " . $busqueda . "</h2>";

            if (isset($_SESSION['lista_jugadores'])) {
                $encontrados = 0;
                echo "<ul>";

                foreach ($_SESSION['lista_jugadores'] as $posicion => $jugador) {
                    if (strtolower($jugador['nacionalidad']) == strtolower($busqueda)) {
                        $encontrados++;
                        echo "<li>" . $jugador['nom'] . " : " . $jugador['nacionalidad'];
                        echo " [ <a href='show_player.php?id=$posicion'>Detalles</a> ]";
                        echo " [ <a href='edit_player.php?id=$posicion'>Modificar</a> ]";
                        echo " [ <a href='del_player.php?id=$posicion'>Borrar</a> ]";
                        echo "</li>";
                    }
                }

                echo "</ul>";

                if ($encontrados == 0) {
                    echo "No se encontraron jugadores de esa nacionalidad.<br/>";
                }
            } else {
                echo "Lista de jugadores vacia.<br/>";
            }
        } else {
            echo "Escribe una nacionalidad para buscar.<br/>";
        }
    }
    ?>

    <br/>
    <a href="index.php">Inicio</a>
</body>
</html>
<?php
session_start();
?>
<html>
<head>
    <title>Listado jugadores</title>
</head>
<body>
    <h1>Listado jugadores</h1>

    <form action="index.php" method="GET">
        Nacionalidad: <input type="text" name="nacionalidad" value="<?= isset($_GET['nacionalidad']) ? $_GET['nacionalidad'] : '' ?>" />
        <input type="submit" name="buscar" value="Buscar">
    </form>

    <br/>

    <?php
    $filtro = "";
    if (isset($_GET['nacionalidad'])) {
        $filtro = trim($_GET['nacionalidad']);
    }

    if (isset($_SESSION['lista_jugadores'])) {
        echo "<ul>";
        foreach ($_SESSION['lista_jugadores'] as $posicion => $jugador) {
            if ($filtro == "" || strtolower($jugador['nacionalidad']) == strtolower($filtro)) {
                echo "<li>" . $jugador['nom'] . " : " . $jugador['nacionalidad'];
                echo " [ <a href='show_player.php?id=$posicion'>Detalles</a> ]";
                echo " [ <a href='edit_player.php?id=$posicion'>Modificar</a> ]";
                echo " [ <a href='del_player.php?id=$posicion'>Borrar</a> ]";
                echo "</li>";
            }
        }
        echo "</ul>";
    } else {
        echo "Lista de jugadores vacia.<br/>";
    }
    ?>

    <br/>
    <a href="add_player.php">Añadir jugadores</a> | <a href="reset.php">Borrar lista</a>
</body>
</html>
