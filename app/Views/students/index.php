<?= view('layouts/header') ?>

<a href="/students/create">Add Student</a>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Student No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php foreach ($students as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= $s['student_number'] ?></td>
    <td><?= $s['first_name'].' '.$s['last_name'] ?></td>
    <td><?= $s['email'] ?></td>
    <td><?= $s['course'] ?></td>
    <td>
        <a href="/students/edit/<?= $s['id'] ?>">Edit</a> |
        <a href="/students/delete/<?= $s['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach ?>
</table>

<?= view('layouts/footer') ?>