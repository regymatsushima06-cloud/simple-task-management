function validasiForm() {

    // Mengambil nilai judul
    let judul = document.getElementById("judul").value.trim();

    // Judul tidak boleh kosong
    if (judul === "") {

        alert("Judul tugas tidak boleh kosong!");

        return false;

    }

    // Maksimal 100 karakter
    if (judul.length > 100) {

        alert("Judul maksimal 100 karakter!");

        return false;

    }

    return true;

}