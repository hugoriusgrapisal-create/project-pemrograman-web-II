<?= $this->extend('super/layout/master') ?>

<?= $this->section('content') ?>

<div class="page-header-modern">
    <div>
        <h1 class="page-title">Bantuan & Dokumentasi</h1>
        <p class="page-subtitle">Panduan penggunaan panel super admin</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card-premium">
            <div class="card-premium-header">
                <h5 class="card-premium-title"><i class="bi bi-book text-primary"></i> Panduan Cepat</h5>
            </div>
            <div class="card-premium-body">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item" style="border:none; border-bottom:1px solid #f1f5f9;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <i class="bi bi-shop text-primary me-2"></i> Cara Menambah Toko Baru
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="font-size:0.88rem;">
                                <ol>
                                    <li>Buka menu <strong>Kelola Toko</strong></li>
                                    <li>Klik tombol <strong>Tambah Toko</strong></li>
                                    <li>Isi data toko (nama, alamat, telepon)</li>
                                    <li>Isi data akun admin (nama, username, password)</li>
                                    <li>Klik <strong>Simpan</strong></li>
                                    <li>Berikan kredensial yang muncul ke pemilik toko</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item" style="border:none; border-bottom:1px solid #f1f5f9;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="bi bi-people text-success me-2"></i> Cara Mengelola User
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="font-size:0.88rem;">
                                <p>Setiap toko punya akun admin sendiri. Anda bisa:</p>
                                <ul>
                                    <li><strong>Edit</strong> user untuk ubah nama, username, atau reset password</li>
                                    <li><strong>Hapus</strong> user jika tidak diperlukan lagi</li>
                                    <li>Melihat <strong>toko</strong> tempat user bernaung</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item" style="border:none; border-bottom:1px solid #f1f5f9;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="bi bi-activity text-warning me-2"></i> Cara Memantau Transaksi
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="font-size:0.88rem;">
                                <p>Buka menu <strong>Monitoring Global</strong>. Di sana Anda bisa melihat:</p>
                                <ul>
                                    <li>50 transaksi terbaru dari semua toko</li>
                                    <li>Top 20 barang paling laris secara global</li>
                                    <li>Total pendapatan per toko</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item" style="border:none;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <i class="bi bi-shield-lock text-danger me-2"></i> Keamanan
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="font-size:0.88rem;">
                                <p>Semua password di-hash dengan bcrypt. Data antar toko terisolasi — admin toko tidak bisa melihat data toko lain. Super admin bisa akses semua.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-premium mb-3">
            <div class="card-premium-header">
                <h5 class="card-premium-title"><i class="bi bi-envelope text-info"></i> Kontak Support</h5>
            </div>
            <div class="card-premium-body">
                <div class="mb-3">
                    <small class="text-muted d-block">Email</small>
                    <strong>support@kasirapp.id</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">WhatsApp</small>
                    <strong>+62 812-3456-7890</strong>
                </div>
                <div class="mb-0">
                    <small class="text-muted d-block">Jam Operasional</small>
                    <strong>Senin - Jumat, 09:00 - 17:00 WIT</strong>
                </div>
            </div>
        </div>

        <div class="card-premium">
            <div class="card-premium-header">
                <h5 class="card-premium-title"><i class="bi bi-info-circle text-success"></i> Tentang Aplikasi</h5>
            </div>
            <div class="card-premium-body">
                <div class="mb-2"><small class="text-muted">Nama:</small> <strong>Kasir App</strong></div>
                <div class="mb-2"><small class="text-muted">Versi:</small> <strong>v1.0.0</strong></div>
                <div class="mb-2"><small class="text-muted">Framework:</small> <strong>CodeIgniter 4.7.5</strong></div>
                <div><small class="text-muted">PHP:</small> <strong>8.2.12</strong></div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>