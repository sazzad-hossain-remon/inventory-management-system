<?php

include 'config/db_connect.php';

include 'includes/header.php';
?>

<h2>📊 রিপোর্টস ও বিশ্লেষণ</h2>

---

### 1. 📦 স্টক সামারি রিপোর্ট (Stock Summary Report)

<?php

$sql_stock_summary = "SELECT 
                        SUM(quantity) AS total_units,
                        SUM(quantity * price) AS total_stock_value 
                      FROM products";
$result_summary = $conn->query($sql_stock_summary);
$summary_data = $result_summary->fetch_assoc();
?>

<div style="background: #e6f7ff; padding: 15px; border-left: 5px solid #0779e4; margin-bottom: 20px;">
    <h3>স্টক সামারি</h3>
    <p><strong>মোট একক (Units) মজুত:</strong> <?php echo number_format($summary_data['total_units']); ?></p>
    <p><strong>মোট মজুত মূল্য (Estimated Value):</strong> <?php echo number_format($summary_data['total_stock_value'], 2); ?> টাকা</p>
</div>

---

### 2. 💰 লাভ/ক্ষতি রিপোর্ট (Profit/Loss Report)

<?php

$sql_total_purchase = "SELECT SUM(purchase_quantity * unit_price) AS total_cost FROM purchase_log";
$result_purchase = $conn->query($sql_total_purchase);
$total_purchase_cost = $result_purchase->fetch_assoc()['total_cost'] ?? 0;

$sql_total_sale = "SELECT SUM(sale_quantity * unit_price) AS total_revenue FROM sale_log";
$result_sale = $conn->query($sql_total_sale);
$total_sales_revenue = $result_sale->fetch_assoc()['total_revenue'] ?? 0;

$gross_profit = $total_sales_revenue - $total_purchase_cost;

$profit_style = $gross_profit >= 0 ? 'color: green;' : 'color: red;';
$profit_status = $gross_profit >= 0 ? 'লাভ' : 'ক্ষতি';
?>

<div style="background: #e6ffe6; padding: 15px; border-left: 5px solid green; margin-bottom: 20px;">
    <h3>লাভ/ক্ষতি বিশ্লেষণ</h3>
    <p><strong>মোট বিক্রয় আয় (Revenue):</strong> <?php echo number_format($total_sales_revenue, 2); ?> টাকা</p>
    <p><strong>মোট ক্রয় খরচ (Total Cost):</strong> <?php echo number_format($total_purchase_cost, 2); ?> টাকা</p>
    <p style="<?php echo $profit_style; ?>">
        <strong>মোট লাভ/ক্ষতি:</strong> 
        <?php echo number_format(abs($gross_profit), 2); ?> টাকা (<?php echo $profit_status; ?>)
    </p>
</div>

---

### 3. ⚠️ লো স্টক সতর্কতা (Low Stock Alert)

<?php

$low_stock_threshold = 5;
$sql_low_stock = "SELECT name, quantity FROM products WHERE quantity <= $low_stock_threshold ORDER BY quantity ASC";
$result_low_stock = $conn->query($sql_low_stock);
?>

<h3>স্বল্প স্টক সতর্কতা (স্টক <?php echo $low_stock_threshold; ?> বা তার কম)</h3>

<?php if ($result_low_stock->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>পণ্যের নাম</th>
                <th>স্টক পরিমাণ</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result_low_stock->fetch_assoc()): ?>
                <tr style="background-color: #ffe6e6;">
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><strong style="color: red;"><?php echo $row['quantity']; ?></strong></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div style="background: #fff8e6; padding: 15px; border-left: 5px solid orange;">
        <p>🎉 সমস্ত পণ্যের স্টক সন্তোষজনক পর্যায়ে আছে। কোনো লো স্টক সতর্কতা নেই।</p>
    </div>
<?php endif; ?>


<?php

include 'includes/footer.php';

$conn->close();
?>