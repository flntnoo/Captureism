document.addEventListener("DOMContentLoaded", () => {
    const video = document.querySelector("#cameraPreview");
    const canvas = document.querySelector("#captureCanvas");
    const captureButton = document.querySelector("#captureButton");
    const photoPreview = document.querySelector("#photoPreview");
    const framePreview = document.querySelector("#framePreview");
    const previewPlaceholder = document.querySelector("#previewPlaceholder");
    const userNameInput = document.querySelector("#userName");
    const saveButton = document.querySelector("#saveButton");
    const alertMessage = document.querySelector("#alertMessage");
    const form = document.querySelector("#photoboothForm");
    const frameInputs = document.querySelectorAll('input[name="frame_id"]');

    let cameraStream = null;
    let photoData = "";
    let selectedFrameId = "";
    let selectedFrameFile = "";

    function showAlert(type, message) {
        alertMessage.className = `alert alert-${type}`;
        alertMessage.textContent = message;
        alertMessage.classList.remove("hidden");
    }

    function clearAlert() {
        alertMessage.className = "alert hidden";
        alertMessage.textContent = "";
    }

    async function initCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showAlert("error", "Kamera tidak dapat diakses. Pastikan izin kamera sudah diberikan.");
            captureButton.disabled = true;
            saveButton.disabled = true;
            return;
        }

        try {
            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: "user",
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                },
                audio: false
            });

            video.srcObject = cameraStream;
            showAlert("success", "Kamera berhasil diaktifkan.");
        } catch (error) {
            showAlert("error", "Kamera tidak dapat diakses. Pastikan izin kamera sudah diberikan.");
            captureButton.disabled = true;
            saveButton.disabled = true;
        }
    }

    function capturePhoto() {
        clearAlert();

        if (!video.videoWidth || !video.videoHeight) {
            showAlert("error", "Kamera belum siap. Silakan coba lagi.");
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const context = canvas.getContext("2d");
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        photoData = canvas.toDataURL("image/png");
        photoPreview.src = photoData;
        photoPreview.classList.remove("hidden");
        previewPlaceholder.classList.add("hidden");

        showAlert("success", "Foto berhasil diambil.");
    }

    function selectFrame(event) {
        const input = event.currentTarget;
        selectedFrameId = input.value;
        selectedFrameFile = input.dataset.frameFile || "";

        document.querySelectorAll(".frame-option").forEach((option) => {
            option.classList.remove("selected");
        });
        input.closest(".frame-option").classList.add("selected");

        if (selectedFrameFile) {
            framePreview.src = selectedFrameFile;
            framePreview.classList.remove("hidden");
        }
    }

    function validateForm() {
        const userName = userNameInput.value.trim();

        if (!photoData) {
            showAlert("error", "Silakan ambil foto terlebih dahulu.");
            return false;
        }

        if (!userName) {
            showAlert("error", "Nama pengguna wajib diisi.");
            userNameInput.focus();
            return false;
        }

        if (!selectedFrameId) {
            showAlert("error", "Silakan pilih frame terlebih dahulu.");
            return false;
        }

        return true;
    }

    function loadImage(src) {
        return new Promise((resolve, reject) => {
            const image = new Image();
            image.onload = () => resolve(image);
            image.onerror = reject;
            image.src = src;
        });
    }

    async function buildPhotoDataForSave() {
        if (!selectedFrameFile) {
            return photoData;
        }

        const [capturedImage, frameImage] = await Promise.all([
            loadImage(photoData),
            loadImage(selectedFrameFile)
        ]);

        const exportCanvas = document.createElement("canvas");
        exportCanvas.width = capturedImage.naturalWidth || capturedImage.width;
        exportCanvas.height = capturedImage.naturalHeight || capturedImage.height;

        const context = exportCanvas.getContext("2d");
        context.drawImage(capturedImage, 0, 0, exportCanvas.width, exportCanvas.height);
        context.drawImage(frameImage, 0, 0, exportCanvas.width, exportCanvas.height);

        return exportCanvas.toDataURL("image/png");
    }

    async function savePhoto() {
        if (!validateForm()) {
            return;
        }

        const formData = new FormData();
        saveButton.disabled = true;
        saveButton.textContent = "Menyimpan...";
        clearAlert();

        try {
            const finalPhotoData = await buildPhotoDataForSave();
            formData.append("user_name", userNameInput.value.trim());
            formData.append("frame_id", selectedFrameId);
            formData.append("photo_data", finalPhotoData);

            const response = await fetch("save_photo.php", {
                method: "POST",
                body: formData
            });

            const data = await response.json();
            if (data.status === "success") {
                showAlert("success", data.message || "Foto berhasil disimpan ke galeri.");
                resetAfterSuccess();
            } else {
                showAlert("error", data.message || "Foto gagal disimpan. Silakan coba lagi.");
            }
        } catch (error) {
            showAlert("error", "Foto gagal disimpan. Silakan coba lagi.");
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = "Simpan ke Gallery";
        }
    }

    function resetAfterSuccess() {
        userNameInput.value = "";
        photoData = "";
        selectedFrameId = "";
        selectedFrameFile = "";
        photoPreview.removeAttribute("src");
        framePreview.removeAttribute("src");
        photoPreview.classList.add("hidden");
        framePreview.classList.add("hidden");
        previewPlaceholder.classList.remove("hidden");

        frameInputs.forEach((input) => {
            input.checked = false;
            input.closest(".frame-option").classList.remove("selected");
        });
    }

    function stopCamera() {
        if (!cameraStream) {
            return;
        }

        cameraStream.getTracks().forEach((track) => track.stop());
    }

    captureButton.addEventListener("click", capturePhoto);
    form.addEventListener("submit", (event) => {
        event.preventDefault();
        savePhoto();
    });

    frameInputs.forEach((input) => {
        input.addEventListener("change", selectFrame);
    });

    window.addEventListener("beforeunload", stopCamera);
    initCamera();
});
