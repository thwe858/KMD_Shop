<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
class FrontController extends Controller
{
    public function shop()
    {
        $items=Item::orderBy('id','DESC')->paginate(8);
        // var_dump($items);
        return view('front.shop',compact('items'));
    }

    public function shopItem($id)
    { $item = Item::findOrFail($id);

    return view('front.shop-item', compact('item'));
    }
    public function carts(){
        $payments=Payment::all();
        return view('front.carts',compact('payments'));
    }
   public function orderNow(Request $request){
    //  dd($request);
      
      $dataArray=json_decode($request->orderItems,true);//json_decode is convert to array
      $voucher_no=time();
      //$file_name=time().'.'.$request->payment_slip->extension();
      $file_name=time();
      $upload=$request->payment_slip->move(public_path('images/payment-slips/'),$file_name);
      //$data is come from localstorage
      //$request is input data from Form
      //dd($dataArray);
      foreach($dataArray as $data){
       // dd($data['qty']);
        $order =new Order();
        $order->voucher_no=$voucher_no;
        $order->total=intval($data['qty'])*($data['price']-($data['price']*($data['discount']/100)));
        $order->qty=$data['qty'];
        $order->payment_slip = '/images/payment-slips/'.$file_name;
        $order->status='Pending';
        $order->note=$request->note;
      //$order->address = $request->address;
        $order->item_id=$data['id'];
        $order->payment_id = $request->payment_method;
        $order->user_id=Auth::id();
        $order->save();
      }
      return 'Your order Successful';
    }
}