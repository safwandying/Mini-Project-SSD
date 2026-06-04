<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

/** OWASP ASVS V7 - Logging & Monitoring | ASVS V4 - Access Control | SSDF PW.6 */
class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'    => User::where('role','user')->count(),
            'total_products' => Product::count(),
            'total_orders'   => Order::count(),
            'pending_orders' => Order::where('status','pending')->count(),
            'revenue'        => Order::where('status','completed')->sum('total_amount'),
        ];
        $recentLogs = AuditLog::with('user')->orderBy('created_at','desc')->limit(10)->get();
        return view('admin.dashboard', compact('stats','recentLogs'));
    }

    public function auditLogs(Request $request)
    {
        $allowed = ['login_success','login_failed','login_rate_limited','logout',
                    'user_registered','product_created','product_updated','product_deleted',
                    'order_placed','order_status_updated','unauthorized_access',
                    'profile_updated','password_changed','user_status_changed'];
        $query = AuditLog::with('user')->orderBy('created_at','desc');
        if ($e = $request->input('event')) {
            if (in_array($e, $allowed)) $query->where('event', $e);
        }
        if ($from = $request->input('from')) $query->whereDate('created_at','>=',$from);
        if ($to   = $request->input('to'))   $query->whereDate('created_at','<=',$to);
        $logs = $query->paginate(50);
        return view('admin.audit-logs', compact('logs','allowed'));
    }

    public function users()
    {
        $users = User::orderBy('created_at','desc')->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function toggleUser(User $user)
    {
        if ($user->isAdmin()) return back()->with('error','Cannot modify admin accounts.');
        $user->update(['is_active' => !$user->is_active]);
        $action = $user->is_active ? 'activated' : 'banned';
        AuditLog::record('user_status_changed', "Admin {$action} user [{$user->id}]: {$user->email}", auth()->id());
        return back()->with('success', "User {$action}.");
    }

    public function orders(Request $request)
    {
        $statuses = ['pending','processing','completed','cancelled'];
        $query    = Order::with('user')->orderBy('created_at','desc');
        if ($s = $request->input('status')) {
            if (in_array($s, $statuses)) $query->where('status', $s);
        }
        $orders = $query->paginate(20);
        return view('admin.orders', compact('orders','statuses'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate(['status' => ['required','in:pending,processing,completed,cancelled']]);
        $order->update(['status' => $request->status]);
        AuditLog::record('order_status_updated', "Order #{$order->id} set to: {$request->status}", auth()->id());
        return back()->with('success','Order status updated.');
    }
}
