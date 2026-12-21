<?php

namespace App\Http\Controllers;

use App\Models\Withdrawal;
use App\Services\FreelancerService;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function __construct(protected ?FreelancerService $freelancerService = null)
    {
        $this->freelancerService = $freelancerService ?? app(FreelancerService::class);
    }

    // Host: View withdrawals and request form
    public function index()
    {
        $user = auth()->user();
        $withdrawals = $user->withdrawals()->latest()->get();
        $availableBalance = (float) $user->availableBalance();
        $minWithdrawal = $this->freelancerService->getMinWithdrawalAmount();
        $bankAccount = $user->bankAccount;

        return view('host.withdrawals.index', compact('withdrawals', 'availableBalance', 'minWithdrawal', 'bankAccount'));
    }

    // Host: Request withdrawal
    public function store(Request $request)
    {
        $user = auth()->user();
        $availableBalance = (float) $user->availableBalance();
        $minWithdrawal = $this->freelancerService->getMinWithdrawalAmount();

        if (!$user->bankAccount) {
            return back()->with('error', 'Please add a bank account before requesting a withdrawal.');
        }

        if ($availableBalance < $minWithdrawal) {
            return back()->with('error', 'You need at least ₦' . number_format($minWithdrawal, 2) . ' in accumulated earnings before requesting a withdrawal.');
        }

        $request->validate([
            'amount' => ['required', 'numeric', 'min:' . $minWithdrawal, 'max:' . $availableBalance],
        ]);

        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'status' => 'pending',
        ]);

        app(\App\Services\AdminNotificationService::class)->notify(
            'Withdrawal Request: ₦' . number_format((float) $withdrawal->amount, 2),
            'New Withdrawal Request',
            "{$user->name} submitted a withdrawal request.",
            [
                'User' => $user->name . ' (' . $user->email . ')',
                'Amount' => '₦' . number_format((float) $withdrawal->amount, 2),
                'Status' => 'Pending Review',
            ],
            route('admin.withdrawals.index'),
            'Review Withdrawals'
        );

        return back()->with('success', 'Withdrawal request submitted successfully.');
    }

    // Admin: List all withdrawals
    public function adminIndex()
    {
        $withdrawals = Withdrawal::with('user.bankAccount')->latest()->paginate(20);
        $minWithdrawal = $this->freelancerService->getMinWithdrawalAmount();

        return view('admin.withdrawals.index', compact('withdrawals', 'minWithdrawal'));
    }

    // Admin: Update status (Approve/Reject)
    public function updateStatus(Request $request, Withdrawal $withdrawal)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,processing,paid',
            'admin_notes' => 'nullable|string'
        ]);

        $withdrawal->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes
        ]);

        return back()->with('success', 'Withdrawal status updated to ' . $request->status . '.');
    }
}
