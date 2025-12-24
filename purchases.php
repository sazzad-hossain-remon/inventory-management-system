<?php

include 'config/db_connect.php';

$sql = "SELECT 
            pl.log_id, 
            pl.purchase_quantity, 
            pl.unit_price, 
            pl.purchase_date,
            p.name AS product_name,
            s.name AS supplier_name
        FROM purchase_log pl
        LEFT JOIN products p ON pl.product_id = p.id
        LEFT JOIN suppliers s ON pl.supplier_id = s.supplier_id
        ORDER BY pl.purchase_date DESC";
        
$result = $conn->query($sql);

include 'includes/header.php';
?>

<h2>📜 ক্রয়ের ইতিহাস (Purchase History)</h2>

<?php

if ($result->num_rows > 0) {
    echo "<table>";

    echo "<thead><tr><th>Log ID</th><th>পণ্য</th><th>সরবরাহকারী</th><th>পরিমাণ</th><th>একক মূল্য</th><th>মোট মূল্য</th><th>তারিখ</th></tr></thead>";
    echo "<tbody>";

    while($row = $result->fetch_assoc()) {
        
        $total_price = $row["purchase_quantity"] * $row["unit_price"];
        
        echo "<tr>";
        echo "<td>" . $row["log_id"] . "</td>";
        echo "<td>" . htmlspecialchars($row["product_name"]) . "</td>";
        
        echo "<td>" . ($row["supplier_name"] ? htmlspecialchars($row["supplier_name"]) : 'N/A') . "</td>"; 
        echo "<td>" . $row["purchase_quantity"] . "</td>";
        echo "<td>" . $row["unit_price"] . " টাকা</td>";
        echo "<td><strong>" . number_format($total_price, 2) . " টাকা</strong></td>";
        echo "<td>" . date("Y-m-d", strtotime($row["purchase_date"])) . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    
    echo "<p>এখনও কোনো পণ্য ক্রয় করা হয়নি। <a href='add_purchase.php'>নতুন ক্রয় যোগ করুন</a>।</p>";
}


include 'includes/footer.php';

$conn->close();
?>