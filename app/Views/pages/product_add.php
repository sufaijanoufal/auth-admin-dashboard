<?= $this->extend('pages/layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Add Products</h1>

    <form method="post" action="<?= base_url('Dashboard/save') ?>">
       <div class="form-group">
            <label> Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="text" name="price" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Quantity</label>
            <input type="text" name="quantity" class="form-control" required>
        </div>

       
        <button class="btn btn-primary">Save</button>
    </form>
</div>



    </div>
  </div>
</div>

<?= $this->endSection() ?>



