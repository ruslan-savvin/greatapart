import { localStoragePathGeneral, calendarPage } from "/js/admin/Constants.js";
import { getVarCss } from "/js/common/GeneralFunctions.js";
import { api } from "/js/common/ApiClient.js";
import { DynamicForm } from "/js/common/DynamicForm.js";
import { CommonData } from "/js/admin/CommonData.js";
import { scriptsArr } from "/js/admin/Constants.js";
import { translate } from "/js/common/Localization.js";

let objectLanguage = null;
let objectApartment = null;
const moduleName = "main";

document.getElementById(moduleName).onload = async function () {
  window.isModalWindowInitialized = true;
  let scriptLocal = document.createElement("script");
  scriptLocal.id = "Localization";
  scriptLocal.async = true;
  scriptLocal.type = "module";
  scriptLocal.src = "/js/common/Localization.js";
  document.body.appendChild(scriptLocal);
  const dataRequest1 = new DynamicForm();
  dataRequest1.callPhpLoader = ["/src/GatewayPublicData.php", "reference/notAuthorization/fetch"];
  dataRequest1.queryParams = {
    tables: ["languages"],
  };
  const data = {
    action: "user/checkSession",
  };
  const dataTemp = {
    action: "templates/modalWindow",
  };
  const loadingPromises1 = [dataRequest1.load(), api.send(data, "/src/GatewayPublicData.php"), api.send(dataTemp, "/src/GatewayPublicData.php")];
  const [, result, result2] = await api.safeLoad(loadingPromises1);
  window.modalTemplate = result2.data;
  objectLanguage = dataRequest1.inPutData;
  const languageDefault = Object.keys(objectLanguage).find((key) => objectLanguage[key].isDefault === 1);
  if (!languageDefault) {
    alert("Error: Default language is missing. Please set one to continue.");
    throw new Error("");
  }
  window.language = api.getLocalStorage(localStoragePathGeneral + ":filters:language");
  if (!objectLanguage?.[window.language]) {
    const availableLangs = Object.keys(objectLanguage || {});
    window.language = availableLangs[0] || languageDefault;
    api.setLocalStorage(localStoragePathGeneral + ":filters:language", window.language);
  }
  const flag = objectLanguage[window.language].flag;
  document.querySelector("#buttonNav31").classList.add("flag-" + flag);
  const script1 = document.createElement("script");
  script1.async = true;
  script1.type = "module";
  script1.src = "/js/common/Navigation.js";
  document.body.appendChild(script1);
  if (!result.data.authorized) {
    authorizationFailed();
    return;
  }
  const vw = document.documentElement.clientWidth;
  const breakpoint = getVarCss("--media-max-width");
  if (vw <= breakpoint) {
    /*@media (max-width: 990px) /css/adminPart/page.css --media-max-width /css/adminPart/constans.css*/
    window.column = 1;
  } else {
    window.column = 2;
  }
  await CommonData.getDataFromServer();
  window.environment = CommonData.getData("environment");
  objectApartment = CommonData.getData("objectApartments");
  let script = document.createElement("script");
  script.id = "MainMenu";
  script.async = true;
  script.type = "module";
  script.src = "/js/admin/MainMenu.js";
  document.body.appendChild(script);
  const apartmentDefault = Object.keys(objectApartment).find((key) => objectApartment[key].isDefault === 1);
  if (!apartmentDefault) {
    alert("Error: Default apartment is missing. Please set one to continue.");
    throw new Error("");
  }
  const apartmentGeneral = Object.keys(objectApartment).find((key) => objectApartment[key].isGeneral === 1);
  if (!apartmentGeneral) {
    alert("Error: General apartment is missing. Please set one to continue.");
    throw new Error("");
  }
  const apartmentId = api.getLocalStorage(localStoragePathGeneral + ":filters:apartmentId");
  window.apartmentId = apartmentGeneral === apartmentId ? "" : apartmentId;
  if (!objectApartment?.[apartmentId]) {
    const path = localStoragePathGeneral + ":filters:apartmentId";
    api.setLocalStorage(path, apartmentDefault);
    window.apartmentId = apartmentDefault;
  }
  document.querySelectorAll('[id^="apartmentName"]').forEach((el) => {
    el.textContent = objectApartment[window.apartmentId]["apartmentName"];
  });
  let favoritePage;
  const favoritePages = api.getLocalStorage(localStoragePathGeneral + ":filters:pages") || {};
  if (window.column === 1) {
    favoritePage = Object.keys(favoritePages).find((page) => favoritePages[page] === true);
  } else if (window.column === 2) {
    const calendarScript = scriptsArr.find(([, pages]) => pages.includes(calendarPage));
    injectScript(calendarScript[0]);
    favoritePage = Object.keys(favoritePages).find((page) => favoritePages[page] === true && page !== calendarPage);
  }
  const favoriteScriptEntry = scriptsArr.find(([, pages]) => pages.includes(favoritePage));
  const favoriteScriptId = favoriteScriptEntry ? favoriteScriptEntry[0] : null;
  document.querySelector("#indicatorBook").classList.remove("indicator-book-none");
  if (favoriteScriptId) {
    injectScript(favoriteScriptId);
    await new Promise((resolve) => setTimeout(resolve, 1000));
  }
  scriptsArr.forEach(([scriptId]) => {
    injectScript(scriptId);
  });
  translate(document.querySelectorAll("title[data-translate]"));
};

const injectScript = (scriptId) => {
  if (document.getElementById(scriptId)) {
    return;
  }
  const script = document.createElement("script");
  script.id = scriptId;
  script.type = "module";
  script.async = true;
  script.src = `/js/admin/${scriptId}.js`;
  document.body.appendChild(script);
};

const authorizationFailed = async () => {
  const scriptLogin = document.createElement("script");
  scriptLogin.id = "Authorization";
  scriptLogin.async = true;
  scriptLogin.type = "module";
  scriptLogin.dataset.pageName = "page11";
  scriptLogin.src = "/js/admin/Authorization.js";
  document.body.appendChild(scriptLogin);
  document.body.classList.add("auth-page");
};
