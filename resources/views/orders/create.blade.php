
@extends("layouts.admin")
@section("title", "Transaksi Baru")
@section("page_title", "Transaksi Baru")

@section("styles")
<style>
    .order-layout .card {
        height: 100%;
        border-radius: 12px;
    }

    .order-layout .card-header {
        padding: 16px 18px;
        font-weight: 700;
    }

    .order-layout .card-body {
        padding: 18px;
    }

    .order-items-table {
        width: 100%;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .order-items-table th,
    .order-items-table td {
        padding: 10px 6px;
        vertical-align: middle;
        font-size: 13px;
    }

    .order-items-table th {
        white-space: normal;
        text-align: center;
    }

    .order-items-table .form-control,
    .order-items-table .form-select {
        width: 100%;
        min-width: 0;
        padding: 7px 5px;
        font-size: 12px;
    }

    .order-items-table .tipe-display {
        text-align: center;
        font-size: 12px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .order-items-table .harga-display,
    .order-items-table .subtotal-display {
        text-align: right;
        font-weight: 600;
    }

    .order-items-table .detail-paket {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        line-height: 1.5;
        white-space: normal;
    }

    .order-total {
        font-size: 15px !important;
        font-weight: 800;
        white-space: nowrap;
    }

    @media (max-width: 1199px) {
        .order-table-wrapper {
            overflow-x: auto;
        }

        .order-items-table {
            min-width: 720px;
        }
    }
</style>
@endsection

@section("content")
<form action="{{ route("orders.store") }}" method="POST" id="order-form">
    @csrf

<div class="row order-layout g-3">
    <div class="col-12">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-person me-1"></i> Data Pelanggan
                </div>
                
                   <div class="card-body">
    <div class="row g-3 align-items-start">
        <div class="col-lg-5 col-md-6">
            <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
            <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->nama }} - {{ $c->no_telp }}
                    </option>
                @endforeach
            </select>

            @error('customer_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="mt-2">
                <a href="{{ route('customers.create') }}" target="_blank" class="small">
                    <i class="bi bi-plus-circle"></i> Pelanggan baru
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
            <input type="date" name="tgl_masuk" class="form-control"
                   value="{{ old('tgl_masuk', date('Y-m-d')) }}" required>
        </div>

        <div class="col-lg-4">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
        </div>

</div>
</div>
</div>
</div>

<div class="col-12">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-cart me-1"></i> Item Transaksi

                    <button type="button" class="btn btn-sm btn-outline-primary float-end" onclick="tambahItem()">
                        <i class="bi bi-plus-lg"></i> Tambah Item
                    </button>
                </div>

                <div class="card-body">
                    <div class="order-table-wrapper">
    <table class="table table-bordered align-middle order-items-table" id="items-table">
                            <thead class="table-light">
<tr>
    <th style="width:14%">Jenis Item</th>
    <th style="width:22%">Pilihan</th>
    <th style="width:8%">Tipe</th>
    <th style="width:10%">Berat (kg)</th>
    <th style="width:9%">Jumlah</th>
    <th style="width:14%">Harga</th>
    <th style="width:17%">Subtotal</th>
    <th style="width:6%"></th>
</tr>
                            </thead>

                            <tbody id="items-container"></tbody>

                            <tfoot>
                                <tr class="table-active">
                                    <th colspan="6" class="text-end">Total Transaksi:</th>
                                    <th id="total-display" class="order-total">Rp 0</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="alert alert-info small mb-0">
                        <strong>Informasi paket:</strong>
                        Harga paket berlaku sebagai harga dasar. Jika berat aktual melebihi berat paket,
                        kelebihannya dihitung menggunakan tarif layanan terkait.
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-lg"></i> Simpan Transaksi
                </button>
                <a href="{{ route("orders.index") }}" class="btn btn-outline-secondary btn-lg">Batal</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push("scripts")
<script>
const services = @json($services);
const packages = @json($packages);

let itemIndex = 0;

function formatRupiah(value) {
    return "Rp " + Math.round(value).toLocaleString("id-ID");
}

function tambahItem() {
    const container = document.getElementById("items-container");
    const idx = itemIndex++;

    const row = document.createElement("tr");
    row.dataset.index = idx;

    const serviceOptions = services.map(service => `
        <option value="${service.id}"
            data-tipe="${service.tipe}"
            data-harga="${service.harga}">
            ${service.nama} (${formatRupiah(Number(service.harga))})
        </option>
    `).join("");

    const packageOptions = packages.map(pkg => `
        <option value="${pkg.id}"
            data-service-id="${pkg.service_id}"
            data-berat="${pkg.berat_kg}"
            data-harga="${pkg.harga}"
            data-tarif="${pkg.service ? pkg.service.harga : 0}"
            data-service-name="${pkg.service ? pkg.service.nama : ""}">
            ${pkg.nama} - ${pkg.berat_kg} kg (${formatRupiah(Number(pkg.harga))})
        </option>
    `).join("");

    row.innerHTML = `
        <td>
            <select name="items[${idx}][item_type]"
                class="form-select form-select-sm item-type"
                onchange="ubahJenisItem(this)" required>
                <option value="layanan">Layanan</option>
                <option value="paket">Paket</option>
            </select>
        </td>

        <td>
            <select name="items[${idx}][service_id]"
                class="form-select form-select-sm pilihan-item"
                onchange="pilihanBerubah(this)" required>
                <option value="">-- Pilih Layanan --</option>
                ${serviceOptions}
            </select>

            <select name="items[${idx}][package_id]"
                class="form-select form-select-sm pilihan-paket d-none"
                onchange="pilihanBerubah(this)" disabled>
                <option value="">-- Pilih Paket --</option>
                ${packageOptions}
            </select>

            <small class="text-muted detail-paket d-none"></small>
        </td>

        <td class="tipe-display">-</td>

        <td>
            <input type="number"
                name="items[${idx}][berat]"
                class="form-control form-control-sm berat-input"
                min="0.5" step="0.5" disabled
                oninput="hitungSubtotal(this)">
        </td>

        <td>
            <input type="number"
                name="items[${idx}][jumlah]"
                class="form-control form-control-sm jumlah-input"
                min="1" step="1" value="1" disabled
                oninput="hitungSubtotal(this)">
        </td>

        <td>
            <input type="text"
                class="form-control form-control-sm harga-display"
                value="Rp 0" readonly>
        </td>

        <td>
            <input type="text"
                class="form-control form-control-sm subtotal-display"
                value="Rp 0" readonly>
            <input type="hidden"
                name="items[${idx}][harga]"
                class="harga-input">
            <input type="hidden"
                name="items[${idx}][subtotal]"
                class="subtotal-input" value="0">
        </td>

        <td>
            <button type="button"
                class="btn btn-sm btn-outline-danger"
                onclick="hapusItem(this)">
                <i class="bi bi-x"></i>
            </button>
        </td>
    `;

    container.appendChild(row);
    ubahJenisItem(row.querySelector(".item-type"));
}

function ubahJenisItem(select) {
    const row = select.closest("tr");
    const isPackage = select.value === "paket";

    const serviceSelect = row.querySelector(".pilihan-item");
    const packageSelect = row.querySelector(".pilihan-paket");
    const beratInput = row.querySelector(".berat-input");
    const jumlahInput = row.querySelector(".jumlah-input");
    const detail = row.querySelector(".detail-paket");

    serviceSelect.classList.toggle("d-none", isPackage);
    serviceSelect.disabled = isPackage;
    serviceSelect.required = !isPackage;

    packageSelect.classList.toggle("d-none", !isPackage);
    packageSelect.disabled = !isPackage;
    packageSelect.required = isPackage;

    beratInput.value = "";
    jumlahInput.value = 1;
    beratInput.disabled = true;
    jumlahInput.disabled = true;

    detail.classList.add("d-none");
    detail.textContent = "";

    row.querySelector(".tipe-display").textContent = "-";
    row.querySelector(".harga-input").value = "";
    row.querySelector(".harga-display").value = "Rp 0";

    row.querySelector(".subtotal-input").value = 0;
    row.querySelector(".subtotal-display").value = "Rp 0";

    serviceSelect.value = "";
    packageSelect.value = "";

    updateTotal();
}

function pilihanBerubah(select) {
    const row = select.closest("tr");
    const isPackage = select.classList.contains("pilihan-paket");
    const opt = select.options[select.selectedIndex];

    const beratInput = row.querySelector(".berat-input");
    const jumlahInput = row.querySelector(".jumlah-input");
    const detail = row.querySelector(".detail-paket");

    if (!opt || !opt.value) {
        beratInput.disabled = true;
        jumlahInput.disabled = true;
        row.querySelector(".tipe-display").textContent = "-";
        row.querySelector(".harga-input").value = "";
        row.querySelector(".harga-display").value = "Rp 0";
        row.querySelector(".subtotal-input").value = 0;
        row.querySelector(".subtotal-display").value = "Rp 0";
        detail.classList.add("d-none");
        updateTotal();
        return;
    }

    if (isPackage) {
        const beratPaket = Number(opt.dataset.berat);
        const hargaPaket = Number(opt.dataset.harga);

        row.querySelector(".tipe-display").textContent = "Paket";
        row.querySelector(".harga-input").value = hargaPaket;
        row.querySelector(".harga-display").value = formatRupiah(hargaPaket);

        beratInput.disabled = false;
        beratInput.min = 0.5;
        beratInput.step = 0.5;
        beratInput.value = beratPaket;

        jumlahInput.disabled = true;
        jumlahInput.value = 1;

        detail.textContent =
            `Layanan: ${opt.dataset.serviceName} | Batas paket: ${beratPaket} kg | Tarif tambahan: ${formatRupiah(Number(opt.dataset.tarif))}/kg`;

        detail.classList.remove("d-none");
    } else {
        const tipe = opt.dataset.tipe;
        const harga = Number(opt.dataset.harga);

        row.querySelector(".tipe-display").textContent =
            tipe.charAt(0).toUpperCase() + tipe.slice(1);

        row.querySelector(".harga-input").value = harga;
        row.querySelector(".harga-display").value = formatRupiah(harga);

        if (tipe === "kiloan") {
            beratInput.disabled = false;
            beratInput.min = 0.5;
            beratInput.step = 0.5;
            beratInput.value = beratInput.value || "";
            jumlahInput.disabled = true;
            jumlahInput.value = 1;
        } else {
            beratInput.disabled = true;
            beratInput.value = "";
            jumlahInput.disabled = false;
            jumlahInput.value = 1;
        }
    }

    hitungSubtotal(beratInput);
}

function hitungSubtotal(el) {
    const row = el.closest("tr");
    const itemType = row.querySelector(".item-type").value;

    const berat = Number(row.querySelector(".berat-input").value) || 0;
    const jumlah = Number(row.querySelector(".jumlah-input").value) || 1;

    let harga = 0;
    let subtotal = 0;

    if (itemType === "paket") {
        const opt = row.querySelector(".pilihan-paket").selectedOptions[0];

        if (opt && opt.value) {
            const beratPaket = Number(opt.dataset.berat);
            const hargaPaket = Number(opt.dataset.harga);
            const tarifTambahan = Number(opt.dataset.tarif);

            const beratTambahan = Math.max(0, berat - beratPaket);
            const biayaTambahan = beratTambahan * tarifTambahan;

            harga = hargaPaket;
            subtotal = hargaPaket + biayaTambahan;
        }
    } else {
        const opt = row.querySelector(".pilihan-item").selectedOptions[0];

        if (opt && opt.value) {
            harga = Number(opt.dataset.harga);

            if (opt.dataset.tipe === "kiloan") {
                subtotal = harga * berat;
            } else {
                subtotal = harga * jumlah;
            }
        }
    }

    row.querySelector(".harga-input").value = harga;
    row.querySelector(".harga-display").value = formatRupiah(harga);

    row.querySelector(".subtotal-input").value = Math.round(subtotal);
    row.querySelector(".subtotal-display").value = formatRupiah(subtotal);

    updateTotal();
}

function hapusItem(btn) {
    btn.closest("tr").remove();
    updateTotal();
}

function updateTotal() {
    let total = 0;

    document.querySelectorAll(".subtotal-input").forEach(input => {
        total += Number(input.value) || 0;
    });

    document.getElementById("total-display").textContent = formatRupiah(total);

    let totalInput = document.querySelector("input[name='total_harga']");

    if (!totalInput) {
        totalInput = document.createElement("input");
        totalInput.type = "hidden";
        totalInput.name = "total_harga";
        document.getElementById("order-form").appendChild(totalInput);
    }

    totalInput.value = Math.round(total);
}

tambahItem();
</script>
@endpush
