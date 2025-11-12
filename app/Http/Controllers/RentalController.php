<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    /**
     * Menampilkan form rental baru
     */
    public function create()
    {
        $barang = Barang::where('barang_stok', '>', 0)->get();
        return view('rental.create', compact('barang'));
    }

    /**
     * Menyimpan data rental baru
     */
    public function store(Request $request)
    {
        $request->validate([
            "rental_user_id" => "required|exists:user,user_id",
            "barang_id" => "required|exists:barang,barang_id",
            "quantity" => "required|integer|min:1",
            "rental_mulai" => "required|date",
            "rental_selesai" => "required|date|after_or_equal:rental_mulai",
            "rental_catatan" => "nullable|string"
        ]);

        DB::beginTransaction();

        try {
            $barang = Barang::findOrFail($request->barang_id);

            if ($barang->barang_stok < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok barang tidak mencukupi.'
                ], 400);
            }

            // Kurangi stok langsung saat disewa
            $barang->decrement('barang_stok', $request->quantity);

            // Tentukan status otomatis berdasarkan tanggal
            $today = now();
            if ($today->lt($request->rental_mulai)) {
                $status = 'menunggu';
            } elseif ($today->between($request->rental_mulai, $request->rental_selesai)) {
                $status = 'sedang disewa';
            } else {
                $status = 'selesai disewa';
            }

            $rental = Rental::create([
                "rental_id" => Str::uuid(),
                "rental_user_id" => $request->rental_user_id,
                "barang_id" => $request->barang_id,
                "quantity" => $request->quantity,
                "rental_mulai" => $request->rental_mulai,
                "rental_selesai" => $request->rental_selesai,
                "rental_status" => $status,
                "rental_total_harga" => $barang->barang_harga_sewa * $request->quantity,
                "rental_catatan" => $request->rental_catatan
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman berhasil dibuat dengan status otomatis.',
                'data' => $rental
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat rental: ' . $e->getMessage()
            ], 400);
        }
    }


    private function reduceBarangStock($barangId, $quantity)
    {
        $barang = Barang::findOrFail($barangId);

        if ($barang->barang_stok < $quantity) {
            throw new \Exception("Stok {$barang->barang_nama} tidak mencukupi");
        }

        $barang->barang_stok -= $quantity;
        $barang->save();

        return $barang;
    }


    private function restoreBarangStock($barangId, $quantity)
    {
        $barang = Barang::findOrFail($barangId);

        $barang->barang_stok += $quantity;
        $barang->save();

        return $barang;
    }

    /**
     * Validasi ketersediaan barang untuk single barang
     */
    private function validateBarangAvailability($barangId, $quantity, $startDate, $endDate)
    {
        // Cek stok barang
        $barang = Barang::find($barangId);
        if ($barang->barang_stok < $quantity) {
            throw new \Exception("Stok {$barang->barang_nama} tidak mencukupi. Stok tersedia: {$barang->barang_stok}");
        }

        // Cek ketersediaan untuk periode yang diminta
        $availableQuantity = $this->getAvailableBarangQuantity($barangId, $startDate, $endDate);

        if ($availableQuantity < $quantity) {
            throw new \Exception("{$barang->barang_nama} hanya tersedia {$availableQuantity} unit untuk periode yang diminta");
        }
    }

    /**
     * Mendapatkan jumlah barang yang tersedia
     */
    private function getAvailableBarangQuantity($barangId, $startDate, $endDate)
    {
        $barang = Barang::findOrFail($barangId);
        $totalStok = $barang->barang_stok;

        // Hitung barang yang sedang disewa dalam periode yang sama
        $rentedQuantity = Rental::where('barang_id', $barangId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->where('rental_mulai', '<=', $endDate)
                        ->where('rental_selesai', '>=', $startDate);
                });
            })
            ->whereIn('rental_status', ['menunggu', 'sedang disewa'])
            ->sum('quantity');

        return $totalStok - $rentedQuantity;
    }

    /**
     * Menghitung total harga rental untuk single barang
     */
    private function calculateTotalPrice($barangId, $quantity, $startDate, $endDate)
    {
        $barang = Barang::find($barangId);
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $days = $start->diffInDays($end) + 1; // Termasuk hari terakhir

        return $barang->barang_harga_sewa * $quantity * $days;
    }

    /**
     * Generate ID rental unik
     */
    private function generateRentalId()
    {
        return 'RENT-' . date('Ymd-His') . '-' . Str::random(4);
    }

    /**
     * Validasi transisi status
     */
    private function validateStatusTransition($currentStatus, $newStatus)
    {
        $allowedTransitions = [
            'menunggu' => ['sedang disewa', 'gagal'],
            'sedang disewa' => ['selesai disewa', 'gagal'],
            'selesai disewa' => [],
            'gagal' => []
        ];

        if (!in_array($newStatus, $allowedTransitions[$currentStatus])) {
            throw new \Exception("Transisi status dari {$currentStatus} ke {$newStatus} tidak diizinkan");
        }
    }

    /**
     * Menampilkan history rental user
     */
    public function userRentalHistory($userId)
    {
        $rentals = Rental::with(['barang']) // Relasi ke tabel barang
            ->where('rental_user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rentals
        ]);
    }

    /**
     * Menampilkan detail rental
     */
    public function show($rentalId)
    {
        $rental = Rental::with(['barang', 'user'])
            ->findOrFail($rentalId);

        return response()->json([
            'success' => true,
            'data' => $rental
        ]);
    }

    /**
     * Membatalkan rental
     */
    public function cancel($rentalId)
    {
        try {
            $rental = Rental::findOrFail($rentalId);

            // Hanya bisa membatalkan jika status masih menunggu
            if ($rental->rental_status !== 'menunggu') {
                throw new \Exception("Hanya bisa membatalkan rental dengan status menunggu");
            }

            $rental->update([
                'rental_status' => 'gagal'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rental berhasil dibatalkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan rental: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Mendapatkan daftar rental (untuk admin)
     */


    public function index(Request $request)
    {
        $query = Rental::with(['barang', 'user']);

        if ($request->has('status') && $request->status != '') {
            $query->where('rental_status', $request->status);
        }

        if ($request->has('start_date') && $request->start_date != '') {
            $query->where('rental_mulai', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->where('rental_selesai', '<=', $request->end_date);
        }

        $rentals = $query->orderBy('created_at', 'desc')->get();

        // Otomatis update status sebelum dikirim
        foreach ($rentals as $rental) {
            $this->updateStatusOtomatis($rental);
        }

        return response()->json([
            'success' => true,
            'data' => $rentals
        ]);
    }


    private function updateStatusOtomatis(Rental $rental)
    {
        $today = now();
        $oldStatus = $rental->rental_status;
        $newStatus = $oldStatus;

        if ($rental->rental_status !== 'gagal') {
            if ($today->lt(Carbon::parse($rental->rental_mulai))) {
                $newStatus = 'menunggu';
            } elseif ($today->between(Carbon::parse($rental->rental_mulai), Carbon::parse($rental->rental_selesai))) {
                $newStatus = 'sedang disewa';
            } elseif ($today->gt(Carbon::parse($rental->rental_selesai))) {
                $newStatus = 'selesai disewa';
            }
        }

        if ($newStatus !== $oldStatus) {
            $rental->update(['rental_status' => $newStatus]);

            // Atur stok otomatis
            if ($oldStatus === 'sedang disewa' && $newStatus === 'selesai disewa') {
                $this->restoreBarangStock($rental->barang_id, $rental->quantity);
            }
        }

        return $rental;
    }

    public function destroy($rentalId)
    {
        try {
            DB::beginTransaction();

            // 1️⃣ Cari data rental berdasarkan ID
            $rental = Rental::findOrFail($rentalId);

            // 2️⃣ Ambil data barang terkait
            $barang = Barang::findOrFail($rental->barang_id);

            // 3️⃣ Kembalikan stok barang sesuai jumlah yang disewa
            $barang->barang_stok += $rental->quantity;
            $barang->save();

            // 4️⃣ Hapus data rental
            $rental->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rental berhasil dihapus dan stok barang telah dikembalikan.',
                'data' => [
                    'barang_id' => $barang->barang_id,
                    'stok_terbaru' => $barang->barang_stok
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus rental: ' . $e->getMessage()
            ], 400);
        }
    }
}
