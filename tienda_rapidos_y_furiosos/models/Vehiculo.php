<?php
class Vehiculo {
    private PDO $pdo;
    private array $tipos = ['autos'=>'Auto','motocicletas'=>'Motocicleta','camionetas'=>'Camioneta','camiones'=>'Camión','autobuses'=>'Autobús'];
    public function __construct(PDO $pdo) { $this->pdo=$pdo; }
    public function tipos(): array { return $this->tipos; }
    public function disponibles(string $tipo='todos'): array {
        if ($tipo==='todos') {
            $sql='SELECT * FROM vista_vehiculos_unificados WHERE stock > 0 ORDER BY tipo,marca,modelo';
        } elseif (isset($this->tipos[$tipo])) {
            $sql="SELECT :tipo AS tipo,id,marca,modelo,anio,combustible,precio,stock FROM `$tipo` WHERE stock > 0 ORDER BY marca,modelo";
            $stmt=$this->pdo->prepare($sql);
            $stmt->execute(['tipo'=>$this->tipos[$tipo]]);
            return $stmt->fetchAll();
        } else { return []; }
        return $this->pdo->query($sql)->fetchAll();
    }
    public function unificados(): array {
        return $this->pdo->query('SELECT * FROM vista_vehiculos_unificados ORDER BY tipo,marca,modelo')->fetchAll();
    }
}
