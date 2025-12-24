<?php

include 'config/db_connect.php';

include 'includes/header.php';

$sql_count = "SELECT COUNT(*) AS total_products FROM products";
$result_count = $conn->query($sql_count);
$row_count = $result_count->fetch_assoc();
$total_products = $row_count['total_products'];
?>

<h2>ড্যাশবোর্ড 📊</h2>
<p>IMS-এ আপনাকে স্বাগতম! নিচে কিছু গুরুত্বপূর্ণ তথ্য দেওয়া হলো:</p>

<div style="background: #e6f7ff; padding: 20px; border-left: 5px solid #0779e4; margin-top: 20px;">
    <h3>মোট পণ্য: <?php echo $total_products; ?> টি</h3>
    <p>সরাসরি <a href="view_products.php">পণ্য তালিকা</a> দেখুন।</p>
</div>
<br>

<div style="text-align: center;">
    <a href="add_product.php" class="btn">➕ নতুন পণ্য যোগ করুন</a>
</div>


<?php

include 'includes/footer.php';

$conn->close();
?>