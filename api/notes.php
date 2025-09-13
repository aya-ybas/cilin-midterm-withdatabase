<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $database = new Database();
    $db = $database->getConnection();
    
    switch ($method) {
        case 'GET':
            // Get all notes for the user
            $query = "SELECT * FROM notes WHERE user_id = :user_id ORDER BY updated_at DESC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            
            $notes = $stmt->fetchAll();
            
            // Format dates
            foreach ($notes as &$note) {
                $note['created_at'] = date('c', strtotime($note['created_at']));
                $note['updated_at'] = date('c', strtotime($note['updated_at']));
            }
            
            echo json_encode(['success' => true, 'notes' => $notes]);
            break;
            
        case 'POST':
            // Create new note
            $data = json_decode(file_get_contents('php://input'), true);
            
            $title = trim($data['title'] ?? '');
            $content = trim($data['content'] ?? '');
            $color = $data['color'] ?? '#fff3cd';
            
            if (empty($title) || empty($content)) {
                echo json_encode(['success' => false, 'message' => 'Title and content are required']);
                exit;
            }
            
            $query = "INSERT INTO notes (user_id, title, content, color) VALUES (:user_id, :title, :content, :color)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':color', $color);
            
            if ($stmt->execute()) {
                $note_id = $db->lastInsertId();
                
                // Get the created note
                $query = "SELECT * FROM notes WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $note_id);
                $stmt->execute();
                $note = $stmt->fetch();
                
                $note['created_at'] = date('c', strtotime($note['created_at']));
                $note['updated_at'] = date('c', strtotime($note['updated_at']));
                
                echo json_encode(['success' => true, 'message' => 'Note created successfully', 'note' => $note]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to create note']);
            }
            break;
            
        case 'PUT':
            // Update existing note
            $data = json_decode(file_get_contents('php://input'), true);
            
            $note_id = $data['id'] ?? 0;
            $title = trim($data['title'] ?? '');
            $content = trim($data['content'] ?? '');
            $color = $data['color'] ?? '#fff3cd';
            
            if (empty($note_id) || empty($title) || empty($content)) {
                echo json_encode(['success' => false, 'message' => 'Note ID, title and content are required']);
                exit;
            }
            
            // Check if note belongs to user
            $query = "SELECT id FROM notes WHERE id = :id AND user_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $note_id);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                echo json_encode(['success' => false, 'message' => 'Note not found or access denied']);
                exit;
            }
            
            $query = "UPDATE notes SET title = :title, content = :content, color = :color, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND user_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':color', $color);
            $stmt->bindParam(':id', $note_id);
            $stmt->bindParam(':user_id', $user_id);
            
            if ($stmt->execute()) {
                // Get the updated note
                $query = "SELECT * FROM notes WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $note_id);
                $stmt->execute();
                $note = $stmt->fetch();
                
                $note['created_at'] = date('c', strtotime($note['created_at']));
                $note['updated_at'] = date('c', strtotime($note['updated_at']));
                
                echo json_encode(['success' => true, 'message' => 'Note updated successfully', 'note' => $note]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update note']);
            }
            break;
            
        case 'DELETE':
            // Delete note
            $data = json_decode(file_get_contents('php://input'), true);
            $note_id = $data['id'] ?? 0;
            
            if (empty($note_id)) {
                echo json_encode(['success' => false, 'message' => 'Note ID is required']);
                exit;
            }
            
            // Check if note belongs to user
            $query = "SELECT id FROM notes WHERE id = :id AND user_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $note_id);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                echo json_encode(['success' => false, 'message' => 'Note not found or access denied']);
                exit;
            }
            
            $query = "DELETE FROM notes WHERE id = :id AND user_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $note_id);
            $stmt->bindParam(':user_id', $user_id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Note deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete note']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
