document.addEventListener("DOMContentLoaded", () => {
  updateDateTime();
  setInterval(updateDateTime, 1000);
  loadStudents();
});

function updateDateTime() {
  const now = new Date();
  document.getElementById("currentDateTime").textContent =
    now.toLocaleString("id-ID", { dateStyle: "full", timeStyle: "medium" });
}

function addStudent() {
  const name = document.getElementById("newStudent").value.trim();
  if (!name) return alert("Masukkan nama siswa!");
  const formData = new FormData();
  formData.append("nama", name);
  fetch("add_student.php", { method: "POST", body: formData })
    .then(res => res.text())
    .then(msg => {
      alert(msg);
      loadStudents();
      document.getElementById("newStudent").value = "";
    });
}

function loadStudents() {
  fetch("get_students.php")
    .then(res => res.json())
    .then(data => {
      const list = document.getElementById("studentList");
      list.innerHTML = "";
      data.forEach((s) => {
        const div = document.createElement("div");
        div.className = "student-item";
        div.innerHTML = `
          <span>${s.nama}</span>
          <select onchange="updateStatus(${s.id}, this.value)">
            <option value="hadir" ${s.status=="hadir"?"selected":""}>Hadir</option>
            <option value="tidak hadir" ${s.status=="tidak hadir"?"selected":""}>Tidak Hadir</option>
            <option value="terlambat" ${s.status=="terlambat"?"selected":""}>Terlambat</option>
          </select>
        `;
        list.appendChild(div);
      });
      updateStats(data);
    });
}

function updateStatus(id, status) {
  const fd = new FormData();
  fd.append("id", id);
  fd.append("status", status);
  fetch("update_status.php", { method: "POST", body: fd })
    .then(() => loadStudents());
}

function updateStats(data) {
  document.getElementById("totalStudents").textContent = data.length;
  document.getElementById("presentCount").textContent =
    data.filter(s => s.status === "hadir").length;
  document.getElementById("absentCount").textContent =
    data.filter(s => s.status === "tidak hadir").length;
  document.getElementById("lateCount").textContent =
    data.filter(s => s.status === "terlambat").length;
}

function startAttendance() {
  alert("Sesi absensi dimulai!");
}
function endAttendance() {
  alert("Sesi absensi ditutup!");
}
function exportData() {
  window.location.href = "export_excel.php";
}
