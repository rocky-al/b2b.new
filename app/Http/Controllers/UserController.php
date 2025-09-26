<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Dashboard';
        return view('userPanel.dashboard', compact('title'));
    }

    public function refund(Request $request)
    {
        $title = 'Refund';

        $data = collect([]);

        for ($i = 1; $i <= 15; $i++) {
            $data->push((object) [
                'id' => $i,
                'amount' => rand(100, 1000),
                'status' => $i % 2 == 0 ? 'refund_requested' : 'refunded',
                'trn_id' => '592854181477841dSDSADSADSAF',
                'b_connect' => $i % 2 == 0 ? '592854181477841dSDSADSADSAF' : 'N/A',
                'created_at' => now()->subDays($i),
            ]);

        }

        // 🔹 Manual pagination
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentItems = $data->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $refunds = new LengthAwarePaginator(
            $currentItems,
            $data->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('userPanel.refund', compact('title', 'refunds'));
    }

    public function raiseComplaint(Request $request){
        $title = 'Raise Complaint';
        return view('userPanel.raise-complaint', compact('title'));
    }

     public function rentPayment(Request $request){
        $title = 'Rent Payment';
        return view('userPanel.rent-payment', compact('title'));
    }

    public function complaintList(Request $request)
    {
        $title = 'Complaint List';
        return view('userPanel.complaint-list', compact('title'));
    }

    public function creditCardBill(Request $request)
    {
        $title = 'Credit Card Bill Payments';
        $providers = Provider::get();
        $providers = ($providers->isNotEmpty()) ? $providers->toArray() : array();
        return view('userPanel.bbps.creditCard-bill', compact('title', 'providers'));
    }

     public function gasBill(Request $request)
    {
        $title = 'Gas Bill Payments';
        $providers = Provider::get();
        $providers = ($providers->isNotEmpty()) ? $providers->toArray() : array();
        return view('userPanel.bbps.gas-bill', compact('title', 'providers'));
    }

     public function broadbandBill(Request $request)
    {
        $title = 'Broadband Bill Payments';
        $providers = Provider::get();
        $providers = ($providers->isNotEmpty()) ? $providers->toArray() : array();
        return view('userPanel.bbps.broadband-bill', compact('title', 'providers'));
    }

    public function electricityBill(Request $request)
    {
        $title = 'Electricity Bill Payment';
        $providers = Provider::get();
        $providers = ($providers->isNotEmpty()) ? $providers->toArray() : array();
        return view('userPanel.bbps.electricity-bill', compact('title', 'providers'));
    }

    public function transaction(Request $request)
    {
        $title = 'Transactions';

        $data = collect([]);

        for ($i = 1; $i <= 15; $i++) {
            $data->push((object) [
                'id' => $i,
                'amount' => rand(100, 1000),
                'status' => $i % 2 == 0 ? 'completed' : 'pending',
                'trn_id' => '592854181477841dSDSADSADSAF',
                'b_connect' => $i % 2 == 0 ? '592854181477841dSDSADSADSAF' : 'N/A',
                'created_at' => now()->subDays($i),
            ]);

        }

        // 🔹 Manual pagination
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentItems = $data->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $transactions = new LengthAwarePaginator(
            $currentItems,
            $data->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('userPanel.transaction', compact('title', 'transactions'));
    }

    public function notifications(Request $request)
    {
        $title = 'Notifications';

        // Dummy notifications array
        $data = collect([
            ['msg' => 'Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.', 'type' => 'success', 'created_at' => now()->subMinutes(5)],
            ['msg' => 'Your rent payment for this month is pending. Please complete it before due date.', 'type' => 'warning', 'created_at' => now()->subHours(1)],
            ['msg' => 'Failed transaction while paying vendor. Please try again later.', 'type' => 'error', 'created_at' => now()->subDays(1)],
            ['msg' => 'Insurance premium reminder: Pay before 20th Sept to avoid penalty.', 'type' => 'info', 'created_at' => now()->subDays(2)],
            ['msg' => 'New update available for your account dashboard.', 'type' => 'info', 'created_at' => now()->subDays(3)],
            ['msg' => 'Congratulations! You received cashback of ₹200 on bill payment.', 'type' => 'success', 'created_at' => now()->subDays(5)],
            ['msg' => 'Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.Your electricity bill payment was successful and receipt has been generated.', 'type' => 'success', 'created_at' => now()->subMinutes(5)],
            ['msg' => 'Your rent payment for this month is pending. Please complete it before due date.', 'type' => 'warning', 'created_at' => now()->subHours(1)],
            ['msg' => 'Failed transaction while paying vendor. Please try again later.', 'type' => 'error', 'created_at' => now()->subDays(1)],
            ['msg' => 'Insurance premium reminder: Pay before 20th Sept to avoid penalty.', 'type' => 'info', 'created_at' => now()->subDays(2)],
            ['msg' => 'New update available for your account dashboard.', 'type' => 'info', 'created_at' => now()->subDays(3)],
            ['msg' => 'Congratulations! You received cashback of ₹200 on bill payment.', 'type' => 'success', 'created_at' => now()->subDays(5)],
        ]);

        // Pagination manually
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pagedData = new LengthAwarePaginator(
            $data->forPage($currentPage, $perPage),
            $data->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $notifications = $pagedData;

        return view('notifications', compact('title', 'notifications'));
    }
}
