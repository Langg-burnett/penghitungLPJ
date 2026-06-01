// Fungsi untuk menampilkan toast notifikasi
function showToast(message) {
    const toast = document.getElementById("toast");
    if (toast) {
        toast.innerHTML = message;
        toast.className = "show";
        setTimeout(function(){ 
            toast.className = toast.className.replace("show", ""); 
        }, 3000);
    }
}

// Fungsi untuk memuat riwayat dari localStorage (digunakan di riwayat.html)
function loadHistory() {
    const historyContainer = document.getElementById('historyContainer');
    const clearBtn = document.getElementById('clearHistoryBtn');
    
    if (!historyContainer) return;

    let history = [];
    try {
        history = JSON.parse(localStorage.getItem('lpjHistory')) || [];
    } catch(e) {
        console.error('Gagal membaca riwayat:', e);
    }

    if (history.length === 0) {
        historyContainer.innerHTML = `
            <div class="empty-state">
                <i class="fa-solid fa-inbox"></i>
                <h3>Belum Ada Riwayat</h3>
                <p>Riwayat perhitungan penilaian LPJ akan muncul di sini.</p>
            </div>
        `;
        if (clearBtn) clearBtn.style.display = 'none';
        return;
    }

    if (clearBtn) clearBtn.style.display = 'inline-block';
    
    let html = '';
    history.forEach((item, index) => {
        const predikatClass = item.predikatClass || getPredikatClassFallback(item.predikat);
        
        html += `
            <div class="history-item">
                <div class="history-info">
                    <h4>${escapeHtml(item.nama)}</h4>
                    <p><i class="fa-solid fa-file-signature" style="color:var(--accent-red)"></i> ${escapeHtml(item.proker)}</p>
                    <div style="margin-top: 10px;">
                        <span class="predikat ${predikatClass}" style="font-size: 0.8rem; padding: 0.3rem 1rem;">
                            ${item.predikat}
                        </span>
                    </div>
                </div>
                <div class="history-score">
                    <div class="score">${item.total}</div>
                    <div class="date"><i class="fa-regular fa-clock"></i> ${item.tanggal}</div>
                    <button class="btn-danger" style="margin-top: 10px; padding: 4px 8px; font-size: 0.8rem;" onclick="deleteHistoryItem(${index})">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
        `;
    });

    historyContainer.innerHTML = html;
}

// Fungsi fallback untuk predikat class jika tidak tersimpan
function getPredikatClassFallback(predikat) {
    if (predikat === "SANGAT BAIK") return "sangat-baik";
    if (predikat === "BAIK") return "baik";
    if (predikat === "CUKUP") return "cukup";
    if (predikat === "BURUK") return "buruk";
    if (predikat === "SANGAT BURUK") return "sangat-buruk";
    return "";
}

// Fungsi untuk menghapus semua riwayat
function clearHistory() {
    localStorage.removeItem('lpjHistory');
    loadHistory();
    showToast('<i class="fa-solid fa-trash-can"></i> Seluruh riwayat berhasil dihapus');
}

// Fungsi untuk menghapus satu item riwayat
function deleteHistoryItem(index) {
    let history = JSON.parse(localStorage.getItem('lpjHistory')) || [];
    history.splice(index, 1);
    localStorage.setItem('lpjHistory', JSON.stringify(history));
    loadHistory();
    showToast('<i class="fa-solid fa-trash"></i> Riwayat berhasil dihapus');
}

// Fungsi untuk mencegah XSS injection saat menampilkan data
function escapeHtml(unsafe) {
    return unsafe
         .replace(/&/g, "&amp;")
         .replace(/</g, "&lt;")
         .replace(/>/g, "&gt;")
         .replace(/"/g, "&quot;")
         .replace(/'/g, "&#039;");
}
