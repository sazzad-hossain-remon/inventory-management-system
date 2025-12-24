<?php

include 'config/db_connect.php';

$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $conn->real_escape_string($_POST['name']);
    $contact_person = $conn->real_escape_string($_POST['contact_person']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $address = $conn->real_escape_string($_POST['address']);

    
    $sql = "INSERT INTO suppliers (name, contact_person, phone, email, address) 
            VALUES ('$name', '$contact_person', '$phone', '$email', '$address')";

    
    if ($conn->query($sql) === TRUE) {
        $message = "✅ সরবরাহকারী সফলভাবে যুক্ত করা হয়েছে!";
    } else {
        $message = "❌ ত্রুটি: " . $sql . "<br>" . $conn->error;
    }
}

include 'includes/header.php';
?>

<h2>🤝 সরবরাহকারী যুক্ত করুন (Add Supplier)</h2>

<?php if (!empty($message)): ?>
    <div class="success-msg"><?php echo $message; ?></div>
<?php endif; ?>

<form action="add_supplier.php" method="POST">
    
    <label for="name">প্রতিষ্ঠানের নাম/সরবরাহকারীর নাম:</label>
    <input type="text" id="name" name="name" required>

    <label for="contact_person">যোগাযোগকারী ব্যক্তির নাম:</label>
    <input type="text" id="contact_person" name="contact_person">

    <label for="phone">ফোন নম্বর:</label>
    <input type="text" id="phone" name="phone">

    <label for="email">ইমেইল:</label>
    <input type="email" id="email" name="email">

    <label for="address">ঠিকানা:</label>
    <textarea id="address" name="address"></textarea>

    <button type="submit">সরবরাহকারী যুক্ত করুন</button>
</form>

<?php

include 'includes/footer.php';

$conn->close();
?>