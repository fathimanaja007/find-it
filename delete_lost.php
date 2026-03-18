<?php
session_start();
include "db.php";

if(isset($_POST['delete'])){
    $lost_id = $_POST['lost_id'];
    $user_id = $_SESSION['user_id'];

    // Delete only if the user owns the lost item
    mysqli_query($conn, "DELETE FROM lost_items WHERE id='$lost_id' AND user_id='$user_id'");
    header("Location: dashboard.php"); // Redirect back
    exit;
}
?>