<?php
function fetch_one_assoc($result)
{
    if ($result && $result instanceof mysqli_result) {
        return $result->fetch_assoc();
    }
    return null;
}

// Contoh penggunaan:
// require_once 'config/helper.php';
// $result = $conn->query("SELECT * FROM table WHERE id=1");
// $row = fetch_one_assoc($result);
