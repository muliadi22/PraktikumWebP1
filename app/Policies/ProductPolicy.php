<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Semua role yang sudah login boleh melihat daftar.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Hanya admin yang boleh menambah data.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(Role::Admin);
    }

    /**
     * Hanya admin yang boleh mengubah data.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->hasRole(Role::Admin);
    }

    /**
     * Hanya admin yang boleh menghapus data.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->hasRole(Role::Admin);
    }
}