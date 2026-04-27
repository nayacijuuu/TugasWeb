document.querySelector(".review-form").addEventListener("submit", function(e) {
    let judul = document.getElementById("judul").value;
    let skor = document.getElementById("skor").value;
    let pesan = document.getElementById("pesan");

    if (judul === "" || skor === "") {
        e.preventDefault();
        pesan.textContent = "Tidak boleh kosong!";
        pesan.style.color = "red";
    } else if (skor < 1 || skor > 5) {
        e.preventDefault();
        pesan.textContent = "Skor harus 1-5!";
        pesan.style.color = "red";
    } else {
        pesan.textContent = "Data dikirim...";
        pesan.style.color = "green";
    }
});