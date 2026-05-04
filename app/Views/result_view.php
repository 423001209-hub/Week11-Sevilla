<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
</head>
<body>

<h2>Result</h2>

<p>You entered:</p>

<!-- ✅ SAFE OUTPUT (XSS Protected) -->
<p><?= esc($user_input) ?></p>

</body>
</html>