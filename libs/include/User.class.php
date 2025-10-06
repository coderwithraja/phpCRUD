<?php
include_once 'Database.class.php';

class User{

    private $conn;

    public static function signup($email,$password){
        $conn = Database::getConnection();
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $query = "INSERT INTO auth (email,password) VALUES (?,?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $email, $hashedPassword);
        if($stmt->execute()){
            echo "Signup Successful";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    public static function login($email,$pass){
        $query = "SELECT id,password FROM auth WHERE email = ?";
        $conn = Database::getConnection();
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows ===1){
            $row = $result->fetch_assoc();
            if(password_verify($pass,$row['password'])){
                Session::set('user_id',$row['id']);
                header("Location: index.php");
                exit();
            }
            else{
                echo "Invalid Password";
            }
        }

    }
    
}
?>