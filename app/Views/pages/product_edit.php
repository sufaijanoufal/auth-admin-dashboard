<?= $this->extend('pages/layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Product</h1>

    <form method="post" action="<?= base_url('Dashboard/productUpdate/'.$product['id']) ?>" >
       <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
        </div>

 
 <div class="form-group">
            <label>Price</label>
            <input type="text" name="price" class="form-control" value="<?= $product['price'] ?>" required>
        </div>
        <div class="form-group">
            <label>Quantity</label>
            <input type="text"  name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
        </div>
  

       

        <button class="btn btn-primary">Update</button>
    </form>
</div>


    </div>
  </div>
</div>

<?= $this->endSection() ?>

