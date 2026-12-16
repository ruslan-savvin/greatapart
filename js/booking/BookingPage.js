import { reportStatus, getModuleName, loadCaptcha } from "/js/common/GeneralFunctions.js";
import { StructureBookingMenu } from "/js/booking/structureOfTables/StructureBookingMenu.js";
import { api } from "/js/common/ApiClient.js";
import { CommonData } from "/js/booking/CommonData.js";
import { translate } from "/js/common/Localization.js";
import { localStoragePathGeneral } from "/js/booking/Constants.js";

const moduleName = getModuleName(import.meta.url);
let pageName = ["page0"];
const ACTIONS = {
  selectAdultsCount: "selectAdultsCount",
  selectChildrenCount: "selectChildrenCount",
  selectExtraCleaningsCount: "selectExtraCleaningsCount",
  selectExtraLinenChangesCount: "selectExtraLinenChangesCount",
};
const context = { ACTIONS };

let arrival = null;
let departure = null;
let nights = 0;
let minNights = 0;
let countAdultGuest = 0;
let countChildren = 0;
let countAdditionalCleaning = 0;
let countAdditionalBedLinenChange = 0;

document.getElementById(moduleName).onload = async function () {
  countAdultGuest = parseInt(api.getLocalStorage(localStoragePathGeneral + ":variableValues:countAdultGuest"), 10);
  if (countAdultGuest > 0) {
    const btn = document.getElementById("_1");
    btn.dataset.translate = JSON.stringify(["table.bookings.editor.countAdultGuest", " ", countAdultGuest]);
  } else {
    countAdultGuest = 0;
  }
  countChildren = parseInt(api.getLocalStorage(localStoragePathGeneral + ":variableValues:countChildren"), 10);
  if (countChildren >= 0) {
    const btn = document.getElementById("_2");
    btn.dataset.translate = JSON.stringify(["table.bookings.editor.countChildren", " ", countChildren]);
  } else {
    countChildren = 0;
  }
  countAdditionalBedLinenChange = parseInt(api.getLocalStorage(localStoragePathGeneral + ":variableValues:countAdditionalBedLinenChange"), 10);
  if (countAdditionalBedLinenChange >= 0) {
    const btn = document.getElementById("_3");
    btn.dataset.translate = JSON.stringify(["table.bookings.editor.countAdditionalBedLinenChange", " ", countAdditionalBedLinenChange]);
  } else {
    countAdditionalBedLinenChange = 0;
  }
  countAdditionalCleaning = parseInt(api.getLocalStorage(localStoragePathGeneral + ":variableValues:countAdditionalCleaning"), 10);
  if (countAdditionalCleaning >= 0) {
    const btn = document.getElementById("_4");
    btn.dataset.translate = JSON.stringify(["table.bookings.editor.countAdditionalCleaning", " ", countAdditionalCleaning]);
  } else {
    countAdditionalCleaning = 0;
  }

  context.objectApartments = CommonData.getData("objectApartments");
  const indicator = document.querySelector("#indicatorBook");
  indicator.classList.add("indicator-book-none");
  const backToCalendarBtn = document.getElementById("backToCalendarBtn");
  const page0 = document.getElementById("page0");
  backToCalendarBtn.addEventListener("click", () => {
    page0.classList.add("page-hidden");
    pageCalendar.classList.remove("page-hidden");
  });

  const backToBookingBtn = document.getElementById("backToBookingBtn");
  const pageCalendar = document.getElementById("pageCalendar");
  backToBookingBtn.addEventListener("click", () => {
    page0.classList.remove("page-hidden");
    pageCalendar.classList.add("page-hidden");
  });

  const bookingBtn = document.getElementById("bookingBtn");
  bookingBtn.addEventListener("click", () => {
    submitBooking();
  });

  const requestOneTimeCodeBtn = document.getElementById("requestPasswordBtn");
  requestOneTimeCodeBtn.addEventListener("click", () => {
    requestOneTimeCode();
  });

  const structureMenu = new StructureBookingMenu();

  document.getElementById("_1").__menuStorage = structureMenu.init(1, context);
  document.getElementById("_2").__menuStorage = structureMenu.init(2, context);
  document.getElementById("_3").__menuStorage = structureMenu.init(3, context);
  document.getElementById("_4").__menuStorage = structureMenu.init(4, context);

  const dropdown = document.querySelector("#dropdown");
  dropdown.addEventListener("click", (e) => actionClick(e));
  const items = document.querySelectorAll("#" + pageName + " [data-translate]");
  await translate(items);
  await loadCaptcha(CommonData.getData("captchaSitekey"));
};

const actionClick = async (event) => {
  const storage = event.target.__menuStorage;
  if (storage?.context !== context) return;
  const menu = storage.menu;
  let btn = null;

  if (menu.action === ACTIONS.selectAdultsCount) {
    countAdultGuest = menu.value;
    api.setLocalStorage(localStoragePathGeneral + ":variableValues:countAdultGuest", countAdultGuest);
    btn = document.getElementById("_1");
    btn.dataset.translate = JSON.stringify(["table.bookings.editor.countAdultGuest", " ", menu.value]);
  } else if (menu.action === ACTIONS.selectChildrenCount) {
    countChildren = menu.value;
    api.setLocalStorage(localStoragePathGeneral + ":variableValues:countChildren", countChildren);
    btn = document.getElementById("_2");
    btn.dataset.translate = JSON.stringify(["table.bookings.editor.countChildren", " ", menu.value]);
  } else if (menu.action === ACTIONS.selectExtraLinenChangesCount) {
    countAdditionalBedLinenChange = menu.value;
    api.setLocalStorage(localStoragePathGeneral + ":variableValues:countAdditionalBedLinenChange", countAdditionalBedLinenChange);
    btn = document.getElementById("_3");
    btn.dataset.translate = JSON.stringify(["table.bookings.editor.countAdditionalBedLinenChange", " ", menu.value]);
  } else if (menu.action === ACTIONS.selectExtraCleaningsCount) {
    countAdditionalCleaning = menu.value;
    api.setLocalStorage(localStoragePathGeneral + ":variableValues:countAdditionalCleaning", countAdditionalCleaning);
    btn = document.getElementById("_4");
    btn.dataset.translate = JSON.stringify(["table.bookings.editor.countAdditionalCleaning", " ", menu.value]);
  }
  if (!btn) return;
  await translate([btn]);
  getBookingPreviewCost();
};

export const setBookingDates = (arrivalPar, departurePar, nightsPar, minNightsPar) => {
  arrival = arrivalPar;
  departure = departurePar;
  nights = nightsPar;
  minNights = minNightsPar;
  document.querySelector("#titleDateArrival").value = [arrival, departure]
    .map((date) => (typeof date === "string" ? date.trim() : ""))
    .filter(Boolean)
    .join(" — ");
};

export const getBookingPreviewCost = async () => {
  if (!arrival || !departure) {
    const container = document.getElementById("costCalculationContainer");
    if (container) container.innerHTML = "";
    return;
  }

  await new Promise((r) => window.grecaptcha.enterprise.ready(r));
  const token = await window.grecaptcha.enterprise.execute(CommonData.getData("captchaSitekey"), { action: "PREVIEW_COST" });
  const dataTemp = {
    action: "booking/previewCost",
    captcha: token,
    queryData: {
      dateArrival: arrival,
      dateDeparture: departure,
      apartmentId: window.apartment,
      currencyId: window.currency,
      languageId: window.language,
      countAdultGuest: countAdultGuest,
      countChildren: countChildren,
      countAdditionalCleaning: countAdditionalCleaning,
      countAdditionalBedLinenChange: countAdditionalBedLinenChange,
    },
  };

  const [result] = await api.safeLoad([api.send(dataTemp, "/src/GatewayPublicData.php")]);
  if (result?.data) {
    document.getElementById("costCalculationContainer").innerHTML = result.data.html;
  }
};

const submitBooking = async () => {
  if (!arrival?.trim()) {
    reportStatus(["❗", "forma.bookingSettings.message.arrival"]);
    return;
  }
  if (!departure?.trim()) {
    reportStatus(["❗", "forma.bookingSettings.message.departure"]);
    return;
  }
  if (nights < minNights) {
    reportStatus(["❗", "forma.calendar.editor.minimumDays", ": ", minNights]);
    return;
  }

  if (countAdultGuest === 0) {
    reportStatus(["❗", "forma.bookingSettings.message.countAdultGuest"]);
    return;
  }

  if (countChildren === null) {
    reportStatus(["❗", "forma.bookingSettings.message.countChildren"]);
    return;
  }

  if (!window.language) {
    reportStatus(["❗", "forma.bookingSettings.message.language"]);
    return;
  }
  if (!window.apartment) {
    reportStatus(["❗", "forma.bookingSettings.message.apartment"]);
    return;
  }
  if (!window.currency) {
    reportStatus(["❗", "forma.bookingSettings.message.currency"]);
    return;
  }
  const { maxGuest } = context.objectApartments[window.apartment];
  if (countAdultGuest + countChildren > maxGuest) {
    reportStatus(["❗", "forma.bookingSettings.message.maxGuest", ": ", maxGuest]);
    return;
  }
  const { maxChildren } = context.objectApartments[window.apartment];
  if (countChildren > maxChildren) {
    reportStatus(["❗", "forma.bookingSettings.message.maxChildren", ": ", maxChildren]);
    return;
  }

  const firstName = document.getElementById("firstName")?.value.trim() ?? "";
  const surname = document.getElementById("surname")?.value.trim() ?? "";
  const oneTimeCode = document.getElementById("oneTimeCode")?.value.trim() ?? "";
  const wishes = document.getElementById("wishes")?.value.trim() ?? "";

  if (!firstName || !surname) {
    reportStatus(["❗", "forma.bookingSettings.message.nameSurname"]);
    return;
  }

  if (!oneTimeCode) {
    reportStatus(["❗", "forma.bookingSettings.message.oneTimeCodeNotFilled"]);
    return;
  }

  await new Promise((r) => window.grecaptcha.enterprise.ready(r));
  const token = await window.grecaptcha.enterprise.execute(CommonData.getData("captchaSitekey"), { action: "BOOKING_SUBMIT" });

  const dataTemp = {
    action: "booking/createBooking",
    captcha: token,
    queryData: {
      0: {
        changed: 1,
        oneTimeCode: oneTimeCode,
        name: firstName,
        surname: surname,
        dateArrival: arrival,
        dateDeparture: departure,
        apartmentId: window.apartment,
        currencyId: window.currency,
        languageId: window.language,
        countAdultGuest: countAdultGuest,
        countChildren: countChildren,
        countAdditionalCleaning: countAdditionalCleaning,
        countAdditionalBedLinenChange: countAdditionalBedLinenChange,
        wishes: wishes,
      },
    },
  };

  const indicator = document.querySelector("#indicatorBook");
  try {
    indicator.classList.remove("indicator-book-none");
    const [result] = await api.safeLoad([api.send(dataTemp, "/src/GatewayPublicData.php")]);
    reportStatus(result);
  } finally {
    indicator.classList.add("indicator-book-none");
  }
};

const requestOneTimeCode = async () => {
  const guestEmail = document.getElementById("guestEmail")?.value.trim() ?? "";
  if (!guestEmail) {
    reportStatus(["❗", "forma.bookingSettings.message.emailNotSelected"]);
    return;
  }
  await new Promise((r) => window.grecaptcha.enterprise.ready(r));
  const token = await window.grecaptcha.enterprise.execute(CommonData.getData("captchaSitekey"), { action: "REQUEST_ONE_TIME_CODE" });
  const [phpFile, action] = ["/src/GatewayPublicData.php", "booking/requestOneTimeCode"];
  const dataTemp = {
    action: action,
    captcha: token,
    queryData: {
      guestEmail: guestEmail,
      language: window.language,
    },
  };
  const indicator = document.querySelector("#indicatorBook");
  try {
    indicator.classList.remove("indicator-book-none");
    const [result] = await api.safeLoad([api.send(dataTemp, phpFile)]);
    reportStatus(result);
  } finally {
    indicator.classList.add("indicator-book-none");
  }
};
