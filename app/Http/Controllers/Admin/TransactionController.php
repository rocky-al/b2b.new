<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function __construct()
    {
        $this->transactions = resolve(Transaction::class);
    }

    public function index(Request $request)
    {
        $currenturl = $request->segment(3);

        if ($currenturl == 'all') {
            $request->session()->forget('transaction_formData');
        } else {
            $formData = $request->input('formData');
            if (empty($formData)) {
                $formData = $request->session()->get('transaction_formData');
            }
            $request->session()->put('transaction_formData', $formData);
        }

        $formData = $request->session()->get('transaction_formData', '');

        $requestData = $request->all();
        $sortBy = $requestData['sort'] ?? 'id';
        $sortOrder = $requestData['order'] ?? 'desc';

        $sorting = [
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        ];

        $transactions = $this->transactions->paginate(25, $formData, $sorting);

        $request->session()->put('transactionLastPage', $transactions->currentPage());

        $title = 'Manage Transactions';

        return view('admin.transactions.list', compact('transactions', 'formData', 'sorting', 'title'));
    }

    public function show($id)
    {
        $transaction = Transaction::with('user')->findOrFail($id);
        $title = 'Transaction Details';
        return view('admin.transactions.view', compact('transaction', 'title'));
    }

    public function refund($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->status === 'refund_requested') {
            $transaction->status = 'refunded';
            $transaction->save();
            return redirect()->back()->with('success', 'Transaction marked as refunded.');
        }

        return redirect()->back()->with('error', 'Invalid action.');
    }

}