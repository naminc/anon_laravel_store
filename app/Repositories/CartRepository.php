<?php

namespace App\Repositories;

use App\Repositories\Interfaces\CartRepositoryInterface;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class CartRepository implements CartRepositoryInterface
{
    /**
     * Add or update cart item
     */
    public function add(array $data)
    {
        return DB::transaction(function () use ($data) {
            $query = Cart::where('user_id', $data['user_id'])
                ->where('product_id', $data['product_id']);

            if (!empty($data['size_id'])) {
                $query->where('size_id', $data['size_id']);
            } else {
                $query->whereNull('size_id');
            }

            if (!empty($data['color_id'])) {
                $query->where('color_id', $data['color_id']);
            } else {
                $query->whereNull('color_id');
            }

            $cart = $query->first();

            if ($cart) {
                $cart->increment('quantity', $data['quantity'] ?? 1);
            } else {
                $cart = Cart::create($data);
            }

            return $cart->load(['product', 'size', 'color']);
        });
    }

    public function get($user_id)
    {
        return Cart::select('id', 'user_id', 'product_id', 'size_id', 'color_id', 'quantity')
            ->where('user_id', $user_id)
            ->with(['product', 'size', 'color'])
            ->get();
    }
    public function update($id, array $data)
    {
        return Cart::where('id', $id)->update($data);
    }
    public function getCount($user_id)
    {
        return Cart::where('user_id', $user_id)->count();
    }
    public function delete($id)
    {
        return Cart::where('id', $id)->delete();
    }
    public function findByAttributes(array $attributes)
    {
        return Cart::where($attributes)->first();
    }
}
