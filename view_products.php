<?php

include 'config/db_connect.php';

$sql = "SELECT p.id, p.name, p.description, p.quantity, p.price, s.name AS supplier_name 
        FROM products p
        LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
        ORDER BY p.id DESC";
$result = $conn->query($sql);

include 'includes/header.php';
?>

<h2>📋 পণ্য তালিকা</h2>

<?php
if ($result->num_rows > 0) {
    echo "<table>";
    
    echo "<thead><tr><th>ID</th><th>নাম</th><th>বিবরণ</th><th>স্টক</th><th>মূল্য</th><th>সরবরাহকারী</th><th>অ্যাকশন</th></tr></thead>";
    echo "<tbody>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["description"] . "</td>";
        echo "<td>" . $row["quantity"] . "</td>";
        echo "<td>" . $row["price"] . " টাকা</td>";
        
        echo "<td>" . ($row["supplier_name"] ? htmlspecialchars($row["supplier_name"]) : 'নেই') . "</td>"; 
        
        echo "<td>";
        echo "<a href='edit_product.php?id=" . $row["id"] . "' class='btn' style='background: #0779e4; margin-right: 5px;'>এডিট</a>";
        echo "<a href='delete_product.php?id=" . $row["id"] . "' class='btn' style='background: #ff0000;' onclick='return confirm(\"আপনি কি নিশ্চিত?\")'>ডিলিট</a>";
        echo "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "<p>এখনও কোনো পণ্য যুক্ত করা হয়নি।</p>";
}

include 'includes/footer.php';

$conn->close();
?>