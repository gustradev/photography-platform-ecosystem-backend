<?php

namespace App\Policies;

use App\Models\Package;
use App\Models\User;

class PackagePolicy
{
    public function view(User $user, Package $package): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->photographerProfile()->exists();
    }

    public function update(User $user, Package $package): bool
    {
        return $user->id === $package->photographer->user_id;
    }

    public function delete(User $user, Package $package): bool
    {
        return $user->id === $package->photographer->user_id;
    }
}