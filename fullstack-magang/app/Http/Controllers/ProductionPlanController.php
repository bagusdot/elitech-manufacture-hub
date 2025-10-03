<?php

namespace App\Http\Controllers;

use App\Models\ProductionPlan;
use Illuminate\Http\Request;

class ProductionPlanController extends Controller
{
    // Menyimpan rencana produksi
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'plan_name' => 'required|string',
            'production_date' => 'required|date',
        ]);

        // Membuat rencana produksi baru
        $plan = new ProductionPlan();
        $plan->name = $request->plan_name;
        $plan->production_date = $request->production_date;
        $plan->status = 'Pending';  // Status awal
        $plan->save();

        // Redirect setelah berhasil
        return redirect()->route('dashboard')->with('success', 'Production plan created successfully!');
    }

    // Menampilkan halaman edit rencana produksi
    public function edit($id)
    {
        $plan = ProductionPlan::findOrFail($id); // Ambil rencana produksi berdasarkan ID
        return view('production.edit', compact('plan')); // Tampilkan halaman edit dengan data rencana
    }

    // Mengupdate rencana produksi
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'plan_name' => 'required|string',
            'production_date' => 'required|date',
        ]);

        // Cari rencana produksi berdasarkan ID
        $plan = ProductionPlan::findOrFail($id);

        // Update data rencana produksi
        $plan->name = $request->plan_name;
        $plan->production_date = $request->production_date;
        $plan->status = 'Pending';  // Status bisa disesuaikan
        $plan->save();

        // Redirect setelah berhasil
        return redirect()->route('dashboard')->with('success', 'Production plan updated successfully!');
    }

    // Menghapus rencana produksi
    public function destroy($id)
    {
        $plan = ProductionPlan::findOrFail($id);
        $plan->delete();

        // Redirect setelah berhasil
        return redirect()->route('dashboard')->with('success', 'Production plan deleted successfully!');
    }
}
