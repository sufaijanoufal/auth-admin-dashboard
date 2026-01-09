<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // not logged in
        if (! $session->has('user_role')) {
            return redirect()->to('/login');
        }

        // role mismatch
        if ($arguments && $session->get('user_role') !== $arguments[0]) {

            // AJAX request
            if ($request->isAJAX()) {
                return service('response')
                    ->setJSON(['error' => 'Unauthorized'])
                    ->setStatusCode(403);
            }

            // normal request
            return redirect()->to('/dashboard');
        }

        return null; // ✅ VERY IMPORTANT
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // no action
    }
}
