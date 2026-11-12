<?php
require_once __DIR__.'/../models/Vehiculo.php';
class TiendaController {
    private Vehiculo $modelo;
    public function __construct(PDO $pdo) { $this->modelo=new Vehiculo($pdo); }
    public function mostrar(string $pagina,string $tipo): void {
        $tipos=$this->modelo->tipos();
        if ($pagina==='unificacion') {
            $vehiculos=$this->modelo->unificados();
            $titulo='Vista unificada';
        } elseif ($pagina==='catalogo') {
            if ($tipo!=='todos' && !isset($tipos[$tipo])) { http_response_code(404); $tipo='todos'; }
            $vehiculos=$this->modelo->disponibles($tipo);
            $titulo='Vehículos disponibles';
        } else {
            $pagina='inicio'; $titulo='Inicio'; $vehiculos=$this->modelo->disponibles();
        }
        require __DIR__.'/../views/layout.php';
    }
}
