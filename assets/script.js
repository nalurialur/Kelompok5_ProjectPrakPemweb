// buka dan tutup popup (modal)
function bukaModal(id) {
    document.getElementById(id).style.display = 'flex';
}

function tutupModal(id) {
    document.getElementById(id).style.display = 'none';
}

// tampilkan review di halaman kanan
// el = poster yang diklik, datanya diambil dari atribut data-...
function tampilReview(el) {
    let id = el.dataset.id;
    let jid = el.dataset.jid;
    let judul = el.dataset.judul;
    let poster = el.dataset.poster;
    let rating = parseInt(el.dataset.rating);
    let ulasan = el.dataset.ulasan;

    // bikin bintang
    let bintang = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= rating) {
            bintang += '★';
        } else {
            bintang += '☆';
        }
    }

    let box = document.getElementById('reviewBox');
    box.innerHTML = '';

    // kerangka tampilan
    box.innerHTML = `
        <div style="display:flex; gap:14px; margin-bottom:12px;">
            <img id="rvPoster" style="width:90px; height:125px; object-fit:cover; border:3px solid #fff; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
            <div>
                <h2 class="serif" id="rvJudul" style="font-size:21px;"></h2>
                <div style="color:#C89D54; font-size:18px;" id="rvBintang"></div>
                <div style="margin-top:8px; font-size:12px;">
                    <a id="rvEdit" style="color:#6B1D2F; margin-right:10px;">[Edit]</a>
                    <a id="rvHapus" onclick="return confirm('Hapus review ini?')" style="color:#A93226;">[Hapus]</a>
                </div>
            </div>
        </div>
        <p class="handwriting" id="rvUlasan" style="margin:0;"></p>
    `;

    // isi datanya (pakai textContent biar aman dari kode HTML)
    document.getElementById('rvPoster').src = poster;
    document.getElementById('rvJudul').textContent = judul;
    document.getElementById('rvBintang').textContent = bintang;
    document.getElementById('rvUlasan').textContent = '"' + ulasan + '"';
    document.getElementById('rvEdit').href = 'edit.php?id=' + id;
    document.getElementById('rvHapus').href = 'logic/reviewAction.php?del=' + id + '&jid=' + jid;
}
