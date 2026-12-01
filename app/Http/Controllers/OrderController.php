<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\LoyaltyPoint;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Package;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Milon\Barcode\DNS1D;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with("customer");

        if ($search = $request->search) {
            $query->where("no_order", "like", "%{$search}%")
                  ->orWhereHas("customer", fn($q) => $q->where("nama", "like", "%{$search}%"));
        }

        if ($status = $request->status) {
            $query->where("status", $status);
        }

        $orders = $query->latest()->paginate(15);
        return view("orders.index", compact("orders"));
    }

public function create()
{
    $customers = Customer::orderBy("nama")->get();
    $services = Service::orderBy("nama")->get();

    $packages = Package::with("service")
        ->where("aktif", true)
        ->whereHas("service", function ($query) {
            $query->where("tipe", "kiloan");
        })
        ->orderBy("nama")
        ->get();

    return view("orders.create", compact(
        "customers",
        "services",
        "packages"
    ));
}


public function store(Request $request)
{
    $validated = $request->validate([
        "customer_id" => "required|exists:customers,id",
        "tgl_masuk" => "required|date",
        "catatan" => "nullable|string",
        "items" => "required|array|min:1",
        "items.*.item_type" => "required|in:layanan,paket",
        "items.*.service_id" => "nullable|exists:services,id",
        "items.*.package_id" => "nullable|exists:packages,id",
        "items.*.berat" => "nullable|numeric|min:0.5",
        "items.*.jumlah" => "nullable|integer|min:1",
    ]);

    // Hitung ulang semua harga berdasarkan database.
    $preparedItems = [];
    $totalHarga = 0;

    foreach ($validated["items"] as $index => $item) {

        if ($item["item_type"] === "layanan") {

            if (empty($item["service_id"])) {
                throw ValidationException::withMessages([
                    "items.$index.service_id" => "Silakan pilih layanan.",
                ]);
            }

            $service = Service::findOrFail($item["service_id"]);

            if ($service->tipe === "kiloan") {

                if (empty($item["berat"]) || $item["berat"] < 0.5) {
                    throw ValidationException::withMessages([
                        "items.$index.berat" => "Berat layanan minimal 0,5 kg.",
                    ]);
                }

                $berat = (float) $item["berat"];
                $jumlah = 1;
                $subtotal = round((float) $service->harga * $berat);

            } elseif ($service->tipe === "satuan") {

                if (empty($item["jumlah"]) || $item["jumlah"] < 1) {
                    throw ValidationException::withMessages([
                        "items.$index.jumlah" => "Jumlah minimal 1.",
                    ]);
                }

                $berat = null;
                $jumlah = (int) $item["jumlah"];
                $subtotal = round((float) $service->harga * $jumlah);

            } else {
                throw ValidationException::withMessages([
                    "items.$index.service_id" => "Tipe layanan tidak valid.",
                ]);
            }

            $preparedItems[] = [
                "service_id" => $service->id,
                "package_id" => null,
                "jenis" => $service->tipe,
                "berat" => $berat,
                "jumlah" => $jumlah,
                "harga_satuan" => $service->harga,
                "subtotal" => $subtotal,
            ];

        } elseif ($item["item_type"] === "paket") {

            if (empty($item["package_id"])) {
                throw ValidationException::withMessages([
                    "items.$index.package_id" => "Silakan pilih paket.",
                ]);
            }

            $package = Package::with("service")
                ->where("aktif", true)
                ->find($item["package_id"]);

            if (!$package || !$package->service || $package->service->tipe !== "kiloan") {
                throw ValidationException::withMessages([
                    "items.$index.package_id" => "Paket tidak tersedia atau layanan paket tidak valid.",
                ]);
            }

            if (empty($item["berat"]) || $item["berat"] < 0.5) {
                throw ValidationException::withMessages([
                    "items.$index.berat" => "Berat aktual minimal 0,5 kg.",
                ]);
            }

            $beratAktual = (float) $item["berat"];
            $beratPaket = (float) $package->berat_kg;
            $hargaPaket = (float) $package->harga;
            $hargaTambahan = (float) $package->service->harga;

            $beratTambahan = max(0, $beratAktual - $beratPaket);
            $biayaTambahan = round($beratTambahan * $hargaTambahan);
            $subtotal = round($hargaPaket + $biayaTambahan);

            $preparedItems[] = [
                "service_id" => $package->service_id,
                "package_id" => $package->id,
                "jenis" => "kiloan",
                "berat" => $beratAktual,
                "jumlah" => 1,
                "harga_satuan" => $hargaPaket,
                "subtotal" => $subtotal,

                // Snapshot informasi paket saat transaksi.
                "nama_paket" => $package->nama,
                "berat_paket" => $beratPaket,
                "harga_paket" => $hargaPaket,
                "berat_tambahan" => $beratTambahan,
                "harga_tambahan" => $hargaTambahan,
                "biaya_tambahan" => $biayaTambahan,
            ];
        }

        $totalHarga += $preparedItems[array_key_last($preparedItems)]["subtotal"];
    }

    try {
        DB::beginTransaction();

        // Generate nomor transaksi.
        $noOrder = "LND" . date("ymd") . str_pad(
            Order::withTrashed()->whereDate("created_at", today())->count() + 1,
            3,
            "0",
            STR_PAD_LEFT
        );

        $order = Order::create([
            "no_order" => $noOrder,
            "customer_id" => $validated["customer_id"],
            "tgl_masuk" => $validated["tgl_masuk"],
            "total_harga" => $totalHarga,
            "catatan" => $validated["catatan"] ?? null,
            "status" => "diterima",
        ]);

        foreach ($preparedItems as $preparedItem) {
            $preparedItem["order_id"] = $order->id;
            OrderItem::create($preparedItem);
        }

        DB::commit();

        return redirect()->route("orders.show", $order)
            ->with("success", "Transaksi #{$noOrder} berhasil dibuat.");

    } catch (\Exception $e) {
        DB::rollBack();

        return back()
            ->with("error", "Gagal membuat transaksi: " . $e->getMessage())
            ->withInput();
    }
}


    public function show(Order $order)
    {
        $order->load(["customer", "items.service", "payments"]);
        return view("orders.show", compact("order"));
    }

    public function edit(Order $order)
    {
        $customers = Customer::orderBy("nama")->get();
        $services = Service::orderBy("nama")->get();
        return view("orders.edit", compact("order", "customers", "services"));
    }

    public function update(Request $request, Order $order)
    {
        if ($order->status === "selesai") {
            return redirect()->route("orders.show", $order)
                ->with("error", "Transaksi sudah selesai, status tidak bisa diubah lagi.");
        }

        $validated = $request->validate([
            "customer_id" => "required|exists:customers,id",
            "status" => "required|in:diterima,dicuci,dikeringkan,disetrika,dilipat,siap,diantar,selesai",
            "tgl_masuk" => "required|date",
            "tgl_selesai" => "nullable|date",
            "catatan" => "nullable|string",
        ]);

        // Check whether the order is being completed
        $isBeingCompleted = $order->status !== "selesai"
            && $validated["status"] === "selesai";

        $order->update($validated);

        // Award loyalty points if order is being completed
        if ($isBeingCompleted) {
            $order->customer->earnPoints($order);
        }

        return redirect()->route("orders.show", $order)
            ->with("success", "Status transaksi berhasil diupdate.");
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route("orders.index")
            ->with("success", "Transaksi berhasil dihapus.");
    }

    public function payment(Order $order)
    {
        $order->load("payments");
        return view("orders.payment", compact("order"));
    }

    public function invoice(Order $order)
    {
        $order->load(["customer", "items.service", "payments"]);
        return view("orders.invoice", compact("order"));
    }

    public function label(Order $order)
    {
        $order->load(["customer", "items"]);

        try {
            $barcode = new DNS1D();
            $barcodeSvg = $barcode->getBarcodeSVG($order->no_order, "C128", 2, 45, "black", true);
        } catch (\Exception $e) {
            $barcodeSvg = null;
        }

        return view("orders.label", compact("order", "barcodeSvg"));
    }

    public function trash()
    {
        $orders = Order::onlyTrashed()
            ->with("customer")
            ->latest("deleted_at")
            ->paginate(15);

        return view("orders.trash", compact("orders"));
    }

    public function restore($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->restore();

        return redirect()->route("orders.trash")
            ->with("success", "Order berhasil direstore.");
    }

}