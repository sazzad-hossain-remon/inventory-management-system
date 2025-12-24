<?php

include 'config/db_connect.php';

$message = "";

$sql_products = "SELECT id, name, quantity, price FROM products WHERE quantity > 0 ORDER BY name ASC";
$result_products = $conn->query($sql_products);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $product_id = $conn->real_escape_string($_POST['product_id']);
    $sale_quantity = $conn->real_escape_string($_POST['sale_quantity']);
    $sale_price = $conn->real_escape_string($_POST['sale_price']); // বিক্রয় মূল্য
    $sale_date = date("Y-m-d H:i:s"); // বর্তমান তারিখ ও সময়

    if ($product_id > 0 && $sale_quantity > 0) {
        
        $sql_get_qty = "SELECT quantity FROM products WHERE id = $product_id";
        $result_qty = $conn->query($sql_get_qty);

        if ($result_qty->num_rows > 0) {
            $row_qty = $result_qty->fetch_assoc();
            $current_quantity = $row_qty['quantity'];
            
            if ($sale_quantity <= $current_quantity) {
                
                
                $new_quantity = $current_quantity - $sale_quantity;

                
                $sql_update = "UPDATE products SET quantity = $new_quantity WHERE id = $product_id";

                if ($conn->query($sql_update) === TRUE) {
                    $message = "✅ পণ্য সফলভাবে বিক্রি হয়েছে! স্টক আপডেট করা হলো। অবশিষ্ট স্টক: " . $new_quantity;
                } else {
                    $message = "❌ স্টক আপডেট করার সময় ত্রুটি: " . $conn->error;
                }
            } else {
                 $message = "❌ স্টক পর্যাপ্ত নেই! বর্তমান স্টক: " . $current_quantity . " টি।";
            }

        } else {
            $message = "❌ এই ID এর কোনো পণ্য খুঁজে পাওয়া যায়নি।";
        }
    } else {
         $message = "⚠️ অনুগ্রহ করে সঠিক পণ্যের নাম ও বিক্রির পরিমাণ দিন।";
    }
}


include 'includes/header.php';
?>

<h2>💸 পণ্য বিক্রয় (Add Sale)</h2>

<?php if (!empty($message)): ?>
    <div class="success-msg"><?php echo $message; ?></div>
<?php endif; ?>

<form action="add_sale.php" method="POST">
    
    <label for="product_id">পণ্যের নাম নির্বাচন করুন (স্টক > 0):</label>
    <select id="product_id" name="product_id" required>
        <option value="">-- পণ্য নির্বাচন করুন --</option>
        <?php
        
        if ($result_products->num_rows > 0) {
            while($row = $result_products->fetch_assoc()) {
                
                echo "<option value='" . $row["id"] . "'>" . htmlspecialchars($row["name"]) . " (স্টক: " . $row["quantity"] . ")</option>";
            }
        } else {
            echo "<option value=''>কোনো পণ্য বিক্রির জন্য মজুত নেই।</option>";
        }
        ?>
    </select>
    
    <label for="sale_quantity">বিক্রির সংখ্যা (Quantity):</label>
    <input type="number" id="sale_quantity" name="sale_quantity" required min="1" value="1">

    <label for="sale_price">বিক্রয় মূল্য (একক প্রতি):</label>
    <input type="number" id="sale_price" name="sale_price" step="0.01" required min="0">
    
    <button type="submit">বিক্রয় সম্পন্ন করুন</button>
</form>

<?php

include 'includes/footer.php';

$conn->close();
?>