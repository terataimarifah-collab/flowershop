let keranjang = [];

fetch("produk.php")
  .then(r => r.json())
  .then(data => renderProduk(data));

function renderProduk(list) {
  const catalog = document.getElementById("catalog");
  catalog.innerHTML = "";
  list.forEach(p => {
    const card = document.createElement("div");
    card.className = "card";
    card.innerHTML = `
      <img src="${p.gambar}" onerror="this.src='https://via.placeholder.com/160x120/ff4081/ffffff?text=${p.nama}'">
      <h3>${p.nama}</h3>
      <p>${formatRp(p.harga)}</p>
      <button onclick="tambah(${p.id}, '${p.nama}', ${p.harga})">+ Keranjang</button>
    `;
    catalog.appendChild(card);
  });
}

function tambah(id, nama, harga) {
  let item = keranjang.find(x => x.id === id);
  if (item) item.jumlah++; else keranjang.push({id, nama, harga, jumlah: 1});
  updateKeranjang();
}

function updateKeranjang() {
  const div = document.getElementById("keranjang");
  if (keranjang.length === 0) { div.innerHTML = ""; return; }
  let html = "<h4>Keranjang</h4><ul>";
  let total = 0;
  keranjang.forEach(i => {
    html += `<li><span>${i.nama} x${i.jumlah}</span><span>${formatRp(i.harga * i.jumlah)}</span></li>`;
    total += i.harga * i.jumlah;
  });
  html += `</ul><div style="text-align:right;font-weight:bold">Total: ${formatRp(total)}</div>`;
  html += `<input id="nama" placeholder="Nama Anda"><input id="telp" placeholder="No. Telp"><textarea id="alamat" placeholder="Alamat kirim" rows="2"></textarea><button onclick="checkout()">Kirim Pesanan</button>`;
  div.innerHTML = html;
}

function checkout() {
  const nama   = document.getElementById("nama").value.trim();
  const telp   = document.getElementById("telp").value.trim();
  const alamat = document.getElementById("alamat").value.trim();
  if (!nama || !telp || !alamat) return alert("Lengkapi data pemesan!");
  fetch("pesan.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify({nama, telp, alamat, items: keranjang.map(i => ({id: i.id, jumlah: i.jumlah}))})
  })
  .then(r => r.json())
  .then(res => {
    if (res.status === "ok") {
      alert("Pesanan berhasil! ID = " + res.id_pesanan);
      keranjang = []; updateKeranjang();
    } else {
      alert("Gagal: " + res.msg);
    }
  });
}

function formatRp(angka) {
  return "Rp " + angka.toLocaleString("id-ID");
}