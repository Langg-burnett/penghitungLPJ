<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penilaian LPJ</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo-container">
            <i class="fa-solid fa-feather-pointed logo-icon"></i>
            <span class="logo-text">LPJ Assessor</span>
        </div>
        <div class="nav-links">
            <a href="index.html"><i class="fa-solid fa-calculator"></i> Hitung</a>
            <a href="riwayat.html"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
        </div>
    </nav>

    <main class="container">
        <div class="card form-card">
            <?php
            if (isset($_POST['proses'])) {
                $nama = $_POST['nama'];
                $proker = $_POST['proker'];
                
                $nilai_pimsid_a = $_POST['nilai_pimsid_a'];
                $nilai_pimsid_b = $_POST['nilai_pimsid_b'];
                
                $nilai_peninjau_ormawa_a = $_POST['nilai_peninjau_ormawa_a'];
                $nilai_peninjau_ormawa_b = $_POST['nilai_peninjau_ormawa_b'];
                
                $nilai_peninjau_institusi_a = $_POST['nilai_peninjau_institusi_a'];
                $nilai_peninjau_institusi_b = $_POST['nilai_peninjau_institusi_b'];

                // Rumus Perhitungan Asli (Tidak diubah)
                $nilaipimsid = $nilai_pimsid_a + $nilai_pimsid_b;
                $nilaipimsid2 = $nilaipimsid / 14;
                $nilaitampilpimsid = $nilaipimsid2 * 4.44;

                $nilaipeninjauormawa = $nilai_peninjau_ormawa_a + $nilai_peninjau_ormawa_b;
                $nilaipeninjauormawa2 = $nilaipeninjauormawa / 14;
                $nilaitampilpeninjauormawa = $nilaipeninjauormawa2 * 4.44;

                $nilaipeninjauinstitusi = $nilai_peninjau_institusi_a + $nilai_peninjau_institusi_b;
                $nilaipeninjauinstitusi2 = $nilaipeninjauinstitusi / 14;
                $nilaitampilpeninjauinstitusi = $nilaipeninjauinstitusi2 * 4.44;

                $total = ($nilaitampilpimsid + $nilaitampilpeninjauormawa + $nilaitampilpeninjauinstitusi) / 3;

                // Menentukan predikat (Logika Asli)
                $predikat = "-";
                $predikat_class = "";
                
                if ($total > 80) {
                    $predikat = "SANGAT BAIK";
                    $predikat_class = "sangat-baik";
                } elseif ($total >= 61) {
                    $predikat = "BAIK";
                    $predikat_class = "baik";
                } elseif ($total >= 41) {
                    $predikat = "CUKUP";
                    $predikat_class = "cukup";
                } elseif ($total >= 21) {
                    $predikat = "BURUK";
                    $predikat_class = "buruk";
                } elseif ($total >= 12) {
                    $predikat = "SANGAT BURUK";
                    $predikat_class = "sangat-buruk";
                }
            ?>
                
            <div class="result-header">
                <h2><i class="fa-solid fa-square-poll-vertical"></i> Hasil Evaluasi</h2>
            </div>

            <div class="result-info">
                <div class="info-item">
                    <div class="info-label">Ormawa / UKM</div>
                    <div class="info-value"><?php echo htmlspecialchars($nama); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Program Kerja</div>
                    <div class="info-value"><?php echo htmlspecialchars($proker); ?></div>
                </div>
            </div>

            <div class="final-result-card">
                <div class="final-score-label">NILAI AKHIR SIDANG</div>
                <div class="final-score"><?php echo number_format($total, 2); ?></div>
                <div class="predikat <?php echo $predikat_class; ?>">
                    <?php echo $predikat; ?>
                </div>
            </div>

            <div class="score-grid">
                <div class="score-card">
                    <h4><i class="fa-solid fa-gavel"></i> Pimpinan Sidang</h4>
                    <div class="score-detail"><span>Penilai A:</span> <span><?php echo $nilai_pimsid_a; ?></span></div>
                    <div class="score-detail"><span>Penilai B:</span> <span><?php echo $nilai_pimsid_b; ?></span></div>
                    <div class="score-final"><?php echo number_format($nilaitampilpimsid, 2); ?></div>
                </div>

                <div class="score-card">
                    <h4><i class="fa-solid fa-users-viewfinder"></i> Peninjau Ormawa</h4>
                    <div class="score-detail"><span>Penilai A:</span> <span><?php echo $nilai_peninjau_ormawa_a; ?></span></div>
                    <div class="score-detail"><span>Penilai B:</span> <span><?php echo $nilai_peninjau_ormawa_b; ?></span></div>
                    <div class="score-final"><?php echo number_format($nilaitampilpeninjauormawa, 2); ?></div>
                </div>

                <div class="score-card">
                    <h4><i class="fa-solid fa-building-columns"></i> Peninjau Institusi</h4>
                    <div class="score-detail"><span>Penilai A:</span> <span><?php echo $nilai_peninjau_institusi_a; ?></span></div>
                    <div class="score-detail"><span>Penilai B:</span> <span><?php echo $nilai_peninjau_institusi_b; ?></span></div>
                    <div class="score-final"><?php echo number_format($nilaitampilpeninjauinstitusi, 2); ?></div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="index.html" class="btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Hitung Ulang
                </a>
                <a href="riwayat.html" class="btn-primary" style="width: auto;">
                    <i class="fa-solid fa-clock-rotate-left"></i> Lihat Riwayat
                </a>
            </div>

            <script>
                // Menyimpan ke LocalStorage secara otomatis
                window.onload = function() {
                    try {
                        const historyItem = {
                            id: Date.now(),
                            tanggal: new Date().toLocaleString('id-ID', { 
                                year: 'numeric', month: 'short', day: 'numeric', 
                                hour: '2-digit', minute: '2-digit' 
                            }),
                            nama: "<?php echo addslashes($nama); ?>",
                            proker: "<?php echo addslashes($proker); ?>",
                            total: "<?php echo number_format($total, 2); ?>",
                            predikat: "<?php echo $predikat; ?>",
                            predikatClass: "<?php echo $predikat_class; ?>"
                        };
                        
                        let history = JSON.parse(localStorage.getItem('lpjHistory')) || [];
                        history.unshift(historyItem); // Add to beginning
                        localStorage.setItem('lpjHistory', JSON.stringify(history));
                        
                        if (typeof showToast === 'function') {
                            showToast('<i class="fa-solid fa-check-circle"></i> Hasil perhitungan berhasil disimpan!');
                        }
                    } catch(e) {
                        console.error('Failed to save history', e);
                    }
                };
            </script>
            <?php
            } else {
                echo "<div class='empty-state'>";
                echo "<i class='fa-solid fa-triangle-exclamation'></i>";
                echo "<h3>Akses Tidak Valid</h3>";
                echo "<p>Silakan lakukan perhitungan dari halaman utama.</p>";
                echo "<a href='index.html' class='btn-primary' style='margin-top:20px; display:inline-block; width:auto;'><i class='fa-solid fa-arrow-left'></i> Kembali</a>";
                echo "</div>";
            }
            ?>
        </div>
    </main>
    
    <div id="toast">Notifikasi</div>

    <script src="assets/js/script.js"></script>
</body>
</html>