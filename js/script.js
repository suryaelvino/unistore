// Konfirmasi sebelum delete
function confirmDelete(nama) {
  return confirm("Apakah Anda yakin ingin menghapus: " + nama + "?");
}

// Clear form
function clearForm() {
  document.querySelector("form").reset();
}

// Format Rupiah
function formatRupiah(angka) {
  var number_string = angka.replace(/[^,\d]/g, "").toString(),
    split = number_string.split(","),
    sisa = split[0].length % 3,
    rupiah = split[0].substr(0, sisa),
    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  if (ribuan) {
    rupiah += "." + ribuan.join(".");
  }

  rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
  return "Rp. " + rupiah;
}

// Highlight active menu
document.addEventListener("DOMContentLoaded", function () {
  var currentPage = window.location.pathname.split("/").pop();
  if (currentPage === "" || currentPage === "index.php")
    currentPage = "index.php";

  var menuItems = document.querySelectorAll("nav ul li a");
  menuItems.forEach(function (item) {
    if (item.getAttribute("href").includes(currentPage)) {
      item.classList.add("active");
    }
  });
});
