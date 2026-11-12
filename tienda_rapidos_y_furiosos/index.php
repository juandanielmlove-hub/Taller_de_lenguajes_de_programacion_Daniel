<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/controllers/TiendaController.php';
$pagina=isset($_GET['pagina']) && is_string($_GET['pagina']) ? $_GET['pagina'] : 'inicio';
$tipo=isset($_GET['tipo']) && is_string($_GET['tipo']) ? $_GET['tipo'] : 'todos';
(new TiendaController($pdo))->mostrar($pagina,$tipo);
