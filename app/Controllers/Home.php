<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Home extends BaseController
{
    protected $produkModel;

    // Constructor - Jalankan saat controller dibuat
    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }

    // Method index - Menampilkan dashboard
    public function index()
    {
        // Siapkan data untuk view
        $data = [
            'title' => 'Dashboard',
            
            // Statistik cards
            'earnings_monthly' => 40000,           // $40,000
            'earnings_annual' => 215000,           // $215,000
            'tasks_progress' => 50,                // 50%
            'pending_requests' => 18,              // 18 requests
            
            // Total produk dari database
            'total_products' => $this->produkModel->countAll(),
            
            // Data untuk chart earnings (simulasi data per bulan)
            'earnings_data' => [
                'Jan' => 5000, 
                'Feb' => 8000, 
                'Mar' => 12000, 
                'Apr' => 15000, 
                'May' => 18000, 
                'Jun' => 20000,
                'Jul' => 22000, 
                'Aug' => 25000, 
                'Sep' => 28000, 
                'Oct' => 27000, 
                'Nov' => 32000, 
                'Dec' => 40000
            ],
            
            // Data untuk chart revenue (simulasi sumber revenue)
            'revenue_sources' => [
                'direct' => 60,      // 60%
                'social' => 25,      // 25%
                'referral' => 15     // 15%
            ]
        ];

        // Tampilkan view dashboard dengan data
        return view('dashboard', $data);
    }
}