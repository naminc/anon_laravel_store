<?php

namespace App\Services;

use App\Services\Interfaces\CartServiceInterface;
use App\Repositories\Interfaces\CartRepositoryInterface;

/**
 * Class CartService
 * @package App\Services
 */
class CartService implements CartServiceInterface
{
    protected $cartRepository;

    public function __construct(CartRepositoryInterface $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }

    public function add(array $data)
    {
        $data['user_id'] = auth()->id();
        $unique = [
            'user_id'    => $data['user_id'],
            'product_id' => $data['product_id'],
            'size_id'    => $data['size_id'] ?? null,
            'color_id'   => $data['color_id'] ?? null,
        ];

        $existing = $this->cartRepository->findByAttributes($unique);
        if ($existing) {
            $quantity = $existing->quantity + ($data['quantity'] ?? 1);
            return $this->cartRepository->update($existing->id, ['quantity' => $quantity]);
        }
        return $this->cartRepository->add($data);
    }
    public function get($user_id)
    {
        return $this->cartRepository->get($user_id);
    }
    public function update($id, $quantity)
    {
        return $this->cartRepository->update($id, ['quantity' => $quantity]);
    }
    public function getCount($user_id)
    {
        return $this->cartRepository->getCount($user_id);
    }
    public function delete($id)
    {
        return $this->cartRepository->delete($id);
    }
}
