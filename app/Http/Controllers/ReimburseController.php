<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reimbursement;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ReimburseController extends Controller
{
  public function claims(Request $request)
{
    // Start building the query
    if (auth()->user()->role === 'admin') {
        $query = Reimbursement::with('user');
        $employees = User::where('role', 'employee')->get(); // For admin filter dropdown
    } else {
        $query = Reimbursement::with('user')->where('user_id', auth()->id());
        $employees = collect(); // Empty collection for non-admin users
    }

    // Apply filters
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    if ($request->filled('start_date')) {
        $query->whereDate('date', '>=', $request->start_date);
    }

    if ($request->filled('end_date')) {
        $query->whereDate('date', '<=', $request->end_date);
    }

    if (auth()->user()->role === 'admin' && $request->filled('employee')) {
        $query->where('user_id', $request->employee);
    }

    // Clone query for stats before pagination
    $statsQuery = clone $query;

    // Get filtered claims with pagination
    $claims = $query->orderBy('created_at', 'desc')->paginate(10);

    // Stats based on filtered claims
    $allClaims = $statsQuery->get();

    $stats = [
        'pending' => $allClaims->where('status', 'pending')->count(),
        'approved' => $allClaims->where('status', 'approved')->count(),
        'rejected' => $allClaims->where('status', 'rejected')->count(),
        'total' => $allClaims->where('status', 'approved')->sum('amount'),
    ];

    return view('claims.reimburse', compact('claims', 'stats', 'employees'));
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'receipt' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $receiptPath = $request->file('receipt')->store('receipts', 'public');

        Reimbursement::create([
            'date' => $validated['date'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'receipt_path' => $receiptPath,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('claims.reimburse')->with('success', 'Claim submitted successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected'
        ]);

        $claim = Reimbursement::findOrFail($id);
        $claim->status = $validated['status'];

        if ($validated['status'] === 'rejected') {
            $claim->rejection_reason = $validated['rejection_reason'];
        }

        $claim->save();

        return redirect()->route('claims.reimburse')->with('success', 'Claim status updated successfully!');
    }

    public function update(Request $request, $id)
    {
        $claim = Reimbursement::findOrFail($id);

        // Check if user can edit this claim (own claim or admin)
        if ($claim->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return redirect()->route('claims.reimburse')->with('error', 'Unauthorized to edit this claim.');
        }

        // Check if claim is still pending
        if ($claim->status !== 'pending') {
            return redirect()->route('claims.reimburse')->with('error', 'Only pending claims can be edited.');
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'receipt' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        // Handle new receipt upload if provided
        if ($request->hasFile('receipt')) {
            // Delete old receipt
            if ($claim->receipt_path && Storage::disk('public')->exists($claim->receipt_path)) {
                Storage::disk('public')->delete($claim->receipt_path);
            }
            // Store new receipt
            $validated['receipt_path'] = $request->file('receipt')->store('receipts', 'public');
        }

        $claim->update($validated);

        return redirect()->route('claims.reimburse')->with('success', 'Claim updated successfully!');
    }

    public function destroy($id)
    {
        $claim = Reimbursement::findOrFail($id);

        // Check if user can delete this claim (own claim or admin)
        if ($claim->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return redirect()->route('claims.reimburse')->with('error', 'Unauthorized to delete this claim.');
        }

        // Check if claim is still pending
        if ($claim->status !== 'pending') {
            return redirect()->route('claims.reimburse')->with('error', 'Only pending claims can be deleted.');
        }

        // Delete receipt file
        if ($claim->receipt_path && Storage::disk('public')->exists($claim->receipt_path)) {
            Storage::disk('public')->delete($claim->receipt_path);
        }

        $claim->delete();

        return redirect()->route('claims.reimburse')->with('success', 'Claim deleted successfully!');
    }
}
