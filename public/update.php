<?php
include '../config/db.php';

/* CHECK ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Book ID");
}

$id = (int) $_GET['id'];

/* FETCH BOOK DATA */
$result = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");

if (mysqli_num_rows($result) == 0) {
    die("Book not found");
}

$row = mysqli_fetch_assoc($result);

/* UPDATE BOOK */
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE books SET
        title      = '$_POST[title]',
        author     = '$_POST[author]',
        publisher  = '$_POST[publisher]',
        category   = '$_POST[category]',
        isbn       = '$_POST[isbn]',
        price      = '$_POST[price]',
        stock      = '$_POST[stock]'
        WHERE id = $id
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Book</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <h2> Update Book</h2>

    <form method="post" class="update-form">

        <input type="text" name="title"
        value="<?php echo htmlspecialchars($row['title']); ?>" placeholder="Title" required>

        <input type="text" name="author"
        value="<?php echo htmlspecialchars($row['author']); ?>" placeholder="Author" required>

        <input type="text" name="publisher"
        value="<?php echo htmlspecialchars($row['publisher']); ?>" placeholder="Publisher" required>

        <input type="text" name="category"
        value="<?php echo htmlspecialchars($row['category']); ?>" placeholder="Category" required>

        <input type="text" name="isbn"
        value="<?php echo htmlspecialchars($row['isbn']); ?>" placeholder="ISBN" required>

        <input type="number" name="price"
        value="<?php echo $row['price']; ?>" placeholder="Price" required>

        <input type="number" name="stock"
        value="<?php echo $row['stock']; ?>" placeholder="Stock" required>

        <button name="update" class="btn edit">Update Book</button>
        <a href="index.php" class="btn delete">Cancel</a>

    </form>
</div>

</body>
</html>
