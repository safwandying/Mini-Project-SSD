<?php
namespace Database\Seeders;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\AuditLog;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create(['name'=>'Admin SecureShop','email'=>'admin@secureshop.com','password'=>'Admin@1234!','role'=>'admin','is_active'=>true]);
        $user  = User::create(['name'=>'John Doe','email'=>'user@secureshop.com','password'=>'User@1234!','role'=>'user','is_active'=>true]);

        $products = [
            ['name'=>'Wireless Noise-Cancelling Headphones','description'=>'Premium headphones with active noise cancellation, 30-hour battery life, and comfortable over-ear design.','price'=>299.99,'stock'=>50,'category'=>'electronics'],
            ['name'=>'Mechanical Gaming Keyboard','description'=>'RGB backlit mechanical keyboard with Cherry MX switches, N-key rollover, and aluminium frame.','price'=>149.99,'stock'=>30,'category'=>'electronics'],
            ['name'=>'Ergonomic Wireless Mouse','description'=>'Wireless ergonomic mouse with 8 programmable buttons, 4000 DPI precision sensor and 70-hour battery.','price'=>79.99,'stock'=>80,'category'=>'electronics'],
            ['name'=>'Classic Fit Cotton T-Shirt','description'=>'Soft 100% organic cotton t-shirt, pre-shrunk and machine washable. Available in all sizes.','price'=>24.99,'stock'=>200,'category'=>'clothing'],
            ['name'=>'The Clean Coder','description'=>'A code of conduct for professional programmers by Robert C. Martin. Essential reading.','price'=>39.99,'stock'=>75,'category'=>'books'],
            ['name'=>'Single-Origin Coffee Beans 1kg','description'=>'Colombian Arabica, medium roast. Best for espresso and pour-over brewing.','price'=>54.99,'stock'=>100,'category'=>'food'],
            ['name'=>'Ergonomic Office Chair','description'=>'Adjustable lumbar support, breathable mesh back, 4D armrests and multi-tilt mechanism.','price'=>499.00,'stock'=>12,'category'=>'home'],
            ['name'=>'Smart Desk LED Lamp','description'=>'USB-C powered, 5 colour temps, touch dimmer and built-in wireless phone charger base.','price'=>89.99,'stock'=>60,'category'=>'home'],
        ];
        foreach ($products as $p) Product::create(array_merge($p, ['is_active'=>true]));

        // Sample orders
        $order1 = Order::create(['user_id'=>$user->id,'total_amount'=>449.97,'status'=>'completed']);
        OrderItem::create(['order_id'=>$order1->id,'product_id'=>1,'quantity'=>1,'unit_price'=>299.99]);
        OrderItem::create(['order_id'=>$order1->id,'product_id'=>4,'quantity'=>1,'unit_price'=>24.99]);
        OrderItem::create(['order_id'=>$order1->id,'product_id'=>6,'quantity'=>2,'unit_price'=>54.99]);

        $order2 = Order::create(['user_id'=>$user->id,'total_amount'=>149.99,'status'=>'processing','notes'=>'Gift wrap please.']);
        OrderItem::create(['order_id'=>$order2->id,'product_id'=>2,'quantity'=>1,'unit_price'=>149.99]);

        // Seed audit logs
        AuditLog::create(['user_id'=>$admin->id,'event'=>'user_registered','description'=>'Admin account created.','ip_address'=>'127.0.0.1','user_agent'=>'Seeder']);
        AuditLog::create(['user_id'=>$user->id, 'event'=>'user_registered','description'=>'New user registered: user@secureshop.com','ip_address'=>'192.168.1.10','user_agent'=>'Mozilla/5.0']);
        AuditLog::create(['user_id'=>$user->id, 'event'=>'login_success',  'description'=>'User logged in: user@secureshop.com','ip_address'=>'192.168.1.10','user_agent'=>'Mozilla/5.0']);
        AuditLog::create(['user_id'=>null,       'event'=>'login_failed',   'description'=>'Failed login for email: hacker@evil.com','ip_address'=>'10.0.0.99','user_agent'=>'curl/7.68']);
        AuditLog::create(['user_id'=>null,       'event'=>'login_failed',   'description'=>'Failed login for email: hacker@evil.com','ip_address'=>'10.0.0.99','user_agent'=>'curl/7.68']);
        AuditLog::create(['user_id'=>null,       'event'=>'login_rate_limited','description'=>'Rate limit hit: 5 attempts for hacker@evil.com','ip_address'=>'10.0.0.99','user_agent'=>'curl/7.68']);
        AuditLog::create(['user_id'=>$user->id, 'event'=>'order_placed',   'description'=>"Order #{$order1->id} placed. Total: RM449.97",'ip_address'=>'192.168.1.10','user_agent'=>'Mozilla/5.0']);
        AuditLog::create(['user_id'=>null,       'event'=>'unauthorized_access','description'=>'Non-admin attempted admin/dashboard','ip_address'=>'172.16.0.5','user_agent'=>'Mozilla/5.0']);
    }
}
