<!DOCTYPE html>
<html>
<head><title>XSS Test Form</title></head>
<body>
    <h1>Test XSS Protection</h1>

    <form method="post" action="/xss/submit">
        <?= csrf_field() ?>
        <input type="text" name="user_input" placeholder="Enter something">
        <button type="submit">Submit</button>
    </form>

    <?php if (isset($result)): ?>
        <p>You entered: <?= esc($result) ?></p>
    <?php endif; ?>
</body>
</html>