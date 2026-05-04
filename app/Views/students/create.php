<?= view('layouts/header') ?>

<form method="post" action="/students/store">
    <?= csrf_field() ?>

    Student Number: <input name="student_number"><br>
    First Name: <input name="first_name"><br>
    Last Name: <input name="last_name"><br>
    Email: <input name="email"><br>
    Course: <input name="course"><br>

    <button type="submit">Save</button>
</form>

<?= view('layouts/footer') ?>