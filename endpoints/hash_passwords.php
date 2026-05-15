<?php
require_once 'db.php';

header('Content-Type: application/json');

// Solo ejecutar si hay un parámetro especial (seguridad básica)
if (!isset($_GET['hash_passwords']) || $_GET['hash_passwords'] !== 'true') {
    echo json_encode(['error' => 'Acceso denegado']);
    exit;
}

try {
    // Obtener usuarios con contraseñas en texto plano
    $result = $conn->query("SELECT id, username, password FROM usuarios WHERE password NOT LIKE '$2y$%'"); // Asumir bcrypt

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->bind_param('si', $hashed, $row['id']);
            $stmt->execute();
        }
        echo json_encode(['success' => true, 'message' => 'Contraseñas hasheadas correctamente']);
    } else {
        echo json_encode(['message' => 'No hay contraseñas para hashear']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>