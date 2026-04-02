<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function borrow(Book $book)
    {
        $user = auth()->user();
        
        if (!$user->isMember()) {
            return redirect()->back()->with('error', 'Only members can borrow books.');
        }
        
        if (!$book->isAvailable()) {
            return redirect()->back()->with('error', 'This book is not available.');
        }
        
        if (!$user->canBorrow()) {
            return redirect()->back()->with('error', 'Borrowing Limit Reached! You have reached your maximum limit of ' . $user->borrow_limit . ' books.');
        }
        
        DB::transaction(function () use ($user, $book) {
            Borrowing::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'borrowed_at' => now(),
                'status' => 'borrowed'
            ]);
            
            $book->decrement('available_copies');
            $user->increment('borrowed_count');
        });
        
        return redirect()->back()->with('success', 'Book borrowed successfully!');
    }
    
    public function myBooks()
    {
        $borrowings = auth()->user()->borrowings()->where('status', 'borrowed')->get();
        return view('books.my-books', compact('borrowings'));
    }
    
    public function history()
    {
        $borrowings = auth()->user()->borrowings;
        return view('books.history', compact('borrowings'));
    }
}