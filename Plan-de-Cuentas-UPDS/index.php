<?php
session_start();
require "BD/conexion.php";

if (!isset($_SESSION['idUsuario'])) {
        header("Location: AUTH/login.php");
        exit;
}
require_once __DIR__ . '/TEMPLATE/header.php';
?>

<div class="container my-4">
    <div class="card">
        <div class="card-body text-center">
            <h1 class="mb-3">Bienvenido a la Plataforma Educativa</h1>
            <p class="lead">
            Plataforma para administrar cursos, roles y usuarios.
            </p>
            <p class="d-flex gap-2 justify-content-center mt-3">
                <a href="SECCION/CURSOS/index.php" class="btn btn-primary btn-lg">📚 Ver Cursos</a>
                <a href="AUTH/logout.php" class="btn btn-secondary btn-lg">🚪 Cerrar sesión</a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/TEMPLATE/footer.php'; ?>
