<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/** OWASP ASVS V4 - IDOR Prevention, session-based cart | SSDF PW.5 */
class CartController extends Controller
{
    public function index()
    {
        $cart  = session()->get('cart', []);
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        return view('cart.index', compact('cart','total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => ['required','integer','min:1','max:100']]);
        if (!$product->is_active) abort(404);
        $qty  = min((int)$request->quantity, $product->stock);
        $cart = session()->get('cart', []);
        if (isset($cart[$product->id]))
            $cart[$product->id]['qty'] = min($cart[$product->id]['qty'] + $qty, $product->stock);
        else
            $cart[$product->id] = ['name'=>$product->name,'price'=>(float)$product->price,'qty'=>$qty,'emoji'=>$product->emoji];
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', "\"{$product->name}\" added to cart.");
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[(int)$productId]);
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Item removed.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('cart.index')->with('error', 'Cart is empty.');

        try {
            DB::transaction(function() use ($cart, $request) {
                $total = 0; $items = [];
                foreach ($cart as $pid => $item) {
                    $product = Product::lockForUpdate()->findOrFail((int)$pid);
                    if ($product->stock < $item['qty']) throw new \Exception("Insufficient stock for: {$product->name}");
                    $total += $product->price * $item['qty'];
                    $product->decrement('stock', $item['qty']);
                    $items[] = ['product_id'=>$product->id,'quantity'=>$item['qty'],'unit_price'=>$product->price];
                }
                $order = Order::create([
                    'user_id'      => Auth::id(),
                    'total_amount' => $total,
                    'status'       => 'pending',
                    'notes'        => substr(strip_tags($request->input('notes','')), 0, 500),
                ]);
                foreach ($items as $i) $order->items()->create($i);
                AuditLog::record('order_placed', "Order #{$order->id} placed. Total: RM{$total}", Auth::id());
            });
            session()->forget('cart');
            return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }
}
