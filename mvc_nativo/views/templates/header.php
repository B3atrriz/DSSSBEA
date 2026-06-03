<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataAudit Labs - <?php echo $title ?? 'Gestión de Tareas'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>">DataAudit Labs</a>
            <?php if(Session::isLoggedIn()): ?>
                <div class="navbar-nav ms-auto">
                    <span class="nav-item nav-link text-light">
                        <i class="bi bi-person"></i> <?php echo Session::get('user_name'); ?>
                    </span>
                    <a class="nav-item nav-link" href="<?php echo BASE_URL; ?>tasks/index">Tareas</a>
                    <a class="nav-item nav-link" href="<?php echo BASE_URL; ?>tasks/create">Nueva Tarea</a>
                    <a class="nav-item nav-link" href="<?php echo BASE_URL; ?>auth/logout">Cerrar Sesión</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container mt-4">