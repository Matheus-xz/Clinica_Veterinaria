<?php   
    require_once('config.php');

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica Veterinária</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <section id="area-busca">
        <input type="text" placeholder="Informe nome do animal">
        <button>Buscar</button>
    </section>

    <section id="resultados">

    <?php
        $animalView = new AnimalView();
        $animalView->ExibirAnimais();
    ?>
    </section>
</body>
</html>