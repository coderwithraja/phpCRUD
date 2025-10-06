<?php
include_once 'Database.class.php';
include_once 'Session.class.php';


class Todo{
    private $conn;

    public static function addtask($content){
        $conn = Database::getConnection();
        $userId = Session::get('user_id');
        if($content !== ""){
            $stmt = $conn->prepare("INSERT INTO tasks (user_id, content) VALUES (?, ?)");
            $stmt->bind_param("is", $userId, $content);
            $stmt->execute();
            $stmt->close();
        }
    }

    public static function deleteTask($taskId) {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("DELETE FROM tasks WHERE id=?");
        $stmt->bind_param("i", $taskId);
        $stmt->execute();
        $stmt->close();
    }

    public static function getTasks() {
        $conn = Database::getConnection();
        $userId = Session::get('user_id');
        $result = $conn->query("SELECT id, content FROM tasks WHERE user_id=$userId ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}


?>