<?php
$titulo = "La Gran Depresión";
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?php echo $titulo; ?></title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .jumbotron {
      background-image: url('imagenes/depresion.jpg');
      background-size: cover;
      background-position: center;
      color: white;
    }

    .jumbotron .container {
      background-color: rgba(0,0,0,0.6);
      padding: 30px;
      border-radius: 10px;
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
  <a class="navbar-brand" href="#">Historia</a>
</nav>

<main role="main">

  <!-- JUMBOTRON -->
  <div class="jumbotron">
    <div class="container">
      <h1 class="display-3"><?php echo $titulo; ?></h1>
      <p>
        Fue una crisis económica mundial iniciada en 1929 con la caída de la Bolsa de Nueva York,
        afectando a varios países.
      </p>

      <p><strong>Fecha:</strong> 23/03/26</p>

      <p>
        <a class="btn btn-primary btn-lg" 
           href="https://e1.portalacademico.cch.unam.mx/alumno/historiauniversal2/unidad2/crisisEconomica1929/crisis1929" 
           target="_blank">
           Saber más
        </a>
      </p>
    </div>
  </div>

  <!-- COLUMNAS -->
  <div class="container">
    <div class="row">

      <div class="col-md-4">
        <h2>¿Qué fue?</h2>
        <p>
          Fue una crisis económica mundial que se extendió durante la década de 1930
          y afectó a la economía global.
        </p>
      </div>

      <div class="col-md-4">
        <h2>Causas</h2>
        <p>
          Sobreproducción, especulación en la bolsa, uso excesivo de créditos
          y falta de regulación financiera.
        </p>
      </div>

      <div class="col-md-4">
        <h2>Consecuencias</h2>
        <p>
          Desempleo masivo, quiebra de bancos, cierre de empresas
          y crisis social en muchos países.
        </p>
      </div>

    </div>

    <hr>

    <!-- IMPACTO -->
    <div>
      <h2>Impacto</h2>
      <p>
        La Gran Depresión provocó cambios en la economía mundial,
        aumentando la intervención del Estado.
      </p>
    </div>

    <hr>

    <!-- REFERENCIAS -->
    <div>
      <h5>Referencias</h5>

      <p>
        Vázquez Limón, M. I. (s.f.). <i>Conciencia histórica 3: La realidad actual en perspectiva histórica</i>. Conexión.
      </p>

      <p>
        Martínez Cruz, V. (2017). <i>Crisis económica de 1929</i>. Portal Académico del CCH, UNAM.
        https://e1.portalacademico.cch.unam.mx/alumno/historiauniversal2/unidad2/crisisEconomica1929/crisis1929
      </p>
    </div>

  </div>

</main>

<!-- FOOTER -->
<footer class="container">
  <p>© 2026 Proyecto escolar</p>
</footer>

</body>
</html>