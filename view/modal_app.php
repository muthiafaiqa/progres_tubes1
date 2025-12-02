<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 overflow-hidden" style="background: white !important;">
            <div style="height: 200px; overflow: hidden; position: relative;">
                <img id="detailImg" src="" class="w-100" style="object-fit: cover; height: 100%;">
                <div class="position-absolute bottom-0 start-0 p-3 bg-gradient-dark text-white w-100" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                    <h3 class="fw-bold mb-0" id="detailTitle">Nama Kafe</h3>
                    <small><i class="fa-solid fa-location-dot me-1"></i> <span id="detailLoc">Lokasi</span></small>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-7">
                        <h5 class="fw-bold text-primary mb-3">Statistik Nugas ⚡</h5>
                        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                            <div><i class="fa-solid fa-wifi text-primary me-2"></i> <strong>WiFi</strong></div>
                            <span class="badge bg-primary fs-6">45 Mbps 🚀</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                            <div><i class="fa-solid fa-plug text-warning me-2"></i> <strong>Colokan</strong></div>
                            <span class="badge bg-warning text-dark fs-6">Melimpah</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">Review Teman</h5>
                            <button class="btn btn-sm btn-outline-primary" onclick="toggleReviewForm()">
                                <i class="fa-solid fa-pen-to-square"></i> Tulis Review
                            </button>
                        </div>
                        <div id="formReviewContainer" class="bg-light p-3 rounded mb-3 d-none border border-primary">
                            <h6 class="fw-bold mb-3">Bagikan Pengalamanmu</h6>
                            <form id="formSubmitReview">
                                <div class="row mb-2">
                                    <div class="col-6">
                                        <label class="small fw-bold">Rating WiFi</label>
                                        <select class="form-select form-select-sm" required>
                                            <option value="5">⭐⭐⭐⭐⭐</option>
                                            <option value="4">⭐⭐⭐⭐</option>
                                            <option value="3">⭐⭐⭐</option>
                                            <option value="1">⭐</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold">Colokan</label>
                                        <select class="form-select form-select-sm" required>
                                            <option value="Banyak">Banyak ⚡</option>
                                            <option value="Sedikit">Sedikit ⚠️</option>
                                            <option value="Gak Ada">Gak Ada ❌</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <textarea class="form-control form-control-sm" rows="2" placeholder="Ceritain dong..." required></textarea>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="anonimCheck">
                                        <label class="form-check-label small text-muted" for="anonimCheck">Anonim</label>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary px-3">Kirim</button>
                                </div>
                            </form>
                        </div>
                        <div id="reviewList">
                            <div class="d-flex mb-3 border-bottom pb-2">
                                <img src="https://ui-avatars.com/api/?name=User+Anonim&background=random" class="rounded-circle me-3" width="40" height="40">
                                <div>
                                    <h6 class="mb-0 fw-bold">Mahasiswa Misterius 🕵️</h6>
                                    <p class="small text-muted mb-1">2 jam yang lalu</p>
                                    <p class="small mb-0">"Tempatnya enak banget, AC dingin pol bawa jaket ya gais!"</p>
                                    <span class="badge bg-light text-dark border mt-1">WiFi: 5/5</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="bg-light h-100 rounded d-flex align-items-center justify-content-center text-muted" style="min-height: 200px; border: 2px dashed #ccc; overflow: hidden;">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.982260799434!2d107.60833231477264!3d-6.892723095019623!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e65766299b99%3A0x6b772c7300c3260c!2sInstitut%20Teknologi%20Bandung!5e0!3m2!1sid!2sid!4v1677651234567!5m2!1sid!2sid" 
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addSpotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background: white !important;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-plus-circle me-2"></i> Tambah Spot Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formAddSpot" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Nama Tempat</label>
                        <input type="text" id="newSpotName" name="nama_tempat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Alamat</label>
                        <input type="text" id="newSpotLoc" name="alamat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Foto Lokasi 📸</label>
                        <input type="file" id="newSpotImg" name="foto" class="form-control" accept="image/*" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">WiFi</label>
                            <select id="newSpotWifi" name="wifi" class="form-select">
                                <option value="50 Mbps">Cepat 🚀</option>
                                <option value="20 Mbps">Sedang 👍</option>
                                <option value="5 Mbps">Lemot 🐌</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Colokan</label>
                            <select id="newSpotPlug" name="colokan" class="form-select">
                                <option value="Banyak">Banyak ⚡</option>
                                <option value="Sedikit">Sedikit ⚠️</option>
                                <option value="Gak Ada">Gak Ada ❌</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Komentar</label>
                        <textarea id="newSpotDesc" name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-4 form-check bg-light p-2 rounded border">
                        <input type="checkbox" class="form-check-input ms-1" id="addSpotAnonim" name="anonim">
                        <label class="form-check-label small fw-bold text-secondary ms-2" for="addSpotAnonim">Posting Anonim 🕵️</label>
                    </div>
                    <button type="submit" class="btn btn-volt w-100 shadow">Simpan Spot</button>
                </form>
            </div>
        </div>
    </div>
</div>