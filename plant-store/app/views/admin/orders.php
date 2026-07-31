<?php
/**
 * Admin View: Kelola Pesanan Masuk
 * Menampilkan tabel semua pesanan dengan aksi konfirmasi bayar, proses kirim, input resi, selesai, dan batal
 */
?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Kelola Pesanan Masuk</h1>
            <p class="text-muted small mb-0">Konfirmasi pembayaran, proses pesanan, dan input nomor resi pengiriman</p>
        </div>
        <div>
            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill me-2">
                <i class="fa-solid fa-clock me-1"></i> Menunggu: <?= count(array_filter($data['orders'], fn($o) => $o['payment_status'] === 'pending' && $o['order_status'] === 'pending')) ?>
            </span>
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                <i class="fa-solid fa-check-circle me-1"></i> Dibayar: <?= count(array_filter($data['orders'], fn($o) => $o['payment_status'] === 'paid')) ?>
            </span>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php Flasher::flash(); ?>

    <!-- Filter Status -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body px-4 py-3">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="fw-semibold me-2 small">Filter Status:</span>
                <a href="<?= BASEURL ?>/admin/orders" class="btn btn-sm rounded-pill <?= !isset($_GET['status']) || $_GET['status'] === '' ? 'btn-success' : 'btn-outline-secondary' ?>">
                    <i class="fa-solid fa-list me-1"></i> Semua
                </a>
                <a href="<?= BASEURL ?>/admin/orders?status=pending" class="btn btn-sm rounded-pill <?= isset($_GET['status']) && $_GET['status'] === 'pending' ? 'btn-warning' : 'btn-outline-warning' ?>">
                    <i class="fa-solid fa-clock me-1"></i> Menunggu
                </a>
                <a href="<?= BASEURL ?>/admin/orders?status=paid" class="btn btn-sm rounded-pill <?= isset($_GET['status']) && $_GET['status'] === 'paid' ? 'btn-success' : 'btn-outline-success' ?>">
                    <i class="fa-solid fa-check me-1"></i> Dibayar
                </a>
                <a href="<?= BASEURL ?>/admin/orders?status=processing" class="btn btn-sm rounded-pill <?= isset($_GET['status']) && $_GET['status'] === 'processing' ? 'btn-info' : 'btn-outline-info' ?>">
                    <i class="fa-solid fa-box me-1"></i> Diproses
                </a>
                <a href="<?= BASEURL ?>/admin/orders?status=shipped" class="btn btn-sm rounded-pill <?= isset($_GET['status']) && $_GET['status'] === 'shipped' ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="fa-solid fa-truck me-1"></i> Dikirim
                </a>
                <a href="<?= BASEURL ?>/admin/orders?status=completed" class="btn btn-sm rounded-pill <?= isset($_GET['status']) && $_GET['status'] === 'completed' ? 'btn-secondary' : 'btn-outline-secondary' ?>">
                    <i class="fa-solid fa-check-double me-1"></i> Selesai
                </a>
                <a href="<?= BASEURL ?>/admin/orders?status=cancelled" class="btn btn-sm rounded-pill <?= isset($_GET['status']) && $_GET['status'] === 'cancelled' ? 'btn-danger' : 'btn-outline-danger' ?>">
                    <i class="fa-solid fa-xmark me-1"></i> Dibatalkan
                </a>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 ps-4" style="width: 50px;">No</th>
                            <th class="py-3">Kode Pesanan</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">Total</th>
                            <th class="py-3 text-center">Metode Bayar</th>
                            <th class="py-3 text-center">Status Bayar</th>
                            <th class="py-3 text-center">Status Pesanan</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3 text-end pe-4" style="width: 280px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Filter by status if GET param exists
                        $filterStatus = $_GET['status'] ?? '';
                        $filteredOrders = $data['orders'];
                        if (!empty($filterStatus)) {
                            $filteredOrders = array_filter($data['orders'], function($o) use ($filterStatus) {
                                return $o['order_status'] === $filterStatus || $o['payment_status'] === $filterStatus;
                            });
                        }
                        ?>
                        <?php if (empty($filteredOrders)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-truck fa-3x mb-3 d-block text-secondary opacity-50"></i>
                                <p class="mb-0">Tidak ada pesanan.</p>
                                <?php if (!empty($filterStatus)): ?>
                                <a href="<?= BASEURL ?>/admin/orders" class="btn btn-success btn-sm mt-2 rounded-pill">
                                    <i class="fa-solid fa-times me-1"></i> Reset Filter
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php $no = 1; ?>
                            <?php foreach ($filteredOrders as $order): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $no++ ?></td>
                                <td>
                                    <span class="fw-semibold text-dark small"><?= $order['order_code'] ?></span>
                                    <?php if (!empty($order['tracking_number'])): ?>
                                    <br><small class="text-muted">Resi: <?= $order['tracking_number'] ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small"><?= $order['recipient_name'] ?></div>
                                    <small class="text-muted"><?= $order['recipient_phone'] ?></small>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">Rp <?= number_format($order['total_payment'], 0, ',', '.') ?></span>
                                    <?php if ($order['discount_amount'] > 0): ?>
                                    <br><small class="text-danger">Diskon: Rp <?= number_format($order['discount_amount'], 0, ',', '.') ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-dark bg-opacity-10 text-dark px-3 py-2 rounded-pill">
                                        <?= $order['payment_method'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($order['payment_status'] === 'paid'): ?>
                                    <span class="badge bg-success px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-check-circle me-1"></i> Lunas
                                    </span>
                                    <?php elseif ($order['payment_status'] === 'failed'): ?>
                                    <span class="badge bg-danger px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-times-circle me-1"></i> Gagal
                                    </span>
                                    <?php else: ?>
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-clock me-1"></i> Menunggu
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                    $statusLabels = [
                                        'pending' => ['bg-warning text-dark', 'clock', 'Menunggu'],
                                        'processing' => ['bg-info', 'box', 'Diproses'],
                                        'shipped' => ['bg-primary', 'truck', 'Dikirim'],
                                        'completed' => ['bg-secondary', 'check-double', 'Selesai'],
                                        'cancelled' => ['bg-danger', 'xmark', 'Dibatalkan']
                                    ];
                                    $label = $statusLabels[$order['order_status']] ?? ['bg-secondary', 'question', 'Unknown'];
                                    ?>
                                    <span class="badge <?= $label[0] ?> px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-<?= $label[1] ?> me-1"></i> <?= $label[2] ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></small>
                                </td>
                                <td class="text-end pe-4">
                                    <!-- Tombol Lihat Detail -->
                                    <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-2 me-1 mb-1"
                                            data-bs-toggle="modal" data-bs-target="#detailModal<?= $order['id'] ?>"
                                            title="Lihat Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                    <?php if ($order['payment_status'] === 'pending' && $order['order_status'] === 'pending'): ?>
                                    <!-- Konfirmasi Pembayaran -->
                                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3 me-1 mb-1"
                                            onclick="confirmPayment(<?= $order['id'] ?>, '<?= $order['order_code'] ?>')">
                                        <i class="fa-solid fa-check-circle me-1"></i> Konfirmasi Bayar
                                    </button>
                                    <?php endif; ?>

                                    <?php if ($order['payment_status'] === 'paid' && $order['order_status'] === 'pending'): ?>
                                    <!-- Proses Pesanan -->
                                    <button type="button" class="btn btn-sm btn-info rounded-pill px-3 me-1 mb-1 text-white"
                                            onclick="processOrder(<?= $order['id'] ?>, '<?= $order['order_code'] ?>')">
                                        <i class="fa-solid fa-box me-1"></i> Proses
                                    </button>
                                    <?php endif; ?>

                                    <?php if ($order['order_status'] === 'processing'): ?>
                                    <!-- Kirim + Input Resi -->
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 me-1 mb-1"
                                            onclick="shipOrder(<?= $order['id'] ?>, '<?= $order['order_code'] ?>')">
                                        <i class="fa-solid fa-truck me-1"></i> Kirim
                                    </button>
                                    <?php endif; ?>

                                    <?php if ($order['order_status'] === 'shipped'): ?>
                                    <!-- Tandai Selesai -->
                                    <form action="<?= BASEURL ?>/admin/update_order" method="POST" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <input type="hidden" name="payment_status" value="<?= $order['payment_status'] ?>">
                                        <input type="hidden" name="order_status" value="completed">
                                        <input type="hidden" name="tracking_number" value="<?= $order['tracking_number'] ?? '' ?>">
                                        <button type="submit" class="btn btn-sm btn-secondary rounded-pill px-3 me-1 mb-1"
                                                onclick="return confirm('Tandai pesanan <?= $order['order_code'] ?> sebagai selesai?')">
                                            <i class="fa-solid fa-check-double me-1"></i> Selesai
                                        </button>
                                    </form>
                                    <?php endif; ?>

                                    <?php if ($order['order_status'] !== 'completed' && $order['order_status'] !== 'cancelled'): ?>
                                    <!-- Batalkan Pesanan -->
                                    <form action="<?= BASEURL ?>/admin/update_order" method="POST" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <input type="hidden" name="payment_status" value="<?= $order['payment_status'] === 'paid' ? 'paid' : 'failed' ?>">
                                        <input type="hidden" name="order_status" value="cancelled">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 mb-1"
                                                onclick="return confirm('Yakin ingin membatalkan pesanan <?= $order['order_code'] ?>?')"
                                                title="Batalkan Pesanan">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="<?= BASEURL ?>/admin" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>
</div>

<!-- Detail Modals untuk setiap pesanan -->
<?php foreach ($filteredOrders as $order): ?>
<div class="modal fade" id="detailModal<?= $order['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold">Detail Pesanan #<?= $order['order_code'] ?></h5>
                    <p class="text-muted small mb-0">Informasi lengkap pesanan dan item yang dibeli</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4">
                <div class="row g-4">
                    <!-- Informasi Pesanan -->
                    <div class="col-md-6">
                        <div class="card border-0 bg-light rounded-4">
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-receipt me-2 text-success"></i> Informasi Pesanan</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted small">Kode</td>
                                        <td class="fw-semibold small"><?= $order['order_code'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small">Tanggal</td>
                                        <td class="small"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small">Status Bayar</td>
                                        <td>
                                            <?php if ($order['payment_status'] === 'paid'): ?>
                                            <span class="badge bg-success">Lunas</span>
                                            <?php elseif ($order['payment_status'] === 'failed'): ?>
                                            <span class="badge bg-danger">Gagal</span>
                                            <?php else: ?>
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small">Status Pesanan</td>
                                        <td><span class="badge <?= $label[0] ?>"><?= $label[2] ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small">Metode Bayar</td>
                                        <td class="small"><?= $order['payment_method'] ?></td>
                                    </tr>
                                    <?php if (!empty($order['tracking_number'])): ?>
                                    <tr>
                                        <td class="text-muted small">No. Resi</td>
                                        <td class="fw-semibold small"><?= $order['tracking_number'] ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pelanggan & Pengiriman -->
                    <div class="col-md-6">
                        <div class="card border-0 bg-light rounded-4">
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-user me-2 text-success"></i> Informasi Pelanggan</h6>
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted small">Nama</td>
                                        <td class="fw-semibold small"><?= $order['recipient_name'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small">Telepon</td>
                                        <td class="small"><?= $order['recipient_phone'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small">Kota</td>
                                        <td class="small"><?= $order['shipping_city'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small">Kurir</td>
                                        <td class="small"><?= $order['courier'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small">Alamat</td>
                                        <td class="small"><?= $order['shipping_address'] ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Item Pesanan -->
                    <div class="col-12">
                        <div class="card border-0 bg-light rounded-4">
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-seedling me-2 text-success"></i> Item Pesanan</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th class="small">Produk</th>
                                                <th class="small text-center">Qty</th>
                                                <th class="small text-end">Harga</th>
                                                <th class="small text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $items = $order['items'] ?? [];
                                            $totalItems = 0;
                                            ?>
                                            <?php foreach ($items as $item): ?>
                                            <?php $totalItems += $item['total_price']; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if (!empty($item['image_url'])): ?>
                                                        <img src="<?= $item['image_url'] ?>" alt="" 
                                                             style="width: 40px; height: 40px; object-fit: cover;" 
                                                             class="rounded-2 border">
                                                        <?php endif; ?>
                                                        <span class="small fw-semibold"><?= $item['name'] ?></span>
                                                    </div>
                                                </td>
                                                <td class="text-center small"><?= $item['quantity'] ?></td>
                                                <td class="text-end small">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                                <td class="text-end small fw-semibold">Rp <?= number_format($item['total_price'], 0, ',', '.') ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-end small text-muted">Subtotal</td>
                                                <td class="text-end small">Rp <?= number_format($order['subtotal'], 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end small text-muted">Ongkos Kirim (<?= $order['courier'] ?>)</td>
                                                <td class="text-end small">Rp <?= number_format($order['shipping_cost'], 0, ',', '.') ?></td>
                                            </tr>
                                            <?php if ($order['discount_amount'] > 0): ?>
                                            <tr>
                                                <td colspan="3" class="text-end small text-danger">Diskon Voucher</td>
                                                <td class="text-end small text-danger">-Rp <?= number_format($order['discount_amount'], 0, ',', '.') ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Total Pembayaran</td>
                                                <td class="text-end fw-bold text-success">Rp <?= number_format($order['total_payment'], 0, ',', '.') ?></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Konfirmasi Pembayaran -->
<div class="modal fade" id="confirmPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-check-circle text-success me-2"></i>Konfirmasi Pembayaran</h5>
                    <p class="text-muted small mb-0">Konfirmasi bahwa pembayaran sudah diterima</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASEURL ?>/admin/update_order" method="POST">
                <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">
                <input type="hidden" name="order_id" id="confirmOrderId" value="0">
                <input type="hidden" name="payment_status" value="paid">
                <input type="hidden" name="order_status" value="processing">
                <input type="hidden" name="tracking_number" value="">
                <div class="modal-body px-4">
                    <div class="alert alert-success bg-success bg-opacity-10 border-0 rounded-4">
                        <i class="fa-solid fa-info-circle me-2"></i>
                        Dengan mengkonfirmasi, status pembayaran akan menjadi <strong>Lunas</strong> dan pesanan otomatis masuk ke proses pengiriman.
                    </div>
                    <p class="mb-0">Konfirmasi pembayaran untuk pesanan: <strong id="confirmOrderCode"></strong></p>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        <i class="fa-solid fa-check-circle me-2"></i>Ya, Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Proses Pesanan -->
<div class="modal fade" id="processOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-box text-info me-2"></i>Proses Pesanan</h5>
                    <p class="text-muted small mb-0">Mulai memproses pesanan untuk dikirim</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASEURL ?>/admin/update_order" method="POST">
                <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">
                <input type="hidden" name="order_id" id="processOrderId" value="0">
                <input type="hidden" name="payment_status" value="paid">
                <input type="hidden" name="order_status" value="processing">
                <input type="hidden" name="tracking_number" value="">
                <div class="modal-body px-4">
                    <div class="alert alert-info bg-info bg-opacity-10 border-0 rounded-4">
                        <i class="fa-solid fa-info-circle me-2"></i>
                        Pesanan akan masuk status <strong>Diproses</strong>. Siapkan barang untuk dikirim.
                    </div>
                    <p class="mb-0">Proses pesanan: <strong id="processOrderCode"></strong></p>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info rounded-pill px-4 text-white">
                        <i class="fa-solid fa-box me-2"></i>Ya, Proses
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Kirim + Input Resi -->
<div class="modal fade" id="shipOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-truck text-primary me-2"></i>Kirim Pesanan</h5>
                    <p class="text-muted small mb-0">Masukkan nomor resi pengiriman</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASEURL ?>/admin/update_order" method="POST">
                <input type="hidden" name="csrf_token" value="<?= CSRF_TOKEN ?>">
                <input type="hidden" name="order_id" id="shipOrderId" value="0">
                <input type="hidden" name="payment_status" value="paid">
                <input type="hidden" name="order_status" value="shipped">
                <div class="modal-body px-4">
                    <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4">
                        <i class="fa-solid fa-info-circle me-2"></i>
                        Masukkan nomor resi dari kurir untuk pesanan ini.
                    </div>
                    <p class="mb-2">Kirim pesanan: <strong id="shipOrderCode"></strong></p>
                    <div class="mb-3">
                        <label for="tracking_number" class="form-label fw-semibold">Nomor Resi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg rounded-3" id="tracking_number" 
                               name="tracking_number" placeholder="Contoh: REG-1234567890" required>
                        <small class="text-muted">Nomor resi dari JNE, J&T, SiCepat, dll.</small>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fa-solid fa-truck me-2"></i>Simpan & Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Konfirmasi Pembayaran
function confirmPayment(orderId, orderCode) {
    document.getElementById('confirmOrderId').value = orderId;
    document.getElementById('confirmOrderCode').textContent = orderCode;
    const modal = new bootstrap.Modal(document.getElementById('confirmPaymentModal'));
    modal.show();
}

// Proses Pesanan
function processOrder(orderId, orderCode) {
    document.getElementById('processOrderId').value = orderId;
    document.getElementById('processOrderCode').textContent = orderCode;
    const modal = new bootstrap.Modal(document.getElementById('processOrderModal'));
    modal.show();
}

// Kirim Pesanan + Input Resi
function shipOrder(orderId, orderCode) {
    document.getElementById('shipOrderId').value = orderId;
    document.getElementById('shipOrderCode').textContent = orderCode;
    document.getElementById('tracking_number').value = '';
    const modal = new bootstrap.Modal(document.getElementById('shipOrderModal'));
    modal.show();
}
</script>

