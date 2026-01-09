<?= $this->extend('pages/layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Product List</h1>
    <?php
 if (session()->get('user_role') == 'admin') { ?>
    <a href="<?= base_url('Dashboard/productAdd') ?>" class="btn btn-primary mb-3">Add Products</a>
<?php } ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                 <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
               <?php if (session()->get('user_role') == 'admin') { ?>
                <th>Action</th>
                <?php } ?>
            </tr>
        </thead>

        <tbody>
            <?php foreach($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['price'] ?></td>
                <td><?= $p['quantity'] ?></td>
               <?php   if (session()->get('user_role') == 'admin') { ?>
                <td>
                    <a href="<?= base_url('Dashboard/productEdit/'.$p['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= base_url('Dashboard/productDelete/'.$p['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this?')">Delete</a>
                </td>
                <?php } ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
