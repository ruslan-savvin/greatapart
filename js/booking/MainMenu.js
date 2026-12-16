import { StructureMainMenu } from "/js/booking/structureOfTables/StructureMainMenu.js";
import { localStoragePathGeneral } from "/js/booking/Constants.js";
import { api } from "/js/common/ApiClient.js";
import { CommonData } from "/js/booking/CommonData.js";
import { getModuleName } from "/js/common/GeneralFunctions.js";
import { translate } from "/js/common/Localization.js";

const context = {};
const moduleName = getModuleName(import.meta.url);
document.querySelector("#" + moduleName).onload = async function () {
  context["objectLanguages"] = CommonData.getData("objectLanguages");
  context["objectCurrencies"] = CommonData.getData("objectCurrencies");
  const navButtons = [];
  const button2 = document.querySelector("#buttonNav2");
  const button3 = document.querySelector("#buttonNav3");
  if (button2) navButtons.push(button2);
  if (button3) navButtons.push(button3);
  const structureMainMenu = new StructureMainMenu();
  button2.__menuStorage = structureMainMenu.init(2, context);
  button2.querySelectorAll("*").forEach((el) => {
    el.__menuStorage = button2.__menuStorage;
  });
  button3.__menuStorage = structureMainMenu.init(3, context);
  button3.querySelectorAll("*").forEach((el) => {
    el.__menuStorage = button3.__menuStorage;
  });
  applyResponsiveStyles(navButtons);
  const dropdown = document.querySelector("#dropdown");
  dropdown.addEventListener("click", (e) => actionClick(e));

  const newItems = document.querySelector("nav").querySelectorAll("[data-translate]");
  await translate(newItems);
  const hiddenElements = document.querySelectorAll(".nav-div-hidden");
  hiddenElements.forEach((el, index) => {
    el.classList.remove("nav-div-hidden");
    el.style.transitionDelay = `${index * 0.1}s`;
  });
};

const applyResponsiveStyles = (buttons) => {
  const vw = document.documentElement.clientWidth;
  const rootStyle = getComputedStyle(document.documentElement);
  const breakpoint = parseInt(rootStyle.getPropertyValue("--media-max-width")) || 990;
  buttons.forEach((btn, index) => {
    if (vw <= breakpoint) {
      btn.style.top = `calc(var(--header-h) + ${index} * var(--nav-item-h))`;
      btn.classList.add("dropdown-content", "dropdown-content-nav");
      btn.classList.remove("nav-div");
      btn.style.setProperty("--nav-bg", "var(--background-color-nav)");
    } else {
      btn.classList.remove("dropdown-content", "dropdown-content-nav");
      btn.classList.add("nav-div");
      btn.style.top = "";
    }
  });
};
const actionClick = (event) => {
  const storage = event.target.__menuStorage ? event.target.__menuStorage : event.target.parentElement.__menuStorage;
  if (!storage || storage.context !== context) return;
  if (storage.settings.type === "splitButton") return;
  const menu = storage.menu;
  if (menu.action === "changeCurrency") {
    changeCurrency(menu.value);
    return;
  }
  if (menu.action === "changeLanguage") {
    changeLanguage(menu.value);
    return;
  }
};

const changeCurrency = async (id) => {
  window.currency = id;
  api.setLocalStorage(localStoragePathGeneral + ":variableValues:currency", window.currency);
  const currencyCode = context["objectCurrencies"][window.currency].currencyCode;
  Object.values(context["objectCurrencies"]).forEach((item) => {
    document.querySelector("#buttonNav20").classList.remove("currency-" + item.currencyCode.toLowerCase());
  });
  document.querySelector("#buttonNav20").classList.add("currency-" + currencyCode.toLowerCase());
  document.querySelector("#buttonNav21").textContent = currencyCode;
  const { setCalendar } = await import("/js/booking/BookingCalendar.js");
  setCalendar();
};

const changeLanguage = async (id) => {
  Object.values(context["objectLanguages"]).forEach((item) => {
    document.querySelector("#buttonNav31").classList.remove(`flag-${item.flag}`);
  });
  const flag = context["objectLanguages"][id]?.flag;
  document.querySelector("#buttonNav31").classList.add(`flag-${flag}`);
  window.language = id;
  api.setLocalStorage(localStoragePathGeneral + ":variableValues:language", window.language);
  translate(document.querySelectorAll("[data-translate]"));
  const { setCalendar } = await import("/js/booking/BookingCalendar.js");
  setCalendar();
};

window.addEventListener("visibilitychange", function () {
  api.setLocalStorage(localStoragePathGeneral + ":filters:pages", "");
  const elements = document.querySelectorAll(".page:not(.page-hidden)");
  for (let element of elements) {
    api.setLocalStorage(localStoragePathGeneral + ":filters:pages:" + element.id, true);
  }
  const firstName = document.querySelector("#firstName").value;
  api.setLocalStorage(localStoragePathGeneral + ":variableValues:firstName", firstName);
  const surname = document.querySelector("#surname").value;
  api.setLocalStorage(localStoragePathGeneral + ":variableValues:surname", surname);
  const guestEmail = document.querySelector("#guestEmail").value;
  api.setLocalStorage(localStoragePathGeneral + ":variableValues:guestEmail", guestEmail);
  const oneTimeCode = document.querySelector("#oneTimeCode").value;
  api.setLocalStorage(localStoragePathGeneral + ":variableValues:oneTimeCode", oneTimeCode);
  const wishes = document.querySelector("#wishes").value;
  api.setLocalStorage(localStoragePathGeneral + ":variableValues:wishes", wishes);
});
