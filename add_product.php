<?php
include 'config/db_connect.php';

$message = "";

// collecting the list of suppliers
$sql_suppliers = "SELECT supplier_id, name FROM suppliers ORDER BY name ASC";
$result_suppliers = $conn->query($sql_suppliers);

// checking (submit form)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // taking data from form
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $quantity = $conn->real_escape_string($_POST['quantity']);
    $price = $conn->real_escape_string($_POST['price']);
    $supplier_id = $conn->real_escape_string($_POST['supplier_id']); // সাপ্লায়ার ID

    $sql = "INSERT INTO products (name, description, quantity, price, supplier_id) 
            VALUES ('$name', '$description', '$quantity', '$price', " . ($supplier_id ? "'$supplier_id'" : "NULL") . ")";

    // query run
    if ($conn->query($sql) === TRUE) {
        $message = "✅ পণ্য সফলভাবে যুক্ত করা হয়েছে!";
    } else {
        $message = "❌ Error: " . $sql . "<br>" . $conn->error;
    }
}

include 'includes/header.php';
?>

<h2>➕ নতুন পণ্য যুক্ত করুন</h2>

<?php if (!empty($message)): ?>
    <div class="success-msg"><?php echo $message; ?></div>
<?php endif; ?>

<form action="add_product.php" method="POST">
    <label for="name">পণ্যের নাম:</label>
    <input type="text" id="name" name="name" required>

    <label for="description">বিবরণ:</label>
    <textarea id="description" name="description"></textarea>

    <label for="quantity">সংখ্যা (Stock):</label>
    <input type="number" id="quantity" name="quantity" required min="0">

    <label for="price">একক মূল্য:</label>
    <input type="number" id="price" name="price" step="0.01" required min="0">

    <label for="supplier_id">সরবরাহকারী নির্বাচন করুন:</label>
    <select id="supplier_id" name="supplier_id">
        <option value="">-- কোনো সরবরাহকারী নয় --</option>
        <?php
        if ($result_suppliers->num_rows > 0) {
            while($row = $result_suppliers->fetch_assoc()) {
                echo "<option value='" . $row["supplier_id"] . "'>" . htmlspecialchars($row["name"]) . "</option>";
            }
        }
        ?>
    </select>
    <button type="submit">পণ্য যুক্ত করুন</button>
</form>

<?php

include 'includes/footer.php';
$conn->close();
?>