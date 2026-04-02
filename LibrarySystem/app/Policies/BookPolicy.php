<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Book;

class BookPolicy
{
    public function manageBooks(User $user)
    {
        return $user->isAdmin() || $user->isLibrarian();
    }
}