document.addEventListener("DOMContentLoaded", () => {
  const btnTheme = document.getElementById("btnTheme");
  const themeIcon = document.getElementById("themeIcon");

  const applyTheme = (theme) => {
    document.documentElement.setAttribute("data-theme", theme);
    if (themeIcon) {
      themeIcon.className =
        theme === "dark" ? "bi bi-sun-fill" : "bi bi-moon-fill";
    }
  };

  const savedTheme = localStorage.getItem("theme") || "light";
  applyTheme(savedTheme);

  if (btnTheme) {
    btnTheme.addEventListener("click", () => {
      const currentTheme = document.documentElement.getAttribute("data-theme");
      const newTheme = currentTheme === "dark" ? "light" : "dark";

      localStorage.setItem("theme", newTheme);
      applyTheme(newTheme);
    });
  }

  const tombolDaftar = document.querySelectorAll(".btn-daftar");

  tombolDaftar.forEach((btn) => {
    btn.addEventListener("click", () => {
      const card = btn.closest(".card");
      const elKuota = card.querySelector(".kuota-value");
      let kuota = parseInt(elKuota.textContent);

      if (kuota <= 0) {
        alert("Maaf, kuota layanan ini sudah habis!");
        return;
      }

      kuota -= 1;
      elKuota.textContent = kuota;

      const namaLayanan = card.querySelector(".layanan-nama").textContent;
      alert(
        `Pendaftaran berhasil!\nLayanan: ${namaLayanan}\nSisa kuota: ${kuota}`,
      );

      if (kuota === 0) {
        btn.disabled = true;
        btn.textContent = "Kuota Habis";
        btn.classList.remove("btn-primary");
        btn.classList.add("btn-secondary");
      }
    });
  });

  const badgeAntrian = document.getElementById("badgeAntrian");
  const listAntrian = document.getElementById("listAntrian");
  const btnKosongkan = document.getElementById("btnKosongkan");

  const getAntrian = () => {
    const data = sessionStorage.getItem("antrian");
    return data ? JSON.parse(data) : [];
  };

  const saveAntrian = (arr) => {
    sessionStorage.setItem("antrian", JSON.stringify(arr));
  };

  const updateBadge = () => {
    const antrian = getAntrian();
    if (badgeAntrian) {
      badgeAntrian.textContent = antrian.length;
      badgeAntrian.style.display = antrian.length > 0 ? "inline-block" : "none";
    }
  };

  const renderAntrian = () => {
    if (!listAntrian) return;

    const antrian = getAntrian();

    listAntrian.textContent = "";

    if (antrian.length === 0) {
      const emptyMsg = document.createElement("li");
      emptyMsg.className = "list-group-item text-center text-muted fst-italic";
      emptyMsg.textContent = "Belum ada layanan dalam antrian.";
      listAntrian.appendChild(emptyMsg);
    } else {
      antrian.forEach((nama, index) => {
        const li = document.createElement("li");
        li.className =
          "list-group-item d-flex justify-content-between align-items-center";
        li.textContent = nama;

        const btnHapus = document.createElement("button");
        btnHapus.type = "button";
        btnHapus.className = "btn btn-sm btn-outline-danger rounded-pill";
        btnHapus.title = "Hapus dari antrian";

        const iconHapus = document.createElement("i");
        iconHapus.className = "bi bi-trash";
        btnHapus.appendChild(iconHapus);

        btnHapus.addEventListener("click", () => {
          removeFromAntrian(index);
        });

        li.appendChild(btnHapus);
        listAntrian.appendChild(li);
      });
    }
  };

  const removeFromAntrian = (index) => {
    const antrian = getAntrian();
    antrian.splice(index, 1);
    saveAntrian(antrian);
    updateBadge();
    renderAntrian();
  };

  const tombolAntrian = document.querySelectorAll(".btn-antrian");

  tombolAntrian.forEach((btn) => {
    btn.addEventListener("click", () => {
      const card = btn.closest(".card");
      const namaLayanan = card.querySelector(".layanan-nama").textContent;
      const antrian = getAntrian();

      if (antrian.includes(namaLayanan)) {
        alert(`${namaLayanan} sudah ada di Antrian Anda.`);
        return;
      }

      antrian.push(namaLayanan);
      saveAntrian(antrian);
      updateBadge();
      alert(`${namaLayanan} berhasil ditambahkan ke Antrian!`);
    });
  });

  if (btnKosongkan) {
    btnKosongkan.addEventListener("click", () => {
      sessionStorage.removeItem("antrian");
      updateBadge();
      renderAntrian();
    });
  }

  const modalAntrian = document.getElementById("modalAntrian");
  if (modalAntrian) {
    modalAntrian.addEventListener("show.bs.modal", () => {
      renderAntrian();
    });
  }

  updateBadge();
});
