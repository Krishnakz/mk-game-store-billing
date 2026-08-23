<?php
session_start();
if(!isset($_SESSION['access'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    $table = isset($_GET["table"]) ? $_GET["table"] : "billingsystem";
    
    $deleted = false;
    $message = "";
    
    // Delete from billingsystem
    if($table == "billingsystem" || $table == "both") {
        $stmt = $conn->prepare("DELETE FROM billingsystem WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $deleted = true;
            $message = "Record deleted from billingsystem successfully";
        } else {
            $message = "Error deleting from billingsystem: " . $conn->error;
        }
        $stmt->close();
    }
    
    // Delete from customersdate
    if($table == "customersdate" || $table == "both") {
        $stmt1 = $conn->prepare("DELETE FROM customersdate WHERE id = ?");
        $stmt1->bind_param("i", $id);
        if ($stmt1->execute()) {
            $deleted = true;
            $message = "Record deleted from customersdate successfully";
        } else {
            $message = "Error deleting from customersdate: " . $conn->error;
        }
        $stmt1->close();
    }
    
    $conn->close();
    
    // Redirect back to referring page
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "display.php";
    header("Location: $referer?msg=deleted");
    exit();
    
} else {
    echo "<h1>Wrong Request - No ID Provided</h1>";
    echo "<a href='display.php'>Go Back</a>";
}
?>