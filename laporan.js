document.addEventListener("DOMContentLoaded", () => {
  updateDateTime();
  setInterval(updateDateTime, 1000);
});

function updateDateTime() {
  const now = new Date();
  document.getElementById("currentDateTime").textContent =
    now.toLocaleString("id-ID", { dateStyle: "full", timeStyle: "medium" });
}

function generateDailyReport() {
  fetch("get_report.php?type=harian")
    .then(res => res.json())
    .then(showReport)
    .catch(() => alert("Gagal memuat laporan harian"));
}

function generateWeeklyReport() {
  fetch("get_report.php?type=mingguan")
    .then(res => res.json())
    .then(showReport)
    .catch(() => alert("Gagal memuat laporan mingguan"));
}

function showReport(data) {
  const container = document.getElementById("reportContent");
  if (!data.length) {
    container.innerHTML = "<p>Tidak ada data absensi ditemukan.</p>";
    return;
  }

  let html = `
    <table>
      <tr>
        <th>Nama</th>
        <th>Status</th>
        <th>Keterangan</th>
        <th>Waktu</th>
      </tr>
  `;
  data.forEach(d => {
    html += `
      <tr>
        <td>${d.nama}</td>
        <td>${d.status}</td>
        <td>${d.keterangan || '-'}</td>
        <td>${d.waktu}</td>
      </tr>
    `;
  });
  html += "</table>";
  document.getElementById("reportContent").innerHTML = html;
}

function clearAllData() {
  if (confirm("Apakah Anda yakin ingin menghapus semua data absensi?")) {
    fetch("clear_data.php")
      .then(res => res.text())
      .then(msg => alert(msg))
      .then(() => document.getElementById("reportContent").innerHTML = "<p>Semua data telah dihapus.</p>");
  }
}
