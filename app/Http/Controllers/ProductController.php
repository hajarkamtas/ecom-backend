<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\orderMail;



class ProductController extends Controller
{
   public function index(Request $request)
{
    if (!$request->session()->get('email'))  return redirect()->route('auth.logout');

    $prods = Product::all();
   
    return view('products.index')->with([
        'prods' => $prods,
        'email' => $request->session()->get('email'),
        'priv' => $request->session()->get('priv')
    ]);
}

    public function store(Request $request)
{
    $request->validate([
        'picture' => 'required|image|mimes:png,jpg,jpeg|max:500000'
    ]);

    $pictureName = uniqid() . '.' . $request->picture->extension();
    $request->picture->move(public_path('pictures'), $pictureName);

    $prod = new Product;

    $prod->name = $request->input('name');
    $prod->description = $request->input('description');
    $prod->pdDate = $request->input('pdDate');
    $prod->type = $request->input('type');
    $prod->CatID = $request->input('catID');
    $prod->price = $request->input('price');
    $prod->picture = $pictureName;
    $prod->save();

    return redirect()->route('products.index');
}


    public function form()
    {
        $cats = Category::all();
        return view('products.form')->with(['cats' => $cats]);
    }

    public function show($id)
    {
        $prod = Product::find($id);
        return view('products.show')->with(['prod' => $prod]);
    }

    public function edit($id)
    {
        $prod = Product::find($id);
        $cats = Category::all();
        return view('products.edit')->with(['prod' => $prod, 'cats' => $cats]);
    }

    public function update(Request $request, $id)
    {
        $prod = Product::find($id);

        $prod->name = $request->input('name');
        $prod->description = $request->input('description');
        $prod->pdDate = $request->input('pdDate');
        $prod->type = $request->input('type');
        $prod->picture = $request->input('picture');
        $prod->CatID = $request->input('catID');
        $prod->price = $request->input('price');


        $prod->save();

        return redirect()->route('products.index');
    }

    public function del($id)
    {
        $prod = Product::find($id);
        $prod->delete();
        return redirect()->route('products.index');
    }

    public function search(Request $request)
{
    $criteria = $request->input('search');

    $prods = Product::where('name', 'like', '%' . $criteria . '%')
                    ->orWhere('description', 'like', '%' . $criteria . '%')
                    ->get();

    return view('products.index')->with([
        'prods' => $prods,
        'email' => $request->session()->get('email'),
        'priv'  => $request->session()->get('priv')
    ]);
}

public function add2cart(Request $request, $id)
{
    $qty = $request->quantity;

    if (!$request->session()->has('cart')) {
        $request->session()->put('cart', []);
    }

    $cart = $request->session()->get('cart');
    $found = false;

    foreach ($cart as $i => $line) {
        if ($line[0] == $id) {
            $cart[$i][1] += $qty;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $cart[] = [$id, $qty];
    }

    $request->session()->put('cart', $cart);

    return redirect()->route('product.cart');
}


public function cart(Request $request)
{
    $cart = $request->session()->get('cart', []);
    $items = [];
    $total = 0;

    foreach ($cart as $line) {
        $prod = Product::find($line[0]);
        $qty = $line[1];
        $lineTotal = $prod->price * $qty;

        $items[] = [
            'product' => $prod,
            'qty' => $qty,
            'lineTotal' => $lineTotal
        ];

        $total += $lineTotal;
    }

    return view('products.cart')->with([
        'items' => $items,
        'total' => $total
    ]);
}


public function removeFromCart(Request $request, $id)
{
    $cart = $request->session()->get('cart', []);

    foreach ($cart as $index => $line) {
        if ($line[0] == $id) {
            if ($line[1] > 1) {
                $cart[$index][1]--;
            } else {
                unset($cart[$index]);
            }
            break;
        }
    }

    $request->session()->put('cart', array_values($cart));

    return redirect()->route('product.cart');
}


public function clearCart(Request $request)
{
    $request->session()->put('cart', []);
    return redirect()->route('product.cart');
}
public function orderForm(Request $request)
{
    if (!$request->session()->has('cart')) {
        return redirect()->route('products.index');
    }

    return view('products.order');
}
public function productPdf($id)
{
    $prod = Product::findOrFail($id);

    $pdf = Pdf::loadView('products.pdf', [
        'prod' => $prod
    ]);

    return $pdf->download('product_'.$prod->id.'.pdf');
}

public function validateOrder(Request $request)
{
    $cart = $request->session()->get('cart', []);
    if (count($cart) == 0) return redirect()->route('products.index');

    $order = new \App\Models\Order();
    $order->email = $request->session()->get('email');
    $order->date = now();
    $order->save();

    foreach ($cart as $line) {
        $qte = new \App\Models\Qte();
        $qte->order_id = $order->id;
        $qte->product_id = $line[0];
        $qte->quantity = $line[1];
        $qte->save();
    }
$mailData = [
    'title' => 'Order confirmed',
    'body'  => 'Your order has been successfully validated.'
];

Mail::to($order->email)->send(new orderMail($mailData));

$request->session()->forget('cart');

return view('products.confirm')->with([
    'order' => $order,
    'qtes' => \App\Models\Qte::where('order_id', $order->id)->get()
]);
}
// public function confirmOrder(Request $request)
// {
//     $request->validate([
//         'name' => 'required',
//         'email' => 'required|email',
//         'card' => 'required'
//     ]);

//     return view('products.confirm');
// }






// public function add2cart(Request $request, $id)
// {
//     $prod = Product::find($id);
//         $item = [
//         'product' => $prod,
//         'quantity' => $request->quantity
//     ];

//     if (!$request->session()->has('cart')) {
//         $request->session()->put('cart', []);
//     }

//     $cart = $request->session()->get('cart');

//     $cart[] = $item;

//     $request->session()->put('cart', $cart);

//     return redirect()->route('product.cart');
// }

// // public function add2cart(Request $request, $id)
// // {
// //     $qty = $request->quantity;
// //     if (!$request->session()->has('cart')) {
// //         $request->session()->put('cart', []);
// //     }
// //     $cart = $request->session()->get('cart');
// //     $line = array($id, $qty);
// //     array_push($cart, $line);

// //     $request->session()->put('cart', $cart);

// //     return redirect()->route('product.cart');
    
// // }

// public function cart(Request $request)
// {
//     $cart = $request->session()->get('cart', []);

//     return view('products.cart')->with(['cart' => $cart]);
// }

// }
}