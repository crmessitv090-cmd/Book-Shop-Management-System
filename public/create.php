<?php
include '../config/db.php';
$msg="";

if(isset($_POST['add'])){
    mysqli_query($conn,"INSERT INTO books(title,author,publisher,category,isbn,price,stock)
    VALUES(
    '$_POST[title]',
    '$_POST[author]',
    '$_POST[publisher]',
    '$_POST[category]',
    '$_POST[isbn]',
    '$_POST[price]',
    '$_POST[stock]'
    )");
    $msg="Book Added Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Book</title>

<!-- ⭐ INTERNAL CSS (guaranteed to work) -->
<style>
body{
    font-family: Arial;
    background:#f4f6fb;
}

.form-box{
    width: 600px;
    margin: 40px auto;
    background:white;
    padding:25px 30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:15px;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:15px;
}

button{
    width:100%;
    padding:12px;
    background:#4CAF50;
    color:white;
    font-size:17px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#43a047;
}

.msg{
    text-align:center;
    color:green;
    font-weight:bold;
}

.back-link{
    display:block;
    text-align:center;
    margin-top:10px;
    text-decoration:none;
}
</style>

</head>
<body>

<div class="form-box">

<h2>Add Book</h2>

<p class="msg"><?= $msg ?></p>

<form method="post">
<input name="title" placeholder="Title" required>
<input name="author" placeholder="Author" required>
<input name="publisher" placeholder="Publisher" required>
<input name="category" placeholder="Category" required>
<input name="isbn" placeholder="ISBN" required>
<input name="price" placeholder="Price" required>
<input name="stock" placeholder="Stock" required>

<button name="add">Add Book</button>
</form>

<a href="index.php" class="back-link">⬅ Back to Dashboard</a>

</div>

</body>
</html>
