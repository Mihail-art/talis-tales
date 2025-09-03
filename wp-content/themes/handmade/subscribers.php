

<?php
if (isset($_POST["text"])) {
      
    $conn = new mysqli("di493430.mysql.tools", "di493430_db", "g9T48fdd", "di493430_db");
    if($conn->connect_error){
        die("Ошибка: " . $conn->connect_error);
    }
    $text = $conn->real_escape_string($_POST["text"]);
    $sql = "INSERT INTO wp_users_subscribers (email) VALUES ('$text')";
    if($conn->query($sql)){
        header("Location: /");
        exit;
    } else{
        echo "Ошибка: ";
    }
    $conn->close();
}
?>