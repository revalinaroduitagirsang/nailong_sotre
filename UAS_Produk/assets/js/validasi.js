document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    if (!form) return;

    form.addEventListener("submit", function (e) {

        const nama = document.getElementById("nama_produk").value.trim();
        const kategori = document.getElementById("kategori").value.trim();
        const harga = document.getElementById("harga").value;
        const stok = document.getElementById("stok").value;
        const foto = document.getElementById("foto");

        if (nama === "") {
            alert("Nama produk harus diisi!");
            e.preventDefault();
            return;
        }

        if (kategori === "") {
            alert("Kategori harus diisi!");
            e.preventDefault();
            return;
        }

        if (harga <= 0) {
            alert("Harga harus lebih dari 0!");
            e.preventDefault();
            return;
        }

        if (stok < 0) {
            alert("Stok tidak boleh kurang dari 0!");
            e.preventDefault();
            return;
        }

        if (foto && foto.files.length > 0) {

            const file = foto.files[0];

            const ekstensi = file.name.split(".").pop().toLowerCase();

            const ekstensiValid = ["jpg", "jpeg", "png"];

            if (!ekstensiValid.includes(ekstensi)) {
                alert("Format foto harus JPG, JPEG, atau PNG.");
                e.preventDefault();
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert("Ukuran foto maksimal 2 MB.");
                e.preventDefault();
                return;
            }
        }

    });

});