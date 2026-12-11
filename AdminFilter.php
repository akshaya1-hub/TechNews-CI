<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');
        if (! $user) return redirect()->to('/login')->with('error', 'Please log in first.');
        if (($user['role'] ?? '') !== 'admin') return redirect()->to('/')->with('error', 'Admin access required.');
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
