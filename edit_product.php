<?php
include 'config/db_connect.php';

$product = null;
$message = "";
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $conn->real_escape_string($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $quantity = $conn->real_escape_string($_POST['quantity']);
    $price = $conn->real_escape_string($_POST['price']);

    $sql_update = "UPDATE products SET name='$name', description='$description', quantity='$quantity', price='$price' WHERE id=$id";

    if ($conn->query($sql_update) === TRUE) {
        $message = "পণ্য সফলভাবে আপডেট করা হয়েছে!";
    
        header("Location: view_products.php?update_success=1");
        exit();
    } else {
        $message = "Error updating record: " . $conn->error;
    }
}

if ($product_id === 0) {
    header("Location: view_products.php");
    exit();
}

$sql_select = "SELECT id, name, description, quantity, price FROM products WHERE id = $product_id";
$result_select = $conn->query($sql_select);

if ($result_select->num_rows > 0) {
    $product = $result_select->fetch_assoc();
} else {
    
    header("Location: view_products.php");
    exit();
}

include 'includes/header.php';
?>

<h2>✏️ পণ্য এডিট করুন: <?php echo htmlspecialchars($product['name']); ?></h2>

<?php if (!empty($message)): ?>
    <div class="success-msg"><?php echo $message; ?></div>
<?php endif; ?>

<form action="edit_product.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

    <label for="name">পণ্যের নাম:</label>
    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

    <label for="description">বিবরণ:</label>
    <textarea id="description" name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>

    <label for="quantity">সংখ্যা (Stock):</label>
    <input type="number" id="quantity" name="quantity" value="<?php echo htmlspecialchars($product['quantity']); ?>" required min="0">

    <label for="price">একক মূল্য:</label>
    <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($product['price']); ?>" required min="0">

    <button type="submit">আপডেট করুন</button>
</form>

<?php
include 'includes/footer.php';
$conn->close();
?>