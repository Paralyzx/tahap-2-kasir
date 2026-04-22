<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $items = Item::with('category')
            ->where('stock', '>', 0)
            ->latest()
            ->get();

        $cart = session()->get('cart', []);

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        return view('transactions.index', compact('items', 'cart', 'total'));
    }

        public function addToCart(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'qty' => 'required|integer|min:1',
        ], [
            'item_id.required' => 'Item wajib dipilih.',
            'item_id.exists' => 'Item yang dipilih tidak valid.',
            'qty.required' => 'Qty wajib diisi.',
            'qty.integer' => 'Qty harus berupa angka.',
            'qty.min' => 'Qty minimal 1.',
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($request->qty > $item->stock) {
            return redirect()->back()->withErrors([
                'qty' => 'Qty melebihi stok yang tersedia.',
            ])->withInput();
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$item->id])) {
            $newQty = $cart[$item->id]['qty'] + $request->qty;

            if ($newQty > $item->stock) {
                return redirect()->back()->withErrors([
                    'qty' => 'Total qty di keranjang melebihi stok yang tersedia.',
                ])->withInput();
            }

            $cart[$item->id]['qty'] = $newQty;
            $cart[$item->id]['total'] = $item->price * $newQty;
        } else {
            $cart[$item->id] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'qty' => $request->qty,
                'total' => $item->price * $request->qty,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('transactions.index')
            ->with('success', 'Item berhasil ditambahkan ke keranjang.');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'pay_total' => 'required|integer|min:0',
        ], [
            'pay_total.required' => 'Jumlah bayar wajib diisi.',
            'pay_total.integer' => 'Jumlah bayar harus berupa angka.',
            'pay_total.min' => 'Jumlah bayar tidak boleh negatif.',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('transactions.index')
                ->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        if ($request->pay_total < $total) {
            return redirect()->route('transactions.index')
                ->withErrors(['pay_total' => 'Jumlah bayar kurang dari total transaksi.'])
                ->withInput();
        }

        foreach ($cart as $cartItem) {
            $item = Item::findOrFail($cartItem['id']);

            if ($cartItem['qty'] > $item->stock) {
                return redirect()->route('transactions.index')
                    ->withErrors([
                        'cart' => 'Stok item ' . $item->name . ' tidak mencukupi.'
                    ]);
            }
        }

        $transaction = DB::transaction(function () use ($cart, $request, $total) {
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'date' => now(),
                'total' => $total,
                'pay_total' => $request->pay_total,
            ]);

            foreach ($cart as $cartItem) {
                $item = Item::findOrFail($cartItem['id']);

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'item_id' => $item->id,
                    'qty' => $cartItem['qty'],
                    'subtotal' => $cartItem['price'] * $cartItem['qty'],
                ]);

                $item->decrement('stock', $cartItem['qty']);
            }

            return $transaction;
        });

        session()->forget('cart');

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', 'Transaksi berhasil diselesaikan.');
    }

    public function history()
    {
        $transactions = Transaction::with('user')->latest()->get();

        return view('transactions.history', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('user', 'details.item.category');

        return view('transactions.show', compact('transaction'));
    }
}