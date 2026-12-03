<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablas de Multiplicar en PHP</title>
    <style>
        body {
            background-color: #cde8a6;
            font-family: 'Arial Black', Impact, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            color: #1f2e16;
            font-size: 2.5rem;
            letter-spacing: 2px;
            margin: 10px 0 25px 0;
            text-align: center;
        }

        .contenedor {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            max-width: 950px;
            width: 100%;
        }

        .tarjeta {
            background-color: #ffffff;
            border: 3px solid #000000;
            border-radius: 20px;
            padding: 15px 10px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .fila {
            font-size: 1.2rem;
            color: #1a1a1a;
            line-height: 1.6;
        }
    </style>
</head>

<body>

    <h1>TABLAS DE MULTIPLICAR</h1>

    <div class="contenedor">
        <?php
        // Bucle externo: tablas del 1 al 12
        for ($i = 1; $i <= 12; $i++) {
            echo '<div class="tarjeta">';
            
            // Bucle interno: multiplicador del 1 al 10 (cambia 10 por 12 si prefieres hasta x12)
            for ($j = 1; $j <= 10; $j++) {
                $resultado = $i * $j;
                echo "<div class='fila'>$i x $j = $resultado</div>";
            }
            
            echo '</div>';
        }
        ?>
    </div>

</body>

</html>