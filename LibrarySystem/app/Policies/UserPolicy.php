<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewMembers(User $user)
    {
        return $user->isAdmin() || $user->isLibrarian();
    }
    
    public function createLibrarian(User $user)
    {
        return $user->isAdmin();
    }
}