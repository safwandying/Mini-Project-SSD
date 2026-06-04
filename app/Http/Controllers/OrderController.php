<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

/** OWASP ASVS V4 - IDOR Prevention: all queries scoped to Auth user | SSDF PW.5 */
class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->with('items.product')
            ->orderBy('created_at','desc')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        // findOrFail scoped to THIS user — another user's order ID returns 404
        $order = Auth::user()->orders()->with('items.product')->findOrFail((int)$id);
        return view('orders.show', compact('order'));
    }
}
