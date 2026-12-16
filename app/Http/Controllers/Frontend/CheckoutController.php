<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Slider;
use App\Models\HomeSection;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Coa;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\FrontEndService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
class CheckoutController extends Controller
{
    protected $frontEndService;
    public function __construct(FrontEndService $frontEndService)
    {
        $this->frontEndService = $frontEndService;
    }

   public function landingIndex($productid)
{
    $product = Product::with(['variants', 'images', 'uom'])->findOrFail($productid);

    return view('frontend.landing.index', compact('product'));
}

public function landingOrder(Request $request, $id)
{
    $product = Product::with('variants')->findOrFail($id);

    $request->validate([
        'name'          => 'required|string|max:100',
        'phone'         => ['required', 'regex:/^01[3-9]\d{8}$/'],
        'address'       => 'required|string|min:8',
        'qty'           => 'required|integer|min:1|max:20',
        'delivery_area' => 'required|in:inside,outside',
    ], [
        'name.required'    => 'অনুগ্রহ করে আপনার নাম দিন।',
        'phone.required'   => 'মোবাইল নম্বর দিন।',
        'phone.regex'      => 'সঠিক ১১ সংখ্যার মোবাইল নম্বর দিন।',
        'address.required' => 'পুরো ঠিকানা লিখুন।',
        'address.min'      => 'পুরো ঠিকানা লিখুন।',
    ]);

    // Variant check (stock validation nai)
    $variant = null;
    if ($product->variants->count() > 0) {
        $variant = $product->variants->firstWhere('id', (int) $request->variant_id);
        if (!$variant) {
            return back()->withInput()->with('error', 'অনুগ্রহ করে সাইজ/ভ্যারিয়েন্ট সিলেক্ট করুন।');
        }
    }

    $qty            = (int) $request->qty;
    $price          = $variant ? $variant->sale_price : $product->sale_price;
    $deliveryCharge = $request->delivery_area === 'outside' ? 120 : 60;   // nijer charge onujayi change korun
    $subtotal       = $price * $qty;
    $total          = $subtotal + $deliveryCharge;

    DB::beginTransaction();

    try {
        // 1) User (phone diye khuje, na thakle create). Auto login kora hoy ni.
        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            $user = User::create([
                'name'     => $request->name,
                'phone'    => $request->phone,
                'address'  => $request->address,
                'password' => bcrypt(Str::random(12)),
            ]);
        }

        // 2) Client + COA (client na thakle)
        $client = Client::where('user_id', $user->id)->first();
        if (!$client) {
            $parent  = Coa::findOrFail(7);
            $prefix  = $parent->head_code;
            $maxCode = Coa::withTrashed()->where('parent_id', $parent->id)->max('head_code');
            if ($maxCode) {
                $next     = str_pad((int) substr($maxCode, strlen($prefix)) + 1, 2, '0', STR_PAD_LEFT);
                $headCode = $prefix . $next;
            } else {
                $headCode = $prefix . '01';
            }

            $account = Coa::create([
                'parent_id'   => $parent->id,
                'head_code'   => $headCode,
                'head_name'   => $parent->head_name,
                'transaction' => true,
                'general'     => false,
                'head_type'   => $parent->head_type,
                'status'      => true,
                'updateable'  => false,
                'created_by'  => $user->id,
            ]);

            Client::create([
                'user_id'        => $user->id,
                'region_id'      => null,
                'area_id'        => null,
                'territory_id'   => null,
                'coa_id'         => $account->id,
                'code'           => null,
                'name'           => $request->name,
                'contact_person' => $request->name,
                'phone'          => $request->phone,
                'email'          => $request->phone . '@email.com',
                'address'        => $request->address,
                'bin_no'         => null,
                'credit_limit'   => 0,
                'created_by'     => $user->id,
            ]);
        }

        // 3) Order
        $deliveryText = ($request->delivery_area === 'outside' ? 'ঢাকার বাইরে' : 'ঢাকার ভেতরে')
                        . ' - Delivery ' . $deliveryCharge . ' Tk';

        $order = Order::create([
            'user_id'        => $user->id,
            'order_number'   => 'ORD-' . time(),
            'subtotal'       => $subtotal,
            'discount'       => 0,
            'tax'            => 0,
            'total'          => $total,
            'payment_method' => 'cod',
            'status'         => 'pending',
            'note'           => trim(($request->note ? $request->note . ' | ' : '') . $deliveryText),
        ]);

        // 4) Order item + stock reduce (0 er niche jabe na)
        OrderItem::create([
            'order_id'           => $order->id,
            'product_id'         => $product->id,
            'product_variant_id' => $variant->id ?? null,
            'qty'                => $qty,
            'price'              => $price,
            'size'               => $variant->variant ?? null,
            'total'              => $subtotal,
        ]);

        if ($variant) {
            $variant->update(['stock' => max(0, (int) $variant->stock - $qty)]);
        }

        DB::commit();

        return redirect()->route('order.success')->with('success', 'Order placed successfully');

    } catch (\Throwable $e) {
        DB::rollBack();
        Log::error('Landing order failed: ' . $e->getMessage());
        return back()->withInput()->with('error', 'দুঃখিত, অর্ডার করা যায়নি। আবার চেষ্টা করুন।');
    }
}
    
  
    public function checkout()
    {
        $cart = session('cart', []);

        if (count($cart) == 0) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

         $menus = $this->frontEndService->getMenu();
        return view('frontend.checkout.index', compact('menus','cart'));
    }

    public function buyNow(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
         if($request->variant_id){
            $price = ProductVariant::find($request->variant_id)->sale_price;
         }else{
            $price = $product->sale_price;
         }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty']++;
        } else {
            $cart[$product->id] = [
                'id'         => $product->id,
                'code'       => $product->code,
                'product_type'  => $product->product_type,
                'name'       => $product->name,
                'price'      => $price,
                'qty'        => 1,
                'variant_id' => $request->variant_id,
                'image'      => $product->thumbnail,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('checkout');
    }


    public function placeOrder(Request $request)
    {
         
        if($request->phone){
            $user = User::where('phone', $request->phone)->first();
            if($user){
                auth()->login($user);
            }
           // return back()->withErrors('Please login to continue');
        }
        $request->validate([
            'payment_method' => 'required',
        ]);

        DB::beginTransaction();

        try {

            // 1️⃣ User handle
            if (auth()->check()) {
                $user = auth()->user();
            } else {
                $user = User::create([
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'password' => bcrypt($request->password),
                ]);
                auth()->login($user);
            }
            if ($user) {
            $user_id = $user->id;
            $parent = Coa::findOrFail(7);
                $prefix = $parent->head_code;
                $maxCode = Coa::withTrashed()->where('parent_id', $parent->id)->max('head_code');
                if ($maxCode) {
                    $next = str_pad((int) substr($maxCode, strlen($prefix)) + 1, 2, '0', STR_PAD_LEFT);
                    $headCode = $prefix . $next;
                } else {
                    $headCode = $prefix . '01';
                }
                $account = Coa::create([
                    'parent_id'   => $parent->id,
                    'head_code'   => $headCode,
                    'head_name'   => $parent->head_name,
                    'transaction' => true,
                    'general'     => false,
                    'head_type'   => $parent->head_type,
                    'status'      => true,
                    'updateable'     => false,
                    'created_by'  => Auth::id(),
                ]);
                $client=Client::where('user_id',$user_id)->first();
                if(!$client){
                    Client::create([
                        'user_id'  => $user_id,
                        'region_id' => $request->region_id,
                        'area_id' => $request->area_id,
                        'territory_id' => $request->territory_id,
                        'coa_id' => $account->id,
                        'code' => $request->code,
                        'name' => $request->name,
                        'contact_person' => $request->contact_person,
                        'phone' => $request->phone,
                        'email' => $request->phone.'@email.com',
                        'address' => $request->address,
                        'bin_no' => $request->bin_no,
                        'credit_limit' => $request->credit_limit,
                        'created_by' => Auth::id(),
                    ]);
                }
            }

            $cart = session('cart');
           
            
            // 2️⃣ Order create (NOW WITH TOTALS)
            $order = Order::create([
                'user_id'        => $user->id,
                'order_number'   => 'ORD-' . time(),
                'subtotal'       => $request->subtotal,
                'discount'       => $request->discount ?? 0,
                'tax'            => $request->tax ?? 0,
                'total'          => $request->total,
                'payment_method' => $request->payment_method,
                'status'         => 'pending',
                'note'       => $request->note,
            ]);

            $cart = session()->get('cart', []);
            $sizes = $request->size ?? [];
            foreach ($cart as $key => &$item) {
                if (isset($sizes[$key])) {
                    $item['size'] = $sizes[$key];
                }
            }
            unset($item);


            // 3️⃣ Order items + stock reduce
            foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id'           => $order->id,
                        'product_id'         => $item['id'],
                        'product_variant_id' => $item['variant_id'] ?? null,
                        'qty'                => $item['qty'],
                        'price'              => $item['price'],
                        'size'               => $item['size'] ?? null,
                        'total'              => $item['price'] * $item['qty'],
                    ]);
                // Variant stock reduce
                if (!empty($item['variant_id']) || !empty($item['id'])) {
                    ProductVariant::where('id', $item['variant_id'])->orWhere('product_id', $item['id'])
                        ->decrement('stock', $item['qty']);
                }
            }

            session()->forget('cart');

            DB::commit();

            return redirect()->route('order.success')
                ->with('success', 'Order placed successfully');

        } catch (\Exception $e) { dd($e->getMessage());
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }



}