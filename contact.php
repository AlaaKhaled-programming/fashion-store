<?php
include 'includes/db.php';
if(session_status() == PHP_SESSION_NONE){ session_start(); }

$message = '';

if(isset($_POST['send_message'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $msg = $_POST['message'];

    if(!empty($full_name) && !empty($email) && !empty($address) && !empty($msg)){
        $stmt = $conn->prepare("INSERT INTO contacts (full_name, email_address, address, message) VALUES (?,?,?,?)");
        $stmt->execute([$full_name,$email,$address,$msg]);
        $message = "✅ Your message has been sent successfully!";
    } else {
        $message = "⚠️ Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#0b0b0b; color:white; }
.card { background:#1a1a1a; padding:2rem; border-radius:15px; box-shadow:0 0 15px rgba(212,175,55,0.5);}
input, textarea { background:#2a2a2a; color:white; border:none; border-radius:5px; padding:0.5rem; width:100%; }
input:focus, textarea:focus { outline:none; box-shadow:0 0 5px #d4af37; }
.btn-warning { background:#d4af37; border:none; font-weight:bold; }
.btn-warning:hover { background:#b9952f; }
.alert {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0.8rem 1rem;
    border-radius:5px;
    font-weight:bold;
}
#close-alert {
    background:none;
    border:none;
    font-size:1rem;
    cursor:pointer;
}
#close-alert:hover { color:#b9952f; }
</style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <h2 class="text-center mb-4">Contact Us</h2>

    <?php if($message): ?>
        <div class="alert alert-success" id="success-msg">
            <span><?php echo $message; ?></span>
            <button type="button" id="close-alert">❌</button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <form method="post">
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="Your full name" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="example@mail.com" required>
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <input type="text" name="address" placeholder="Your address" required>
                    </div>
                    <div class="mb-3">
                        <label>Message</label>
                        <textarea name="message" placeholder="Write your message..." rows="5" required></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn btn-warning w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const closeBtn = document.getElementById('close-alert');
    const successMsg = document.getElementById('success-msg');

    if(closeBtn && successMsg){
        closeBtn.addEventListener('click', function(){
            successMsg.style.display = 'none';
        });
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>