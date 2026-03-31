<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Loan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    /**
     * Display the Petugas dashboard.
     */
    public function index()
    {
        // 1. Statistics Cards
        $stats = [
            'total_books' => Book::count(),
            'total_users' => User::where('role', 'user')->count(),
            'loans_this_month' => Loan::whereMonth('tanggal_pinjam', Carbon::now()->month)
                                     ->whereYear('tanggal_pinjam', Carbon::now()->year)
                                     ->count(),
            'active_loans' => Loan::where('status', 'dipinjam')->count(),
        ];

        // 2. Data Active Loans (Join correctly to users and books)
        $activeLoans = Loan::with(['user', 'book'])
                           ->where('status', 'dipinjam')
                           ->latest()
                           ->limit(10)
                           ->get();

        // 3. Monthly Activity (Report data for the last 6 months)
        $monthlyReport = Loan::select(
                                DB::raw('MONTHNAME(tanggal_pinjam) as month_name'),
                                DB::raw('COUNT(*) as total_loans')
                            )
                            ->where('tanggal_pinjam', '>=', Carbon::now()->subMonths(6))
                            ->groupBy('month_name', DB::raw('MONTH(tanggal_pinjam)'))
                            ->orderBy(DB::raw('MONTH(tanggal_pinjam)'))
                            ->get();

        return view('dashboard.petugas', compact('stats', 'activeLoans', 'monthlyReport'));
    }

    /**
     * Display all loans for management.
     */
    public function loansIndex(Request $request)
    {
        $status = $request->query('status', 'all');
        
        $query = Loan::with(['user', 'book'])->latest();
        
        if ($status !== 'all') {
            $query->where('status', $status);
        } else {
            // Order pending first for easier management if viewing all
            $query->orderByRaw("FIELD(status, 'pending') DESC");
        }

        $loans = $query->paginate(15)->withQueryString();

        return view('dashboard.petugas_loans', compact('loans', 'status'));
    }

    /**
     * Approve a pending loan request (7 days).
     */
    public function approveLoan(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan pending yang dapat disetujui.');
        }

        $loan->update([
            'status' => 'dipinjam',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7), // 7 days from now
        ]);

        return back()->with('success', 'Permintaan peminjaman berhasil disetujui untuk 7 hari kedepan.');
    }

    /**
     * Reject a pending loan request.
     */
    public function rejectLoan(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan pending yang dapat ditolak.');
        }

        $loan->book->increment('stock', $loan->jumlah);

        $loan->update([
            'status' => 'ditolak',
        ]);

        return back()->with('success', 'Permintaan peminjaman ditolak.');
    }

    /**
     * Mark a borrowed book as returned.
     */
    public function returnLoan(Loan $loan)
    {
        if (!in_array($loan->status, ['dipinjam', 'menunggu_pengembalian'])) {
            return back()->with('error', 'Hanya buku yang sedang dipinjam atau menunggu pengembalian yang dapat dikembalikan.');
        }

        // Return stock
        $loan->book->increment('stock', $loan->jumlah);

        $loan->update([
            'status' => 'dikembalikan',
            // optional: you could also set a `returned_at` timestamp if you had one in DB, but the prompt didn't strictly ask
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan dan stok ditambahkan kembali.');
    }

    /**
     * Generate a printable monthly report.
     */
    public function generateReport(Request $request)
    {
        // Default to current month and year if not provided
        $month = $request->query('month', Carbon::now()->month);
        $year = $request->query('year', Carbon::now()->year);

        $loans = Loan::with(['user', 'book'])
                     ->whereMonth('tanggal_pinjam', $month)
                     ->whereYear('tanggal_pinjam', $year)
                     ->orderBy('tanggal_pinjam', 'asc')
                     ->get();

        $reportDate = Carbon::createFromDate($year, $month, 1)->format('F Y');

        return view('dashboard.petugas_report', compact('loans', 'reportDate'));
    }
}
