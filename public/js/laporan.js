document.addEventListener("DOMContentLoaded", function () {
    try {
        const monthInput = document.getElementById("monthFilter");
        const filterBtn = document.getElementById("filterBtn");
        const resetBtn = document.getElementById("resetBtn");
        const downloadPdfBtn = document.getElementById("downloadPdfBtn");

        // Helper: set/remove month query param and navigate
        function navigateWithMonth(month) {
            const url = new URL(window.location.href);
            if (month) {
                url.searchParams.set("month", month);
            } else {
                url.searchParams.delete("month");
            }
            window.location.href = url.toString();
        }

        if (filterBtn && monthInput) {
            filterBtn.addEventListener("click", function (e) {
                // Respect normal form submit when button is inside a form;
                // if button has type="submit" the browser will submit the form.
                // But if JS intercepts, we handle navigation here.
                e.preventDefault();
                const monthFilter = monthInput.value;
                if (!monthFilter) {
                    alert("Pilih bulan terlebih dahulu.");
                    monthInput.focus();
                    return;
                }
                navigateWithMonth(monthFilter);
            });
        }

        // Reset button: handle both <a href> and <button>
        if (resetBtn) {
            if (resetBtn.tagName.toLowerCase() === "button") {
                resetBtn.addEventListener("click", function (e) {
                    e.preventDefault();
                    if (monthInput) monthInput.value = "";
                    navigateWithMonth(null);
                });
            } else {
                // anchor: ensure it clears month param if href wasn't set
                resetBtn.addEventListener("click", function (e) {
                    // let default anchor behavior work if href provided
                    if (!this.getAttribute("href") || this.getAttribute("href") === "#") {
                        e.preventDefault();
                        if (monthInput) monthInput.value = "";
                        navigateWithMonth(null);
                    }
                });
            }
        }

        if (downloadPdfBtn) {
            downloadPdfBtn.addEventListener("click", function (e) {
                e.preventDefault();
                try {
                    const activeTab = document.querySelector("#reportTabs .nav-link.active");
                    let type = "inventaris";
                    if (activeTab) {
                        if (activeTab.id === "transaksi-tab") type = "transaksi";
                        else if (activeTab.id === "surat-tab") type = "surat";
                    }

                    const url = new URL("/atasan/laporan/download-pdf", window.location.origin);
                    url.searchParams.set("type", type);

                    const currentParams = new URLSearchParams(window.location.search);
                    const month = currentParams.get("month");
                    if (month) url.searchParams.set("month", month);

                    window.open(url.toString(), "_blank");
                } catch (err) {
                    console.error("PDF download error:", err);
                    alert("Gagal membuka PDF. Coba lagi.");
                }
            });
        }

        // Photo modal handling: use Bootstrap's show.bs.modal to get relatedTarget (clicked button)
        const modalEl = document.getElementById("photoModal");
        if (modalEl) {
            // ensure placeholder exists
            let photoContent = modalEl.querySelector("#photoContent");
            if (!photoContent) {
                photoContent = document.createElement("div");
                photoContent.id = "photoContent";
                (modalEl.querySelector(".modal-body") || modalEl).appendChild(photoContent);
            }

            modalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget; // the button that triggered the modal
                const photoUrl = button && button.dataset ? button.dataset.photo : '';
                if (photoUrl) {
                    photoContent.innerHTML = '<img src="' + photoUrl + '" alt="Foto Barang" style="max-width:100%; height:auto; display:block; margin:0 auto;">';
                } else {
                    photoContent.innerHTML = '<p>Tidak ada foto tersedia.</p>';
                }
            });

            modalEl.addEventListener('hidden.bs.modal', function () {
                const pc = modalEl.querySelector("#photoContent");
                if (pc) pc.innerHTML = '';
            });
        }
    } catch (err) {
        // Silent fail to avoid breaking page if elements missing
        console.error("laporan.js init error:", err);
    }
});
