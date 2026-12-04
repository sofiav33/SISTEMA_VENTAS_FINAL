<?php
/* Encabezado HTML común (template BRACKET). Requiere $titulo definido. */
?>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta -->
    <meta name="description" content="Sistema de Ventas - Programación IV">
    <meta name="author" content="UniNorte">

    <title><?php echo isset($titulo) ? $titulo . " | " : ""; ?>Sistema de Ventas</title>

    <!-- vendor css -->
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link href="../../public/lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="../../public/lib/jquery-switchbutton/jquery.switchButton.css" rel="stylesheet">
    <link href="../../public/lib/datatables/jquery.dataTables.css" rel="stylesheet">

    <!-- Bracket CSS -->
    <link rel="stylesheet" href="../../public/css/bracket.css">
    <!-- Ajustes propios del sistema -->
    <link rel="stylesheet" href="../../public/css/app.css">
