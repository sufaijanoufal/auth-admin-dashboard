<?= $this->extend('pages/layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">User List</h1>
   
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                 <th> Name</th>
                <th>Email</th>
               
            </tr>
        </thead>

        <tbody>
            <?php foreach($users as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['email'] ?></td>
               
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

