<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php'; 

// Validar sesión y rol de admin
if (!isset($_SESSION['loggedin']) || $_SESSION['es_admin'] != 1) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$conn = getConnection();
$accion = $_REQUEST['accion'] ?? '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($accion === 'crear') {
            $pregunta = $_POST['pregunta'];
            $respuesta = $_POST['respuesta'];
            $cat_id = $_POST['categoria_id'] ?? 1;

            $stmt = $conn->prepare("INSERT INTO preguntas_frecuentes (categoria_id, pregunta, respuesta) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $cat_id, $pregunta, $respuesta);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Pregunta creada con éxito']);
            } else {
                throw new Exception($stmt->error);
            }

        } elseif ($accion === 'editar') {
            $id = $_POST['id'];
            $pregunta = $_POST['pregunta'];
            $respuesta = $_POST['respuesta'];

            $stmt = $conn->prepare("UPDATE preguntas_frecuentes SET pregunta = ?, respuesta = ? WHERE id = ?");
            $stmt->bind_param("ssi", $pregunta, $respuesta, $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Pregunta actualizada']);
            } else {
                throw new Exception($stmt->error);
            }

        } elseif ($accion === 'eliminar') {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM preguntas_frecuentes WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Pregunta eliminada']);
            } else {
                throw new Exception($stmt->error);
            }
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $accion === 'obtener') {
        $id = $_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM preguntas_frecuentes WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pregunta = $result->fetch_assoc();

        if ($pregunta) {
            echo json_encode(['success' => true, 'pregunta' => $pregunta]);
        } else {
            echo json_encode(['success' => false, 'error' => 'No se encontró la pregunta']);
        }
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();