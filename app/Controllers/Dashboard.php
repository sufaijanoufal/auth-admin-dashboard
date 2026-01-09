<?php



namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ProductModel;

class Dashboard extends BaseController
{
    public function login()
{
    if (session()->get('isLoggedIn')) {
        return redirect()->to('/dashboard');
    }

    return view('pages/login');
}


   public function attemptLogin()
{
    $userModel = new UserModel();

    $user = $userModel
        ->where('email', $this->request->getPost('email'))
        ->first();

    if (! $user || ! password_verify(
        $this->request->getPost('password'),
        $user['password']
    )) {
        return redirect()->back()->with('error', 'Invalid login');
    }

    session()->set([
        'user_id'    => $user['id'],
        'user_name'  => $user['name'],
        'user_role'  => $user['role'],
        'isLoggedIn' => true
    ]);

   
    return redirect()->to('/profile' );
}


public function profile()
{
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

    $userModel = new UserModel();
    $user_id = session()->get('user_id');

    $admin = $userModel->find($user_id);

    return view('pages/profile', compact('admin'));
}

     // Update profile
   // Update Name & Email
public function updateProfileInfo()
{
   if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

     $userModel = new UserModel();
    $user_id = session()->get('user_id');

    $admin = $userModel->find($user_id);


    $data = [
        'name'  => $this->request->getPost('name'),
        'email' => $this->request->getPost('email'),
        
    ];

    
    $userModel->update($user_id, $data);

    return redirect()->back()->with('success', 'Profile updated successfully.');
}
// Change Password
public function changePassword()
{
   if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

      $userModel = new UserModel();
    $user_id = session()->get('user_id');

    $admin = $userModel->find($user_id);
    $current = $this->request->getPost('current_password');
    $new = $this->request->getPost('new_password');
    $confirm = $this->request->getPost('confirm_password');

    // Check current password
    if (!password_verify($current, $admin['password'])) {
        return redirect()->back()->with('error', 'Current password is incorrect.');
    }

    // Check new password match
    if ($new !== $confirm) {
        return redirect()->back()->with('error', 'New password and confirm password do not match.');
    }

    $userModel->update($admin['id'], [
        'password' => password_hash($new, PASSWORD_DEFAULT)
    ]);

    return redirect()->back()->with('success', 'Password changed successfully.');
}
 public function product()
{
 $productModel = new ProductModel();

    $data['products'] = $productModel->findAll();

    return view('pages/product_list', $data);
}
// Add Product Form
public function productAdd() {
  
    return view('pages/product_add');
}


   
    public function save()
    {
    
// 🔐 ROLE CHECK — FIRST LINE
    if (session()->get('user_role') !== 'admin') {
        return $this->response->setJSON([
            'error' => 'Unauthorized access'
        ])->setStatusCode(403);
    }

    // continue only if admin
    $data = $this->request->getPost();
     $productModel = new ProductModel();
    $productModel->insert($data);

   return redirect()->to('Dashboard/product');
    }
// Edit Product Form
public function productEdit($id) {
     $productModel = new ProductModel();
    $data['product'] = $productModel->find($id);
   
    return view('pages/product_edit', $data);
}
// Update Product
public function productUpdate($id)
{
     if (session()->get('user_role') !== 'admin') {
        return $this->response->setJSON([
            'error' => 'Unauthorized access'
        ])->setStatusCode(403);
    }

    $productModel = new ProductModel();
    $product = $productModel->find($id);

    $data = [
        'quantity' => $this->request->getPost('quantity'),
        'name'        => $this->request->getPost('name'),
        'price'       => $this->request->getPost('price'),
        

    ];

    $productModel->update($id, $data);

    return redirect()->to('/products')->with('success','Product Updated!');
}


    public function productDelete($id)
    {
       if (session()->get('user_role') !== 'admin') {
        return $this->response->setJSON([
            'error' => 'Unauthorized access'
        ])->setStatusCode(403);
    }
 $productModel = new ProductModel();
    $productModel->delete($id);

    return redirect()->to('/products')->with('success','Product Deleted!');
    }
     public function user()
    {
         if (session()->get('user_role') !== 'admin') {
        return $this->response->setJSON([
            'error' => 'Unauthorized access'
        ])->setStatusCode(403);
    }
       $userModel = new UserModel();
         $data['users'] = $userModel->findAll();
        return view('pages/users',$data);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}

