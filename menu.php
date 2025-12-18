<!-- Design a menu page (menu.php) with 3 links:

?page=home
?page=about
?page=contact
Using $_GET['page'], display the respective content dynamically (without multiple files). -->


<?php
$page = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu Page</title>
</head>
<body>

<h2>Menu</h2>
<a href="menu.php?page=home">Home</a> |
<a href="menu.php?page=about">About</a> |
<a href="menu.php?page=contact">Contact</a>

<hr>

<h3>Page Content:</h3>

<?php
if ($page == "home") {
    echo "<p>Welcome to the Home Page!</p>";
} elseif ($page == "about") {
    echo "<p>This is the About Page.</p>";
} elseif ($page == "contact") {
    echo "<p>Contact us at contact@example.com</p>";
} else {
    echo "<p>Page not found.</p>";
}
?>

</body>
</html> <br> <br><br>
<!-- Create a feedback form with fields: name, rating (1–5), and comment.

On submission:

Show the submitted data.
Use $_SERVER['REQUEST_METHOD'] to check if the form was posted. -->

<?php
$name = $rating = $comment = "";
$isPosted = ($_SERVER['REQUEST_METHOD'] == 'POST');
?>

<!DOCTYPE html>
<html>
<body>

<h2>Feedback Form</h2>

<form method="post">
    Name: <input type="text" name="name"><br><br>

    Rating (1-5):
    <select name="rating">
        <option>1</option><option>2</option>
        <option>3</option><option>4</option>
        <option>5</option>
    </select><br><br>

    Comment:<br>
    <textarea name="comment"></textarea><br><br>

    <button type="submit">Submit</button>
</form>

<hr>

<?php
if ($isPosted) {
    $name = $_POST['name'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    echo "<h3>Submitted Data:</h3>";
    echo "Name: $name<br>";
    echo "Rating: $rating<br>";
    echo "Comment: $comment<br><br>";

    echo "<h3>Server Information</h3>";
    echo "Client IP: " . $_SERVER['REMOTE_ADDR'] . "<br>";
    echo "Browser: " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
    echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
}
?>

</body>
</html><br> <br><br>

<!-- Question no 3 -->
 <?php
$submitted = ($_SERVER['REQUEST_METHOD'] == 'POST');
?>
<!DOCTYPE html>
<html>
<body>

<h2>Student Registration</h2>

<form method="post">

Full Name: <input type="text" name="fullname"><br><br>

Gender:
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other<br><br>

Hobbies:<br>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading<br>
<input type="checkbox" name="hobbies[]" value="Sports"> Sports<br>
<input type="checkbox" name="hobbies[]" value="Music"> Music<br>
<input type="checkbox" name="hobbies[]" value="Traveling"> Traveling<br><br>

Country:
<select name="country">
    <option>Nepal</option>
    <option>India</option>
    <option>USA</option>
    <option>UK</option>
</select><br><br>

Subjects (Multi-select):<br>
<select name="subjects[]" multiple size="5">
    <option>PHP</option>
    <option>Java</option>
    <option>Database</option>
    <option>Networking</option>
    <option>AI</option>
</select><br><br>

<button type="submit">Submit</button>
</form>

<hr>

<?php
if ($submitted) {
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $hobbies = implode(", ", $_POST['hobbies'] ?? []);
    $country = $_POST['country'];
    $subjects = implode(", ", $_POST['subjects'] ?? []);

    echo "<h3>Student Registration Details</h3>";
    echo "Full Name: $fullname<br>";
    echo "Gender: $gender<br>";
    echo "Hobbies: $hobbies<br>";
    echo "Country: $country<br>";
    echo "Subjects: $subjects<br>";
}
?>
</body>
</html><br> <br><br>
<!-- Question no 4 -->
 <?php
$size = $_POST['size'] ?? "";
$toppings = $_POST['toppings'] ?? [];
$crust = $_POST['crust'] ?? "";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if ($size == "") {
        $errors[] = "Please select a pizza size.";
    }
    if (empty($toppings)) {
        $errors[] = "Please select at least one topping.";
    }

    if (empty($errors)) {
        echo "<h3>Order Summary</h3>";
        echo "Size: $size<br>";
        echo "Toppings: " . implode(", ", $toppings) . "<br>";
        echo "Crust: $crust<br>";
    }
}
?>

<h2>Pizza Order</h2>

<?php
if (!empty($errors)) {
    echo "<b style='color:red;'>Errors:</b><br>";
    foreach ($errors as $e) echo "$e<br>";
    echo "<hr>";
}
?>

<form method="post">

Size:<br>
<input type="radio" name="size" value="Small"   <?= ($size == "Small") ? "checked" : "" ?>> Small<br>
<input type="radio" name="size" value="Medium"  <?= ($size == "Medium") ? "checked" : "" ?>> Medium<br>
<input type="radio" name="size" value="Large"   <?= ($size == "Large") ? "checked" : "" ?>> Large<br><br>

Toppings:<br>
<?php
$topList = ["Cheese","Mushroom","Onion","Olive"];
foreach ($topList as $t) {
    $chk = in_array($t, $toppings) ? "checked" : "";
    echo "<input type='checkbox' name='toppings[]' value='$t' $chk> $t<br>";
}
?>
<br>

Crust Type:
<select name="crust">
    <option <?= ($crust=="Thin") ? "selected" : "" ?>>Thin</option>
    <option <?= ($crust=="Regular") ? "selected" : "" ?>>Regular</option>
    <option <?= ($crust=="Thick") ? "selected" : "" ?>>Thick</option>
</select><br><br>

<button type="submit">Order</button>

</form><br> <br><br>

<!-- Question no 5 -->
<?php
$errors = [];
$fullname = $username = $email = $age = "";
$passwordStrength = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Full Name
    $fullname = trim($_POST['fullname']);
    if (empty($fullname)) {
        $errors['fullname'] = "Full name is required.";
    } elseif (strlen($fullname) < 3) {
        $errors['fullname'] = "Full name must be at least 3 characters.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $errors['fullname'] = "Only letters and spaces allowed.";
    }

    // Username
    $username = trim($_POST['username']);
    if (!preg_match("/^[a-zA-Z0-9_]{5,15}$/", $username)) {
        $errors['username'] = "Invalid username format.";
    }

    // Email
    $email = trim($_POST['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Password
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $errors['password'] = "Weak password.";
    }

    if ($password !== $confirm) {
        $errors['confirm'] = "Passwords do not match.";
    }

    // Strength Indicator
    if (preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{12,}$/", $password)) {
        $passwordStrength = "Strong";
    } elseif (preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $passwordStrength = "Medium";
    } else {
        $passwordStrength = "Weak";
    }

    // Age
    $age = $_POST['age'];
    if ($age < 18 || $age > 100) {
        $errors['age'] = "Age must be between 18–100.";
    }

    if (empty($errors)) {
        echo "<h3>Registration Successful!</h3>";
        echo "Full Name: $fullname<br>";
        echo "Username: $username<br>";
        echo "Email: $email<br>";
        echo "Age: $age<br>";
        echo "Password Strength: $passwordStrength<br>";
        exit;
    }
}
?>

<h2>Secure Registration</h2>
<form method="post">

Full Name:
<input type="text" name="fullname" value="<?= htmlspecialchars($fullname) ?>">
<span style="color:red"><?= $errors['fullname'] ?? "" ?></span><br><br>

Username:
<input type="text" name="username" value="<?= htmlspecialchars($username) ?>">
<span style="color:red"><?= $errors['username'] ?? "" ?></span><br><br>

Email:
<input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
<span style="color:red"><?= $errors['email'] ?? "" ?></span><br><br>

Password:
<input type="password" name="password">
<span style="color:red"><?= $errors['password'] ?? "" ?></span><br><br>

Confirm Password:
<input type="password" name="confirm">
<span style="color:red"><?= $errors['confirm'] ?? "" ?></span><br><br>

Age:
<input type="number" name="age" value="<?= htmlspecialchars($age) ?>">
<span style="color:red"><?= $errors['age'] ?? "" ?></span><br><br>

<button type="submit">Register</button>

</form>

<?php if ($passwordStrength) echo "<h4>Password Strength: $passwordStrength</h4>"; ?>

<!-- Question no 6  -->
 <?php
$errors = [];
$username = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);

    if (strlen($username) < 3)
        $errors[] = "Name must be at least 3 characters.";

    if ($_FILES['photo']['error'] != 0)
        $errors[] = "File upload error.";

    $allowed = ['image/jpg','image/jpeg','image/png','image/gif'];
    if (!in_array($_FILES['photo']['type'], $allowed))
        $errors[] = "Invalid file type.";

    if ($_FILES['photo']['size'] > 2*1024*1024)
        $errors[] = "File exceeds 2MB.";

    if (empty($errors)) {
        if (!is_dir("uploads")) mkdir("uploads");

        $filename = $_FILES['photo']['name'];
        $path = "uploads/" . $filename;

        move_uploaded_file($_FILES['photo']['tmp_name'], $path);

        echo "<h3>Profile Picture Uploaded Successfully!</h3>";
        echo "User Name: $username<br><br>";
        echo "<b>File Information:</b><br>";
        echo "File Name: $filename<br>";
        echo "File Size: " . round($_FILES['photo']['size']/1024/1024,2) . " MB<br>";
        echo "File Type: " . $_FILES['photo']['type'] . "<br>";
        echo "Saved Location: $path<br><br>";
        echo "<img src='$path' width='200'>";
        exit;
    }
}
?>

<h2>Profile Upload</h2>

<?php
foreach ($errors as $e) echo "<p style='color:red'>$e</p>";
?>

<form method="post" enctype="multipart/form-data">
    Name: <input type="text" name="username" value="<?= $username ?>"><br><br>
    Profile Picture: <input type="file" name="photo"><br><br>
    <button type="submit">Upload</button>
</form>

<br><br><br>
<!-- Question no 7 -->
 <?php
require 'vendor/autoload.php'; // PHPMailer

use PHPMailer\PHPMailer\PHPMailer;

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<span style='color:red'>Invalid email format.</span>";
    } else {

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'sandbox.smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = 'MAILTRAP_USERNAME';
            $mail->Password = 'MAILTRAP_PASSWORD';
            $mail->Port = 2525;

            $mail->setFrom('newsletter@example.com', 'Newsletter');
            $mail->addAddress($email);

            $mail->Subject = "Newsletter Subscription";
            $mail->Body = "Thank you for subscribing to our newsletter!";

            $mail->send();
            $message = "<span style='color:green'>Subscription email sent!</span>";

        } catch (Exception $e) {
            $message = "<span style='color:red'>Mailer Error: {$mail->ErrorInfo}</span>";
        }
    }
}
?>

<h2>Newsletter Subscription</h2>

<form method="post">
    Email: <input type="email" name="email">
    <button type="submit">Subscribe</button>
</form>

<?= $message ?>