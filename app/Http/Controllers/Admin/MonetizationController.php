<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Affiliate;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MonetizationController extends Controller
{
    // =============================================
    // DASHBOARD PRINCIPAL
    // =============================================
    
    public function index()
    {
        // Statistiques des revenus
        $totalRevenue = Transaction::where('status', 'completed')->sum('final_amount');
        $totalTransactions = Transaction::where('status', 'completed')->count();
        $averageOrderValue = $totalTransactions > 0 ? round($totalRevenue / $totalTransactions, 2) : 0;
        
        // Revenus par mois (12 derniers mois)
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Transaction::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('final_amount');
            $monthlyRevenue[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue,
            ];
        }
        
        // Utilisation des coupons
        $couponStats = [
            'total_coupons' => Coupon::count(),
            'active_coupons' => Coupon::where('is_active', true)->count(),
            'total_used' => Coupon::sum('used_count'),
            'total_discount' => Transaction::where('status', 'completed')->sum('discount_amount'),
        ];
        
        // Performance des affiliés
        $affiliateStats = [
            'total_affiliates' => Affiliate::count(),
            'active_affiliates' => Affiliate::where('is_active', true)->count(),
            'total_earnings' => Affiliate::sum('total_earnings'),
            'total_withdrawn' => Affiliate::sum('withdrawn_amount'),
        ];
        
        // Dernières transactions
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->limit(10)
            ->get();
        
        return view('admin.monetization.index', compact(
            'totalRevenue', 'totalTransactions', 'averageOrderValue',
            'monthlyRevenue', 'couponStats', 'affiliateStats', 'recentTransactions'
        ));
    }
    
    // =============================================
    // GESTION DES PRIX
    // =============================================
    
    public function pricing()
    {
        $currentPrices = [
            'single_report' => setting('price_single_report', 99),
            'premium_report' => setting('price_premium_report', 199),
            'subscription_monthly' => setting('price_subscription_monthly', 49),
            'subscription_yearly' => setting('price_subscription_yearly', 499),
        ];
        
        return view('admin.monetization.pricing', compact('currentPrices'));
    }
    
    public function updatePricing(Request $request)
    {
        $request->validate([
            'single_report' => 'required|numeric|min:0',
            'premium_report' => 'required|numeric|min:0',
            'subscription_monthly' => 'required|numeric|min:0',
            'subscription_yearly' => 'required|numeric|min:0',
        ]);
        
        foreach ($request->only(['single_report', 'premium_report', 'subscription_monthly', 'subscription_yearly']) as $key => $value) {
            setting(["price_{$key}" => $value]);
        }
        
        return redirect()->back()->with('success', 'Prix mis à jour avec succès.');
    }
    
    // =============================================
    // GESTION DES COUPONS
    // =============================================
    
    public function coupons()
    {
        $coupons = Coupon::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.monetization.coupons', compact('coupons'));
    }
    
    public function couponsCreate()
    {
        return view('admin.monetization.coupons-create');
    }
    
    public function couponsStore(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
        ]);
        
        Coupon::create([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'min_order_amount' => $request->min_order_amount,
            'max_uses' => $request->max_uses,
            'starts_at' => $request->starts_at,
            'expires_at' => $request->expires_at,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.monetization.coupons')
            ->with('success', 'Coupon créé avec succès.');
    }
    
    public function couponsEdit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.monetization.coupons-edit', compact('coupon'));
    }
    
    public function couponsUpdate(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        
        $request->validate([
            'code' => 'required|string|unique:coupons,code,' . $id,
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
        ]);
        
        $coupon->update([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'min_order_amount' => $request->min_order_amount,
            'max_uses' => $request->max_uses,
            'starts_at' => $request->starts_at,
            'expires_at' => $request->expires_at,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.monetization.coupons')
            ->with('success', 'Coupon mis à jour.');
    }
    
    public function couponsDelete($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();
        
        return redirect()->back()->with('success', 'Coupon supprimé.');
    }
    
    public function couponsToggle($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->is_active = !$coupon->is_active;
        $coupon->save();
        
        return redirect()->back()->with('success', 'Statut du coupon modifié.');
    }
    
    // =============================================
    // GESTION DES AFFILIÉS
    // =============================================
    
    public function affiliates()
    {
        $affiliates = Affiliate::with('user')->orderBy('total_earnings', 'desc')->paginate(15);
        return view('admin.monetization.affiliates', compact('affiliates'));
    }
    
    public function affiliatesCreate()
    {
        $users = User::role('student')->whereDoesntHave('affiliate')->get();
        return view('admin.monetization.affiliates-create', compact('users'));
    }
    
    public function affiliatesStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:affiliates,user_id',
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);
        
        Affiliate::create([
            'user_id' => $request->user_id,
            'affiliate_code' => Str::random(10),
            'commission_rate' => $request->commission_rate,
        ]);
        
        return redirect()->route('admin.monetization.affiliates')
            ->with('success', 'Affilié créé avec succès.');
    }
    
    public function affiliatesEdit($id)
    {
        $affiliate = Affiliate::with('user')->findOrFail($id);
        return view('admin.monetization.affiliates-edit', compact('affiliate'));
    }
    
    public function affiliatesUpdate(Request $request, $id)
    {
        $affiliate = Affiliate::findOrFail($id);
        
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);
        
        $affiliate->update([
            'commission_rate' => $request->commission_rate,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.monetization.affiliates')
            ->with('success', 'Affilié mis à jour.');
    }
    
    public function affiliatesDelete($id)
    {
        $affiliate = Affiliate::findOrFail($id);
        $affiliate->delete();
        
        return redirect()->back()->with('success', 'Affilié supprimé.');
    }
    
    // =============================================
    // GESTION DES PAIEMENTS
    // =============================================
    
    public function payments()
    {
        $paymentMethods = PaymentMethod::orderBy('order')->get();
        $transactions = Transaction::with('user')->latest()->paginate(20);
        
        return view('admin.monetization.payments', compact('paymentMethods', 'transactions'));
    }
    
    public function paymentMethodsUpdate(Request $request)
    {
        $methods = $request->input('methods', []);

        foreach ($methods as $id => $data) {
            $method = PaymentMethod::find($id);
            if ($method) {
                $method->update([
                    'is_active' => isset($data['is_active']),
                    'order' => $data['order'] ?? 0,
                ]);
            }
        }
        
        return redirect()->back()->with('success', 'Méthodes de paiement mises à jour.');
    }
    
    // =============================================
    // TRANSACTIONS
    // =============================================
    
    public function transactions()
    {
        $transactions = Transaction::with(['user', 'coupon', 'affiliate'])
            ->latest()
            ->paginate(20);
        
        $stats = [
            'total' => Transaction::where('status', 'completed')->sum('final_amount'),
            'count' => Transaction::where('status', 'completed')->count(),
            'pending' => Transaction::where('status', 'pending')->count(),
            'failed' => Transaction::where('status', 'failed')->count(),
        ];
        
        return view('admin.monetization.transactions', compact('transactions', 'stats'));
    }
    
    public function transactionShow($id)
    {
        $transaction = Transaction::with(['user', 'coupon', 'affiliate'])->findOrFail($id);
        return view('admin.monetization.transaction-show', compact('transaction'));
    }
}