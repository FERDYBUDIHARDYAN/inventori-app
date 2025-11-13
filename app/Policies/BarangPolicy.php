<?php

namespace App\Policies;

use App\Models\Barang;
use App\Models\User;

class BarangPolicy
{
    public function viewAny(User $user) { return in_array($user->role, ['admin','user']); }
    public function view(User $user, Barang $barang) { return in_array($user->role, ['admin','user']); }
    public function create(User $user) { return $user->role === 'admin'; }
    public function update(User $user, Barang $barang) { return $user->role === 'admin'; }
    public function delete(User $user, Barang $barang) { return $user->role === 'admin'; }
}