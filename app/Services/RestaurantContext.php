<?php

namespace App\Services;

use App\Models\Restaurant;

class RestaurantContext
{
    protected ?Restaurant $restaurant = null;

    public function setRestaurant(Restaurant $restaurant): void
    {
        $this->restaurant = $restaurant;
    }

    public function getRestaurant(): ?Restaurant
    {
        return $this->restaurant;
    }

    public function getRestaurantId(): ?int
    {
        return $this->restaurant?->id;
    }

    public function clear(): void
    {
        $this->restaurant = null;
    }
}
