<?php
include '../config/db.php';

/* FETCH BOOKS ONLY – no add operation here now */
$result = mysqli_query($conn,"SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>BookShop Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h1> BookShop Management System</h1>

<!--  Add Book button only -->
<div style="text-align:center; margin-bottom:20px;">

    <a href="create.php" style="
        text-decoration:none;
    ">
        <button type="button" style="
            background:#4CAF50;
            color:white;
            padding:12px 28px;
            font-size:18px;
            border:none;
            border-radius:8px;
            cursor:pointer;
        ">
             Add New Book
        </button>
    </a>

</div>


<!-- ⭐ Records Section -->
<div class="records-box" id="recordsBox">
<div class="records-header">Book Records</div>

<table class="records-table">
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Publisher</th>
<th>Category</th>
<th>ISBN</th>
<th>Price</th>
<th>Stock</th>
<th>Action</th>
</tr>

<?php if(mysqli_num_rows($result) > 0){ ?>
    <?php while($row = mysqli_fetch_assoc($result)){ ?>
    <tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['author']; ?></td>
    <td><?php echo $row['publisher']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td><?php echo $row['isbn']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['stock']; ?></td>
    <td>
        <a href="update.php?id=<?php echo $row['id']; ?>" class="btn edit">Edit</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn delete" onclick="return confirm('Delete this book?')">Delete</a>
    </td>
    </tr>
    <?php } ?>
<?php } else { ?>
<tr><td colspan="9" style="text-align:center;">No books found</td></tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>
