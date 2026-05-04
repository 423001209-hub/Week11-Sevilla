<?= view('layouts/header') ?>

<form method="post" action="/students/update/<?= $student['id'] ?>">
    <?= csrf_field() ?>

    Student Number: <input name="student_number" value="<?= $student['student_number'] ?>"><br>
    First Name: <input name="first_name" value="<?= $student['first_name'] ?>"><br>
    Last Name: <input name="last_name" value="<?= $student['last_name'] ?>"><br>
    Email: <input name="email" value="<?= $student['email'] ?>"><br>
    Course: <input name="course" value="<?= $student['course'] ?>"><br>

    <button type="submit">Update</button>
</form>

<?= view('layouts/footer') ?>