<?php
class Mascota {
    
    private $pdo;

    
    public function __construct($conexion) {
        $this->pdo = $conexion;
    }

   
    public function registrar($nombre, $especie, $raza, $peso, $dni_propietario, $observaciones) {
        try {
           
            $stmtProp = $this->pdo->prepare("SELECT dni FROM propietarios WHERE dni = :dni");
            $stmtProp->execute([':dni' => $dni_propietario]);
            
           
            if ($stmtProp->rowCount() == 0) {
                $stmtInsProp = $this->pdo->prepare("INSERT INTO propietarios (dni, nombre_completo) VALUES (:dni, 'Propietario Registrado')");
                $stmtInsProp->execute([':dni' => $dni_propietario]);
            }

           
            $sql = "INSERT INTO mascotas (nombre, especie, raza, peso, dni_propietario, observaciones) 
                    VALUES (:nombre, :especie, :raza, :peso, :dni_propietario, :observaciones)";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nombre'          => $nombre,
                ':especie'         => $especie,
                ':raza'            => $raza,
                ':peso'            => $peso,
                ':dni_propietario' => $dni_propietario,
                ':observaciones'   => $observaciones
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    
    public function actualizar($id, $nombre, $especie, $raza, $peso, $dni_propietario, $observaciones) {
        try {
            $sql = "UPDATE mascotas 
                    SET nombre = :nombre, 
                        especie = :especie, 
                        raza = :raza, 
                        peso = :peso, 
                        dni_propietario = :dni_propietario, 
                        observaciones = :observaciones 
                    WHERE id = :id";
                    
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id'              => $id,
                ':nombre'          => $nombre,
                ':especie'         => $especie,
                ':raza'            => $raza,
                ':peso'            => $peso,
                ':dni_propietario' => $dni_propietario,
                ':observaciones'   => $observaciones
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

 
    public function eliminar($id) {
        try {
            $sql = "DELETE FROM mascotas WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

  
    public function obtenerPaginadas($limite = 5, $offset = 0) {
        try {
            $sql = "SELECT m.*, p.nombre_completo AS propietario 
                    FROM mascotas m 
                    LEFT JOIN propietarios p ON m.dni_propietario = p.dni 
                    ORDER BY m.id DESC 
                    LIMIT :limite OFFSET :offset";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

   
    public function contarTotal() {
        try {
            $sql = "SELECT COUNT(*) FROM mascotas";
            return (int) $this->pdo->query($sql)->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }
}
?>