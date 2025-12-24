<?php

include 'config/db_connect.php';

$message = "";

$sql_products = "SELECT id, name FROM products ORDER BY name ASC";
$result_products = $conn->query($sql_products);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $product_id = $conn->real_escape_string($_POST['product_id']);
    $purchase_quantity = $conn->real_escape_string($_POST['purchase_quantity']);
    $purchase_price = $conn->real_escape_string($_POST['purchase_price']);
    $purchase_date = date("Y-m-d H:i:s");
    if ($product_id > 0 && $purchase_quantity > 0) {

        $sql_get_qty = "SELECT quantity FROM products WHERE id = $product_id";
        $result_qty = $conn->query($sql_get_qty);

        if ($result_qty->num_rows > 0) {
            $row_qty = $result_qty->fetch_assoc();
            $current_quantity = $row_qty['quantity'];
            
            $new_quantity = $current_quantity + $purchase_quantity;

            $sql_update = "UPDATE products SET quantity = $new_quantity WHERE id = $product_id";

            if ($conn->query($sql_update) === TRUE) {
                $message = "✅ পণ্য সফলভাবে কেনা হয়েছে! স্টক আপডেট করা হলো। নতুন স্টক: " . $new_quantity;
            } else {
                $message = "❌ স্টক আপডেট করার সময় ত্রুটি: " . $conn->error;
            }
        } else {
            $message = "❌ এই ID এর কোনো পণ্য খুঁজে পাওয়া যায়নি।";
        }
    } else {
         $message = "⚠️ অনুগ্রহ করে সঠিক পণ্যের নাম ও পরিমাণ দিন।";
    }
}

include 'includes/header.php';
?>

<h2>🛒 পণ্য ক্রয় (Add Purchase)</h2>

<?php if (!empty($message)): ?>
    <div class="success-msg"><?php echo $message; ?></div>
<?php endif; ?>

<form action="add_purchase.php" method="POST">
    
    <label for="product_id">পণ্যের নাম নির্বাচন করুন:</label>
    <select id="product_id" name="product_id" required>
        <option value="">-- পণ্য নির্বাচন করুন --</option>
        <?php
        
        if ($result_products->num_rows > 0) {
            while($row = $result_products->fetch_assoc()) {
                echo "<option value='" . $row["id"] . "'>" . htmlspecialchars($row["name"]) . "</option>";
            }
        } else {
            echo "<option value=''>প্রথমে পণ্য যুক্ত করুন</option>";
        }
        ?>
    </select>
    
    <label for="purchase_quantity">ক্রয় সংখ্যা (Quantity):</label>
    <input type="number" id="purchase_quantity" name="purchase_quantity" required min="1" value="1">

    <label for="purchase_price">ক্রয় মূল্য (একক প্রতি):</label>
    <input type="number" id="purchase_price" name="purchase_price" step="0.01" required min="0">
    
    <button type="submit">ক্রয় সম্পন্ন করুন</button>
</form>

<?php

include 'includes/footer.php';

$conn->close();
?>