<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'user', 'details.book'])
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::all();
        $books = Book::all();

        return view('borrowings.create', compact(
            'members',
            'books'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            $book = Book::lockForUpdate()->findOrFail($request->book_id);

            if ($book->stock < $request->quantity) {
                return back()
                    ->withErrors([
                        'quantity' => 'Stok buku tidak mencukupi.',
                    ])
                    ->withInput();
            }

            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'member_id' => $request->member_id,
                'borrowing_date' => now()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'status' => 'borrowed',
            ]);

            $borrowing->details()->create([
                'book_id' => $book->id,
                'quantity' => $request->quantity,
            ]);

            $book->decrement('stock', $request->quantity);

            return redirect()->route('borrowings.index')
                ->with('success', 'Peminjaman berhasil disimpan.');
        });
    }

    public function return(Borrowing $borrowing)
    {
        return DB::transaction(function () use ($borrowing) {
            if ($borrowing->status !== 'borrowed') {
                return back()->withErrors([
                    'status' => 'Peminjaman ini tidak dapat dikembalikan.',
                ]);
            }

            $borrowing->update([
                'return_date' => now()->toDateString(),
                'status' => 'returned',
            ]);

            foreach ($borrowing->details as $detail) {
                $detail->book()->increment('stock', $detail->quantity);
            }

            return redirect()->route('borrowings.index')
                ->with('success', 'Pengembalian berhasil disimpan.');
        });
    }
}
