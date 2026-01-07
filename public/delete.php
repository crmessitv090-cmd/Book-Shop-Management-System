<?php
include '../config/db.php';
$msg="";

if(isset($_POST['delete'])){
    mysqli_query($conn,"DELETE FROM books WHERE id='$_POST[id]'");
    $msg="Book Deleted Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Book</title>
<!-- Link the CSS file -->
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>🗑️ Delete Book</h2>

    <!-- Message -->
    <?php if($msg!=""){ ?>
        <p class="msg" style="color:#e74c3c; font-weight:500; text-align:center;"><?php echo $msg; ?></p>
    <?php } ?>

    <form method="post" class="update-form">

        <select name="id" required>
            <option value="">Select Book</option>
            <?php
            $q=mysqli_query($conn,"SELECT id,title FROM books");
            while($r=mysqli_fetch_assoc($q)){
                echo "<option value='{$r['id']}'>{$r['title']}</option>";
            }
            ?>
        </select>

        <button name="delete" class="btn delete">Delete Book</button>
        <a href="index.php" class="btn edit">Cancel</a>

    </form>
</div>

</body>
</html>
