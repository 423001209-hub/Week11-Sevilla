<!DOCTYPE html>
<html>
<head>
    <title>XSS Test Form</title>
</head>
<body>

<h2>Test XSS Protection</h2>

<form method="post" action="/submit">
    <?= csrf_field() ?>

    <input type="text" name="username" placeholder="Enter something">
    <button type="submit">Submit</button>
</form>

</body>
</html>