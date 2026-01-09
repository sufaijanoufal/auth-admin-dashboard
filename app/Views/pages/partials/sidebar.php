<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark">

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('profile') ?>">Dashboard</a>
    </li>

    <?php if (session()->get('user_role') === 'admin'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('/users') ?>">Users</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('products') ?>">Products</a>
        </li>
    <?php endif ?>

    <?php if (session()->get('user_role') === 'user'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('products') ?>">Products</a>
        </li>
    <?php endif ?>

</ul>
