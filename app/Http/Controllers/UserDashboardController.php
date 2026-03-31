<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Review;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    /**
     * Display the user dashboard with searchable & filterable books.
     */
    public function index(Request $request)
    {
        // Start a query for books
        $query = Book::with('category')->latest();

        // Check if there is a search term for title or author
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhere('author', 'like', $searchTerm);
            });
        }

        // Check if a specific category filter was applied
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }

        // Paginate results (e.g., 12 books per page) so it scales beautifully
        $books = $query->paginate(12)->withQueryString();
        
        // Fetch categories for the filter dropdown
        $categories = Category::orderBy('name')->get();

        return view('dashboard.user', compact('books', 'categories'));
    }

    /**
     * Display a specific book's rigorous details.
     */
    public function show(Book $book)
    {
        // Load the relationship before sending to view
        $book->load('category');
        
        // Fetch all reviews with their authors
        $reviews = $book->reviews()->with('user')->latest()->get();
        
        // Check eligibility: user must have at least one loan with 'dikembalikan' status
        $hasReturned = false;
        $userReview = null;
        $isLiked = false;
        if (auth()->check()) {
            $hasReturned = Loan::where('user_id', auth()->id())
                               ->where('book_id', $book->id)
                               ->where('status', 'dikembalikan')
                               ->exists();
                               
            $userReview = Review::where('user_id', auth()->id())
                                ->where('book_id', $book->id)
                                ->first();

            $isLiked = auth()->user()->likedBooks()->where('book_id', $book->id)->exists();
        }

        return view('dashboard.book_details', compact('book', 'reviews', 'hasReturned', 'userReview', 'isLiked'));
    }

    /**
     * Submit a borrow request for a book.
     */
    public function borrow(Request $request, Book $book)
    {
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $book->stock,
        ]);

        // Double check stock
        if ($book->stock < $validated['jumlah']) {
            return back()->with('error', 'Stok buku tidak cukup.');
        }

        // Decrement stock
        $book->decrement('stock', $validated['jumlah']);

        // Create loan with pending status
        Loan::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'jumlah' => $validated['jumlah'],
            'status' => 'pending',
            'tanggal_pinjam' => null,
            'tanggal_kembali' => null,
        ]);

        return redirect()->route('dashboard.user.books')->with('success', 'Permintaan peminjaman berhasil diajukan. Menunggu konfirmasi Petugas.');
    }

    /**
     * View user's borrowing history.
     */
    public function myBooks()
    {
        $loans = Loan::with('book')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $likedBooks = auth()->user()->likedBooks()->with('category')->latest()->get();

        return view('dashboard.user_books', compact('loans', 'likedBooks'));
    }

    /**
     * Cancel a pending borrow request.
     */
    public function cancelLoan(Loan $loan)
    {
        // Ensure user owns it and it's pending
        if ($loan->user_id !== auth()->id() || $loan->status !== 'pending') {
            abort(403);
        }

        // Return stock
        $book = $loan->book;
        $book->increment('stock', $loan->jumlah);

        // Delete loan request
        $loan->delete();

        return back()->with('success', 'Permintaan peminjaman berhasil dibatalkan.');
    }

    /**
     * Store or update a book review.
     */
    public function storeReview(Request $request, Book $book)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        // Double check eligibility
        $hasReturned = Loan::where('user_id', auth()->id())
                           ->where('book_id', $book->id)
                           ->where('status', 'dikembalikan')
                           ->exists();

        if (!$hasReturned) {
            return back()->with('error', 'Anda harus pernah meminjam dan mengembalikan buku ini sebelum bisa memberikan ulasan.');
        }

        Review::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $book->id],
            ['rating' => $validated['rating'], 'comment' => $validated['comment']]
        );

        return back()->with('success', 'Ulasan Anda berhasil disimpan. Terima kasih!');
    }

    /**
     * Request to return a borrowed book.
     */
    public function requestReturn(Loan $loan)
    {
        // Ensure user owns it and it's currently dipinjam
        if ($loan->user_id !== auth()->id() || $loan->status !== 'dipinjam') {
            abort(403);
        }

        $loan->update([
            'status' => 'menunggu_pengembalian'
        ]);

        return back()->with('success', 'Pengajuan pengembalian berhasil! Silahkan serahkan buku fisik ke Petugas di perpustakaan.');
    }

    /**
     * Generate PDF layout for Borrow Proof (Bukti Peminjaman).
     */
    public function printBorrow(Loan $loan)
    {
        // Must belong to user (or admin, but here we assume user dashboard bounds)
        if ($loan->user_id !== auth()->id() || $loan->status === 'pending' || $loan->status === 'ditolak') {
            abort(403);
        }

        $loan->load(['user', 'book']);
        return view('dashboard.user_borrow_proof', compact('loan'));
    }

    /**
     * Generate PDF layout for Return Proof (Bukti Pengembalian).
     */
    public function printReturn(Loan $loan)
    {
        // Must belong to user and be returned
        if ($loan->user_id !== auth()->id() || $loan->status !== 'dikembalikan') {
            abort(403);
        }

        $loan->load(['user', 'book']);
        return view('dashboard.user_return_proof', compact('loan'));
    }

    /**
     * Toggle the "like" status of a book for the current user.
     */
    public function toggleLike(Book $book)
    {
        $user = auth()->user();
        if ($user->likedBooks()->where('book_id', $book->id)->exists()) {
            $user->likedBooks()->detach($book->id);
            return back()->with('success', 'Buku dihapus dari keranjang favorit.');
        } else {
            $user->likedBooks()->attach($book->id);
            return back()->with('success', 'Buku berhasil ditambahkan ke keranjang favorit!');
        }
    }
}
