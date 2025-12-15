<?php
    require_once 'Conexion.php';
    require_once 'EmpresaProveedor.php';

    class EmpresaProveedorController {
        private $conexion;

        public function __construct() {
            $this->conexion = new Conexion();
        }

        // Listar todos los registros de EMPRESA_PROVEEDOR
        public function listarEmpresas() {
            $db = $this->conexion->getConexion();
            $query = "SELECT * FROM EMPRESA_PROVEEDOR";
            $resultado = $db->query($query);
            $empresas = [];
            while ($row = $resultado->fetch_assoc()) {
                $empresas[] = $row;
            }
            return $empresas;
        }

        // Listar empresas filtradas por tipo
        public function listarEmpresasPorTipo($tipo) {
            $db = $this->conexion->getConexion();
            $stmt = $db->prepare("SELECT * FROM EMPRESA_PROVEEDOR WHERE tipo = ?");
            $stmt->bind_param("s", $tipo);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $empresas = [];
            while ($row = $resultado->fetch_assoc()) {
                $empresas[] = $row;
            }
            return $empresas;
        }

        // Obtener datos de una empresa por ID
        public function obtenerEmpresa($id) {
            return EmpresaProveedor::obtenerEmpresaPorId($this->conexion, $id);
        }

        // Insertar un nuevo registro en EMPRESA_PROVEEDOR
        public function insertarEmpresa($data) {
            $empresa = new EmpresaProveedor(
                $data['tipo'],
                $data['nombre'],
                $data['cif'],
                $data['domicilio'],
                $data['pagina_web'],
                $data['metodo_pedido'],
                $data['forma_pago'],
                isset($data['id_comercial']) ? $data['id_comercial'] : null,
                isset($data['fk_tipo_producto']) ? $data['fk_tipo_producto'] : null
            );
            if(!$empresa->validarDatos()){
                return ['errores' => $empresa->getErrores()];
            }
            $id = $empresa->insertarEmpresa($this->conexion);
            return ['id' => $id];
        }
        
        // Editar un registro existente en EMPRESA_PROVEEDOR
        public function editarEmpresa($id, $data) {
            $empresaDatos = EmpresaProveedor::obtenerEmpresaPorId($this->conexion, $id);
            if(!$empresaDatos) {
                return ['error' => "Empresa no encontrada."];
            }
            $empresa = new EmpresaProveedor(
                $data['tipo'],
                $data['nombre'],
                $data['cif'],
                $data['domicilio'],
                $data['pagina_web'],
                $data['metodo_pedido'],
                $data['forma_pago'],
                isset($data['id_comercial']) ? $data['id_comercial'] : null,
                isset($data['fk_tipo_producto']) ? $data['fk_tipo_producto'] : null,
                $id
            );
            if(!$empresa->validarDatos()){
                return ['errores' => $empresa->getErrores()];
            }
            $empresa->actualizarEmpresa($this->conexion);
            return ['mensaje' => "Empresa actualizada correctamente."];
        }

        // Eliminar un registro de EMPRESA_PROVEEDOR
        public function eliminarEmpresa($id) {
            $db = $this->conexion->getConexion();
        
            // 1. Obtener id_comercial de la empresa a eliminar
            $stmt = $db->prepare("SELECT id_comercial FROM EMPRESA_PROVEEDOR WHERE id_empresa = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $empresa = $resultado->fetch_assoc();
            $id_comercial = $empresa['id_comercial'];
        
            // 2. Eliminar empresa
            $query = $db->prepare("DELETE FROM EMPRESA_PROVEEDOR WHERE id_empresa = ?");
            $query->bind_param("i", $id);
            if(!$query->execute()) {
                return ['error' => "Error al eliminar empresa: " . $query->error];
            }
        
            // 3. Verificar si ese comercial está en uso por otras empresas
            $check = $db->prepare("SELECT COUNT(*) AS total FROM EMPRESA_PROVEEDOR WHERE id_comercial = ?");
            $check->bind_param("i", $id_comercial);
            $check->execute();
            $resCheck = $check->get_result()->fetch_assoc();
        
            if ($resCheck['total'] == 0 && $id_comercial !== null) {
                // 4. Eliminar el comercial
                $deleteCom = $db->prepare("DELETE FROM COMERCIAL WHERE id_comercial = ?");
                $deleteCom->bind_param("i", $id_comercial);
                $deleteCom->execute();
            }
        
            return ['mensaje' => "Empresa (y comercial si no estaba en uso) eliminados correctamente."];
        }

        public function listarComerciales() {
            $db = $this->conexion->getConexion(); // Reutilizas la conexión ya establecida
            $query = "SELECT * FROM comercial";
            $resultado = $db->query($query);
            $comerciales = [];
            while ($row = $resultado->fetch_assoc()) {
                $comerciales[] = $row;
            }
            return $comerciales;
        }

        // Obtener un comercial por ID
        public function obtenerComercial($id) {
            return Comercial::obtenerComercialPorId($this->conexion, $id);
        }

        // Eliminar un comercial
        public function eliminarComercial($id) {
            $db = $this->conexion->getConexion();
            try {
                $query = $db->prepare("DELETE FROM COMERCIAL WHERE id_comercial = ?");
                $query->bind_param("i", $id);
                $query->execute();
                return ['mensaje' => "Comercial eliminado correctamente."];
            } catch (mysqli_sql_exception $e) {
                return ['error' => "No se puede eliminar este comercial porque está asociado a una empresa."];
            }
        }
        
        public function editarComercial($id, $data) {
            $db = $this->conexion->getConexion();
            $stmt = $db->prepare("UPDATE COMERCIAL SET nombre = ?, telefono = ?, email = ?, empresa_origen = ? WHERE id_comercial = ?");
            $stmt->bind_param("ssssi", $data['nombre'], $data['telefono'], $data['email'], $data['empresa_origen'], $id);
        
            if (!$stmt->execute()) {
                return ['error' => "Error al actualizar: " . $stmt->error];
            }
        
            return ['mensaje' => "Comercial actualizado correctamente."];
        }

    }
?>
