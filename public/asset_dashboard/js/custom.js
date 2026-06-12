(function () {
    document
        .querySelectorAll('.sidebar-link[data-bs-toggle="collapse"]')
        .forEach(function (toggle) {
            toggle.addEventListener("click", function () {
                const chevron = this.querySelector(
                    '[data-feather="chevron-right"]'
                );
                chevron.classList.toggle("rotate");
            });

            // Handle initial state for pre-expanded items
            const targetId = toggle.getAttribute("href").replace("#", "");
            const targetElement = document.getElementById(targetId);
            if (targetElement && targetElement.classList.contains("show")) {
                const chevron = toggle.querySelector(
                    '[data-feather="chevron-right"]'
                );
                chevron.classList.add("rotate");
            }
        });
})();

// Fungsi untuk menambah publikasi
window.addPublication = function () {
    const container = document.getElementById("publikasi-container");
    const div = document.createElement("div");
    div.classList.add("mb-3");
    div.innerHTML = `
        <input type="text" name="publikasi_judul[]" class="form-control mb-1" placeholder="Judul Publikasi">
        <input type="url" name="publikasi_link[]" class="form-control" placeholder="Link Publikasi">
    `;
    container.appendChild(div);
};

// Fungsi untuk menambah pendidikan
window.addEducation = function () {
    const container = document.getElementById("pendidikan-container");
    const div = document.createElement("div");
    div.classList.add("mb-3");
    div.innerHTML = `
        <input type="text" name="pendidikan_jenjang[]" class="form-control mb-1" placeholder="Jenjang Pendidikan (S1, S2, S3)" >
        <input type="text" name="pendidikan_institusi[]" class="form-control mb-1" placeholder="Nama Universitas" >
        <input type="text" name="pendidikan_gelar_akademik[]" class="form-control mb-1" placeholder="Gelar Akademik" >
        <input type="number" name="pendidikan_tahun[]" class="form-control" placeholder="Tahun Lulus" >
    `;
    container.appendChild(div);
};
