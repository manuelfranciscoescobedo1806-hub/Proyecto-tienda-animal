<?php
    class Conexion {
        private $conexion;

        public function __construct() {
            $this->conexion = new mysqli("localhost", "root", "", "entremascotas");
            if($this->conexion->connect_error){
                die("Error en la conexión: " . $this->conexion->connect_error);
            }
        }

        public function getConexion() {
            return $this->conexion;
        }

        public function cerrarConexion() {
            if($this->conexion) {
                $this->conexion->close();
            }
        }
    }
?>
