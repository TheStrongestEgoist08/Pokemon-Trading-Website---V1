<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;

use App\Models\TradeHistory;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Crypt;

class HistoryController extends Controller
{
    public function viewHistory() {
        $user_id = Auth::id();

        $trade_history = TradeHistory::where('trainer_id', $user_id)
            ->orWhere('trader_id', $user_id)
            ->orderBy('date_traded', 'DESC')
            ->get();

        # dd($trade_history, $user_id);

        return view('contents.user.history', [
            'trade_history' => $trade_history,
        ]);
    }

    public function viewHistoryDetails($encrypted_trade_no) {
        try {
            $trade_no = Crypt::decrypt($encrypted_trade_no);
        } catch(\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Invalid trade No.']);
        }

        $trade_history = TradeHistory::findOrFail($trade_no);

        if(!$trade_history) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Trade History not found.']);
        }

        return view('contents.user.history.view-details', [
            'trade_history' => $trade_history,
        ]);
    }
}
