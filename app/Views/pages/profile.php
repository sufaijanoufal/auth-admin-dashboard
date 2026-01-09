<?= $this->extend('pages/layouts/master') ?>

<?= $this->section('content') ?>

         <div class="container mt-5">

    <div class="row justify-content-center">

        <!-- Profile Info Card -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Update Profile Info
                </div>
                <div class="card-body">

                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('admin/profile/update-info') ?>" method="post">
                        <div class="form-group mt-2">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="<?= $admin['name'] ?>" required>
                        </div>
                        <div class="form-group mt-2">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $admin['email'] ?>" required>
                        </div>
                        <button class="btn btn-primary mt-3 w-100">Update Info</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    Change Password
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/profile/change-password') ?>" method="post">
                        <div class="form-group mt-2">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-group mt-2">
                            <label>New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        <div class="form-group mt-2">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button class="btn btn-warning mt-3 w-100">Change Password</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
            <!-- End of Main Content -->

         <?= $this->endSection() ?>