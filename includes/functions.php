<?php
// Funciones útiles para todo el sistema

function formatCurrency($amount) {
    // Manejar valores nulos o no numéricos
    if ($amount === null || !is_numeric($amount)) {
        return '$0.00';
    }
    return '$' . number_format((float)$amount, 2);
}

function formatDate($date, $format = 'd/m/Y') {
    // Manejar valores nulos o fechas inválidas
    if ($date === null || trim($date) === '' || strtotime($date) === false) {
        return 'N/A';
    }
    return date($format, strtotime($date));
}

function getServicios() {
    global $pdo;
    return $pdo->query("SELECT id, nombre, precio FROM servicios WHERE activo = 1 ORDER BY nombre")->fetchAll();
}

function getClientes() {
    global $pdo;
    return $pdo->query("SELECT id, nombre FROM usuarios WHERE rol = 'cliente' ORDER BY nombre")->fetchAll();
}

function getEmpleados() {
    global $pdo;
    return $pdo->query("SELECT id, nombre FROM usuarios WHERE rol = 'empleado' ORDER BY nombre")->fetchAll();
}

function getProductosInventario() {
    global $pdo;
    return $pdo->query("SELECT id, producto, cantidad FROM inventario ORDER BY producto")->fetchAll();
}

function registrarEgreso($monto, $categoria, $descripcion, $usuario_id, $comprobante = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO transacciones (tipo, monto, categoria, descripcion, usuario_id, comprobante) 
                          VALUES ('egreso', ?, ?, ?, ?, ?)");
    return $stmt->execute([$monto, $categoria, $descripcion, $usuario_id, $comprobante]);
}

function registrarIngreso($monto, $categoria, $descripcion, $usuario_id, $comprobante = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO transacciones (tipo, monto, categoria, descripcion, usuario_id, comprobante) 
                          VALUES ('ingreso', ?, ?, ?, ?, ?)");
    return $stmt->execute([$monto, $categoria, $descripcion, $usuario_id, $comprobante]);
}

function generarReporteServicios($empleado_id = null, $fecha_inicio = null, $fecha_fin = null) {
    global $pdo;
    
    $query = "SELECT sr.*, s.nombre as servicio_nombre, 
              c.nombre as cliente_nombre, e.nombre as empleado_nombre
              FROM servicios_realizados sr
              JOIN servicios s ON sr.servicio_id = s.id
              JOIN usuarios c ON sr.cliente_id = c.id
              JOIN usuarios e ON sr.empleado_id = e.id";
    
    $conditions = [];
    $params = [];
    
    if ($empleado_id) {
        $conditions[] = "sr.empleado_id = ?";
        $params[] = $empleado_id;
    }
    
    if ($fecha_inicio) {
        $conditions[] = "DATE(sr.fecha) >= ?";
        $params[] = $fecha_inicio;
    }
    
    if ($fecha_fin) {
        $conditions[] = "DATE(sr.fecha) <= ?";
        $params[] = $fecha_fin;
    }
    
    if (!empty($conditions)) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $query .= " ORDER BY sr.fecha DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
?>