<!-- <?php
require_once "../../function/autoload.php";

(new Autenticacion())->log_out();

header('Location:../index.php?sec=login');

?> -->

esto esta hecho para agregar en acciones futuras 
despues se muestra en views logout.php


<!-- la vista seria asi -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Logout</title>
</head>
<body>
    <div class="container">
        <h1>Has cerrado sesión correctamente</h1>
        <a href="../index.php?sec=login" class="btn">Iniciar sesión de nuevo</a>
    </div>
</body>
</html> 
<!-- con css -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: var(--bg);
        color: var(--text);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        text-align: center;
        background-color: var(--card);
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background-color: var(--accent);
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
    }
    .btn:hover {
        background-color: var(--accent-dark);
    }
</style>    



<!-- agregar log out cuando inicie sesion  -->