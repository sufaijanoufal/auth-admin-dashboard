<!DOCTYPE html>
<html lang="en">

<head>
    <?= $this->include('pages/partials/header') ?>
</head>

<body id="page-top">

    <div id="wrapper">

        <?= $this->include('pages/partials/sidebar') ?>

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <?= $this->include('pages/partials/topbar') ?>

                <div class="container-fluid">
                    <?= $this->renderSection('content') ?>
                </div>

            </div>
          

            <?= $this->include('pages/partials/footer') ?>

        </div>

    </div>
   <!-- Core JS -->
<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Icon Picker JS -->
<script src="https://cdn.jsdelivr.net/npm/fontawesome-iconpicker@3.2.0/dist/js/fontawesome-iconpicker.min.js"></script>

<!-- Page-specific JS -->
<?= $this->renderSection('scripts') ?>

</body>
</html>
