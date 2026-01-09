<!DOCTYPE html>
<html lang="en">

<head>
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

<div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-xl-5 col-lg-6 col-md-8">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-4">

                    <!-- Title -->
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Login</h1>
                    </div>

                    <!-- Error Message -->
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form method="post" action="<?= base_url('/login') ?>">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-user"
                                   placeholder="Enter Email Address"
                                   required>
                        </div>

                        <div class="form-group">
                            <input type="password"
                                   name="password"
                                   class="form-control form-control-user"
                                   placeholder="Password"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Login
                        </button>
                    </form>

                </div>
            </div>

        </div>

    </div>

</div>
</body>
</html>



