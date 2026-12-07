<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function orders()
    {
        $orders = auth()->user()->orders;
        return view('orders.orders', compact('orders'));
    }

    public function createorderView()
    {
        return view('orders.createorder');
    }

    public function createorderPost(Request $request)
    {
        $data = $request->validate([
            'placement' => 'required|in:1,2,3',
            'datetime' => 'required|date',
            'payment' => 'required|in:1,2',
        ], [
            'required' => 'Это поле обязательно для заполнения',
            'in' => 'Некорректное значение',
        ]);

        auth()->user()->orders()->create($data);
        return redirect()->route('orders')->with('success', 'Заявка создана!');
    }

    public function update(Request $request, $id)
    {
        $order = auth()->user()->orders()->findOrFail($id);
        $data = $request->validate([
            'placement' => 'required|in:1,2,3',
            'datetime' => 'required|date',
            'payment' => 'required|in:1,2',
        ], [
            'required' => 'Это поле обязательно для заполнения',
            'in' => 'Некорректное значение',
        ]);
        $order->update($data);
        return redirect()->route('orders')->with('success', 'Заявка обновлена!');
    }

    public function delete($id)
    {
        $order = auth()->user()->orders()->findOrFail($id);
        $order->delete();
        return redirect()->route('orders')->with('success', 'Заявка удалена!');
    }

    public function addReview(Request $request, $id)
    {
        $request->validate([
            'review' => 'required',
        ],[
            'required' => 'Это поле обязательно для заполнения',
        ]);
        $order = auth()->user()->orders()->findOrFail($id);
        $order->update(['review' => $request->review]);

        return back()->with('success', 'Отзыв добавлен');
    }

    public function adminorders()
    {
        $orders = Order::with('user')->get();
        return view('users.admin', compact('orders'));
    }

    public function statusChange(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1,2',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return redirect()->route('admin')->with('success', 'Статус изменен');
    }
}
