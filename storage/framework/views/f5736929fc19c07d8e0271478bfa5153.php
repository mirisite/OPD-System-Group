
<!DOCTYPE html>
<html>
<head>
    <title>Login Verification Code</title>
</head>
<body>
    <h2>LLCC3rd Healthcare</h2>

    <p>Hello <?php echo e($userName); ?>,</p>

    <p>Your login verification code is:</p>

    <h1><?php echo e($code); ?></h1>

    <p>This code expires in 10 minutes.</p>

    <p>Please do not share this code with anyone.</p>

    <p>Thank you,<br>LLCC3rd Healthcare Team</p>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\PINAKA FINAL SA IT ELECT\hospital-system\resources\views/emails/verification-code.blade.php ENDPATH**/ ?>