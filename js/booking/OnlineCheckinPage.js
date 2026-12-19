import { reportStatus, loadCaptcha } from "/js/common/GeneralFunctions.js";
import { api } from "/js/common/ApiClient.js";

const toBase64 = (file) =>
  new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = () => resolve(reader.result);
    reader.onerror = reject;
  });

document.addEventListener("DOMContentLoaded", async () => {
  window.isModalWindowInitialized = true;
  const params = new URLSearchParams(window.location.search);
  const bookingCode = params.get("id") || "";
  window.language = Number(params.get("languageId")) || 1;

  const dataCaptcha = {
    action: "reference/notAuthorization/fetch",
    queryParams: {
      select: { 0: { action: "+", prefix: "generalSettings", columns: "captchaSitekey" } },
      tables: ["generalSettings"],
    },
  };
  const dataModal = {
    action: "templates/modalWindow",
  };

  const [resultCaptcha, resultModal] = await api.safeLoad([
    api.send(dataCaptcha, "/src/GatewayPublicData.php"),
    api.send(dataModal, "/src/GatewayPublicData.php"),
  ]);

  window.modalTemplate = resultModal.data;

  const captchaSitekey = resultCaptcha?.data?.[0]?.captchaSitekey;
  if (captchaSitekey) {
    await loadCaptcha(captchaSitekey);
  }

  const fileInput = document.getElementById("passportFile");
  const imagePreview = document.getElementById("imagePreview");

  document.getElementById("uploadPassportBtn").addEventListener("click", () => fileInput.click());

  fileInput.addEventListener("change", async () => {
    const file = fileInput.files[0];
    if (!file) return;

    document.getElementById("fileNameDisplay").textContent = file.name;

    if (file.type.startsWith("image/")) {
      imagePreview.src = await toBase64(file);
      imagePreview.style.display = "block";
    } else {
      imagePreview.style.display = "none";
    }
  });

  document.getElementById("submitCheckinBtn").addEventListener("click", async () => {
    const firstName = document.getElementById("firstName").value;
    const surname = document.getElementById("surname").value;
    const file = fileInput.files[0];

    if (!bookingCode?.trim()) {
      reportStatus(["❗", "forma.onlineCheckin.message.bookingCode"]);
      return;
    }
    if (!firstName?.trim()) {
      reportStatus(["❗", "forma.bookingSettings.message.guestNameRequired"]);
      return;
    }
    if (!surname?.trim()) {
      reportStatus(["❗", "forma.bookingSettings.message.guestNameRequired"]);
      return;
    }
    if (!file) {
      reportStatus(["❗", "forma.onlineCheckin.message.passportFile"]);
      return;
    }

    const indicator = document.querySelector("#indicatorBook");
    try {
      indicator.classList.remove("indicator-book-none");

      await new Promise((r) => window.grecaptcha.enterprise.ready(r));
      const token = await window.grecaptcha.enterprise.execute(captchaSitekey, { action: "BOOKING_ONLINE_CHECKIN" });

      const [phpFile, action] = ["/src/GatewayPublicData.php", "booking/onlineCheckin"];
      const dataTemp = {
        action: action,
        captcha: token,
        queryData: {
          bookingCode: bookingCode.trim(),
          firstName: firstName.trim(),
          surname: surname.trim(),
          passportFile: {
            name: file.name,
            type: file.type,
            content: await toBase64(file),
          },
        },
      };

      const [result] = await api.safeLoad([api.send(dataTemp, phpFile)]);
      reportStatus(result);
    } finally {
      indicator.classList.add("indicator-book-none");
    }
  });
});
