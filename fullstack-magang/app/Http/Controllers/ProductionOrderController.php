namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use Illuminate\Http\Request;

class ProductionOrderController extends Controller
{
    // Menampilkan order produksi
    public function index()
    {
        $orders = ProductionOrder::all(); // Mengambil semua order produksi
        return view('dashboard.staff', compact('orders'));  // Mengirim data ke tampilan untuk Staff
    }

    // Menambahkan data dummy order produksi
    public function run()
    {
        // Menambahkan beberapa order produksi dummy ke database
        \App\Models\ProductionOrder::create([
            'product' => 'Product 1',
            'quantity' => 100,
            'status' => 'pending',
            'production_date' => now(),  // Menambahkan tanggal produksi
        ]);

        \App\Models\ProductionOrder::create([
            'product' => 'Product 2',
            'quantity' => 200,
            'status' => 'in_progress',
            'production_date' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Dummy orders created successfully!');
    }

    // Memperbarui status produksi
    public function updateStatus(Request $request, $id)
    {
        $order = ProductionOrder::find($id);
        $order->status = $request->status;  // Memperbarui status
        $order->save();

        return redirect()->route('dashboard')->with('success', 'Production order status updated!');
    }
}
