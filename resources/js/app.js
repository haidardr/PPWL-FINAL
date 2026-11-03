const VALID_IMAGE_TYPES = ["image/jpeg", "image/png", "image/jpg", "image/webp"];

function formatFileSize(bytes) {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

let lightboxItems = [];
let lightboxIndex = 0;

function renderLightbox() {
    const modal = document.getElementById("photo-lightbox-modal");
    if (!modal || lightboxItems.length === 0) return;

    const current = lightboxItems[lightboxIndex];
    const img = modal.querySelector("[data-lightbox-img]");
    const captionEl = modal.querySelector("[data-lightbox-caption]");
    const counterEl = modal.querySelector("[data-lightbox-counter]");
    const prevBtn = modal.querySelector("[data-lightbox-prev]");
    const nextBtn = modal.querySelector("[data-lightbox-next]");

    img.src = current.src;
    img.alt = current.caption || "Pratinjau Foto";
    captionEl.textContent = current.caption || "";

    const hasMultiple = lightboxItems.length > 1;
    prevBtn.hidden = !hasMultiple;
    nextBtn.hidden = !hasMultiple;
    counterEl.hidden = !hasMultiple;
    if (hasMultiple) {
        counterEl.textContent = `${lightboxIndex + 1} / ${lightboxItems.length}`;
    }
}

function stepLightbox(delta) {
    if (lightboxItems.length <= 1) return;
    lightboxIndex = (lightboxIndex + delta + lightboxItems.length) % lightboxItems.length;
    renderLightbox();
}

function getLightbox() {
    let modal = document.getElementById("photo-lightbox-modal");
    if (modal) return modal;

    modal = document.createElement("div");
    modal.id = "photo-lightbox-modal";
    modal.className = "photo-lightbox";
    modal.hidden = true;
    modal.innerHTML = `
        <div class="photo-lightbox-backdrop" data-lightbox-close></div>
        <div class="photo-lightbox-content" role="dialog" aria-modal="true" aria-label="Pratinjau Foto">
            <button type="button" class="photo-lightbox-close" data-lightbox-close aria-label="Tutup">&times;</button>
            <button type="button" class="photo-lightbox-nav photo-lightbox-prev" data-lightbox-prev aria-label="Foto sebelumnya">&#8249;</button>
            <img src="" alt="" data-lightbox-img>
            <button type="button" class="photo-lightbox-nav photo-lightbox-next" data-lightbox-next aria-label="Foto berikutnya">&#8250;</button>
            <div class="photo-lightbox-footer">
                <p class="photo-lightbox-caption" data-lightbox-caption></p>
                <span class="photo-lightbox-counter" data-lightbox-counter hidden></span>
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    modal.addEventListener("click", (e) => {
        if (e.target.hasAttribute("data-lightbox-close")) {
            modal.hidden = true;
        } else if (e.target.closest("[data-lightbox-prev]")) {
            stepLightbox(-1);
        } else if (e.target.closest("[data-lightbox-next]")) {
            stepLightbox(1);
        }
    });

    document.addEventListener("keydown", (e) => {
        if (modal.hidden) return;
        if (e.key === "Escape") {
            modal.hidden = true;
        } else if (e.key === "ArrowLeft") {
            stepLightbox(-1);
        } else if (e.key === "ArrowRight") {
            stepLightbox(1);
        }
    });

    return modal;
}

function openLightbox(items, startIndex = 0) {
    if (!Array.isArray(items) || items.length === 0) return;
    lightboxItems = items;
    lightboxIndex = Math.max(0, Math.min(startIndex, items.length - 1));
    const modal = getLightbox();
    renderLightbox();
    modal.hidden = false;
}

function initPhotoUploadField(root) {
    const input = root.querySelector(".photo-upload-input");
    const previewList = root.querySelector("[data-preview-list]");
    const dropzone = root.querySelector("[data-dropzone]");
    const dropzoneTitle = root.querySelector("[data-dropzone-title]");
    const replaceBar = root.querySelector("[data-replace-bar]");
    const replaceBtn = root.querySelector("[data-replace-btn]");
    const clientErrorEl = root.querySelector("[data-client-error]");
    const removeFlag = root.querySelector("[data-remove-flag]");

    if (!input || !previewList || !dropzone) return;

    const isMultiple = root.dataset.multiple === "true";
    const maxFiles = parseInt(root.dataset.maxFiles || "10", 10);
    const maxSizeMb = parseFloat(root.dataset.maxSizeMb || "2");
    const minWidth = parseInt(root.dataset.minWidth || "0", 10);
    const minHeight = parseInt(root.dataset.minHeight || "0", 10);
    const isRequired = root.dataset.required === "true";
    const maxBytes = maxSizeMb * 1024 * 1024;
    let currentUrl = root.dataset.currentUrl || "";
    const currentName = root.dataset.currentName || "Foto Tersimpan";

    let selectedFiles = [];
    let objectUrls = [];
    let currentPreviewItems = [];

    function showError(msg) {
        if (!clientErrorEl) return;
        clientErrorEl.innerHTML = "";
        if (Array.isArray(msg) && msg.length > 0) {
            const title = document.createElement("p");
            title.className = "form-error-title";
            title.textContent = `${msg.length} file dilewati:`;
            clientErrorEl.appendChild(title);

            const list = document.createElement("ul");
            list.className = "form-error-list";
            msg.forEach((item) => {
                const li = document.createElement("li");
                if (typeof item === "object" && item.name) {
                    const strong = document.createElement("strong");
                    strong.textContent = item.name;
                    li.appendChild(strong);
                    li.appendChild(document.createTextNode(` — ${item.reason}`));
                } else {
                    li.textContent = String(item);
                }
                list.appendChild(li);
            });
            clientErrorEl.appendChild(list);
            clientErrorEl.style.display = "block";
            dropzone.classList.add("has-error");
        } else if (typeof msg === "string" && msg.length > 0) {
            clientErrorEl.textContent = msg;
            clientErrorEl.style.display = "block";
            dropzone.classList.add("has-error");
        } else {
            clientErrorEl.style.display = "none";
            dropzone.classList.remove("has-error");
        }
    }

    function syncInputFiles() {
        const dt = new DataTransfer();
        selectedFiles.forEach((file) => dt.items.add(file));
        input.files = dt.files;
    }

    function revokeUrls() {
        objectUrls.forEach((url) => URL.revokeObjectURL(url));
        objectUrls = [];
    }

    function buildCard({ url, name, meta, isCurrent, index, onRemove }) {
        const card = document.createElement("div");
        card.className = "photo-preview-card";

        const thumbWrap = document.createElement("div");
        thumbWrap.className = "photo-preview-thumb";
        thumbWrap.title = "Klik untuk melihat foto ukuran penuh";
        thumbWrap.addEventListener("click", () => openLightbox(currentPreviewItems, index));

        const img = document.createElement("img");
        img.src = url;
        img.alt = name;
        thumbWrap.appendChild(img);

        const zoomOverlay = document.createElement("span");
        zoomOverlay.className = "photo-preview-zoom";
        zoomOverlay.innerHTML = `
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                <line x1="11" y1="8" x2="11" y2="14"></line>
                <line x1="8" y1="11" x2="14" y2="11"></line>
            </svg>
        `;
        thumbWrap.appendChild(zoomOverlay);

        if (isCurrent) {
            const badge = document.createElement("span");
            badge.className = "photo-preview-saved";
            badge.textContent = "Tersimpan";
            thumbWrap.appendChild(badge);
        }

        const info = document.createElement("div");
        info.className = "photo-preview-info";

        const nameEl = document.createElement("p");
        nameEl.className = "photo-preview-name";
        nameEl.textContent = name;
        info.appendChild(nameEl);

        if (meta) {
            const metaEl = document.createElement("span");
            metaEl.className = "photo-preview-meta";
            metaEl.textContent = meta;
            info.appendChild(metaEl);
        }

        card.appendChild(thumbWrap);
        card.appendChild(info);

        if (onRemove) {
            const removeBtn = document.createElement("button");
            removeBtn.type = "button";
            removeBtn.className = "photo-preview-remove";
            removeBtn.title = "Hapus foto ini";
            removeBtn.setAttribute("aria-label", "Hapus foto ini");
            removeBtn.innerHTML = "&times;";
            removeBtn.addEventListener("click", onRemove);
            card.appendChild(removeBtn);
        }

        return card;
    }

    function render() {
        revokeUrls();
        previewList.innerHTML = "";
        currentPreviewItems = [];

        if (selectedFiles.length > 0) {
            selectedFiles.forEach((file, idx) => {
                const url = URL.createObjectURL(file);
                objectUrls.push(url);
                currentPreviewItems.push({ src: url, caption: file.name });
                previewList.appendChild(
                    buildCard({
                        url,
                        name: file.name,
                        meta: formatFileSize(file.size),
                        isCurrent: false,
                        index: idx,
                        onRemove: () => {
                            showError("");
                            selectedFiles.splice(idx, 1);
                            syncInputFiles();
                            render();
                        },
                    }),
                );
            });
        } else if (!isMultiple && currentUrl) {
            currentPreviewItems.push({ src: currentUrl, caption: currentName });
            previewList.appendChild(
                buildCard({
                    url: currentUrl,
                    name: currentName,
                    meta: "File tersimpan",
                    isCurrent: true,
                    index: 0,
                    onRemove: removeFlag
                        ? () => {
                              showError("");
                              currentUrl = "";
                              removeFlag.value = "1";
                              syncInputFiles();
                              render();
                          }
                        : null,
                }),
            );
        }

        const count = selectedFiles.length + (!isMultiple && selectedFiles.length === 0 && currentUrl ? 1 : 0);
        const showDropzone = isMultiple ? selectedFiles.length < maxFiles : count === 0;

        dropzone.style.display = showDropzone ? "flex" : "none";
        if (dropzoneTitle) {
            dropzoneTitle.textContent =
                isMultiple && selectedFiles.length > 0
                    ? "Tambah Foto Lagi"
                    : "Pilih atau Unggah Foto";
        }
        if (replaceBar) {
            replaceBar.style.display = !isMultiple && count > 0 ? "flex" : "none";
        }
    }

    function readImageDimensions(file) {
        return new Promise((resolve) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => {
                URL.revokeObjectURL(url);
                resolve({ width: img.naturalWidth, height: img.naturalHeight });
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                resolve(null);
            };
            img.src = url;
        });
    }

    async function validateFile(file) {
        if (!VALID_IMAGE_TYPES.includes(file.type.toLowerCase())) {
            return { name: file.name, reason: "format harus JPG, JPEG, PNG, atau WebP" };
        }
        if (file.size > maxBytes) {
            return { name: file.name, reason: `ukuran melebihi ${maxSizeMb} MB` };
        }
        if (minWidth > 0 || minHeight > 0) {
            const dims = await readImageDimensions(file);
            if (!dims) {
                return { name: file.name, reason: "gagal membaca dimensi gambar" };
            }
            if (minWidth > 0 && dims.width < minWidth) {
                return { name: file.name, reason: `lebar ${dims.width}px (min ${minWidth}px)` };
            }
            if (minHeight > 0 && dims.height < minHeight) {
                return { name: file.name, reason: `tinggi ${dims.height}px (min ${minHeight}px)` };
            }
        }
        return null;
    }

    async function handleFiles(fileList) {
        showError("");
        const incoming = Array.from(fileList || []);
        if (incoming.length === 0) return;

        if (isMultiple) {
            const remaining = maxFiles - selectedFiles.length;
            if (remaining <= 0) {
                showError(`Slot tersisa ${maxFiles} foto sudah penuh.`);
                return;
            }
            const accepted = [];
            const warnings = [];
            for (const file of incoming) {
                if (accepted.length >= remaining) {
                    warnings.push({ name: file.name, reason: `melebihi sisa slot (${maxFiles} foto)` });
                    continue;
                }
                const err = await validateFile(file);
                if (err) {
                    warnings.push(err);
                } else {
                    accepted.push(file);
                }
            }
            if (accepted.length > 0) {
                selectedFiles = [...selectedFiles, ...accepted];
                syncInputFiles();
                render();
            } else {
                syncInputFiles();
            }
            if (warnings.length > 0) {
                showError(warnings);
            }
            return;
        }

        const file = incoming[0];
        const err = await validateFile(file);
        if (err) {
            syncInputFiles();
            showError(`${err.name} — ${err.reason}`);
            return;
        }
        selectedFiles = [file];
        if (removeFlag) removeFlag.value = "0";
        syncInputFiles();
        render();
    }

    input.addEventListener("change", () => {
        handleFiles(input.files);
    });

    dropzone.addEventListener("click", () => input.click());
    dropzone.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
            e.preventDefault();
            input.click();
        }
    });

    dropzone.addEventListener("dragover", (e) => {
        e.preventDefault();
        dropzone.classList.add("is-dragover");
    });
    dropzone.addEventListener("dragleave", () => {
        dropzone.classList.remove("is-dragover");
    });
    dropzone.addEventListener("drop", (e) => {
        e.preventDefault();
        dropzone.classList.remove("is-dragover");
        handleFiles(e.dataTransfer?.files);
    });

    replaceBtn?.addEventListener("click", () => input.click());

    const parentForm = root.closest("form");
    if (parentForm && isRequired) {
        parentForm.addEventListener("submit", (e) => {
            if (selectedFiles.length === 0 && !currentUrl) {
                e.preventDefault();
                showError("Pilih minimal 1 gambar yang valid terlebih dahulu.");
            }
        });
    }

    render();
}

function initLightboxTriggers() {
    document.querySelectorAll("[data-lightbox-group]").forEach((img) => {
        img.addEventListener("click", () => {
            const group = img.dataset.lightboxGroup;
            const groupEls = Array.from(
                document.querySelectorAll(`[data-lightbox-group="${group}"]`),
            );
            const items = groupEls.map((el) => ({
                src: el.getAttribute("src"),
                caption: el.dataset.lightboxCaption || el.getAttribute("alt") || "",
            }));
            const startIndex = groupEls.indexOf(img);
            openLightbox(items, startIndex);
        });
    });
}

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-photo-upload]").forEach(initPhotoUploadField);
    initLightboxTriggers();
});
