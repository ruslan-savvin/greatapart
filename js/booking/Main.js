import { localStoragePathGeneral, scriptsArr } from "/js/booking/Constants.js";
import { getVarCss } from "/js/common/GeneralFunctions.js";
import { api } from "/js/common/ApiClient.js";
import { CommonData } from "/js/booking/CommonData.js";
import { translate } from "/js/common/Localization.js";

const moduleName = "main";

document.getElementById(moduleName).onload = async function () {
  const params = new URLSearchParams(window.location.search);

  window.currency = api.getLocalStorage(localStoragePathGeneral + ":variableValues:currency");
  if (!window.currency) {
    window.currency = 3; //USD
    api.setLocalStorage(localStoragePathGeneral + ":variableValues:currency", window.currency);
  }
  window.apartment = params.get("apartmentId");

  window.language = api.getLocalStorage(localStoragePathGeneral + ":variableValues:language");
  if (!window.language) {
    window.language = params.get("languageId");
    if (window.language) {
      api.setLocalStorage(localStoragePathGeneral + ":variableValues:language", window.language);
    }
  }
  if (!window.language) {
    const h1 = document.createElement("h1");
    h1.textContent = "No language selected";
    document.body.innerHTML = "";
    document.body.appendChild(h1);
    return;
  }
  if (!window.apartment) {
    const h1 = document.createElement("h1");
    h1.textContent = "No apartment selected";
    document.body.innerHTML = "";
    document.body.appendChild(h1);
    return;
  }

  const firstName = api.getLocalStorage(localStoragePathGeneral + ":variableValues:firstName");
  document.querySelector("#firstName").value = firstName;
  const surname = api.getLocalStorage(localStoragePathGeneral + ":variableValues:surname");
  document.querySelector("#surname").value = surname;
  const guestEmail = api.getLocalStorage(localStoragePathGeneral + ":variableValues:guestEmail");
  document.querySelector("#guestEmail").value = guestEmail;
  const oneTimeCode = api.getLocalStorage(localStoragePathGeneral + ":variableValues:oneTimeCode");
  document.querySelector("#oneTimeCode").value = oneTimeCode;
  const wishes = api.getLocalStorage(localStoragePathGeneral + ":variableValues:wishes");
  document.querySelector("#wishes").value = wishes;

  await CommonData.getDataFromServer();
  window.environment = CommonData.getData("environment");
  window.isModalWindowInitialized = true;
  const objectLanguages = CommonData.getData("objectLanguages");
  const objectCurrencies = CommonData.getData("objectCurrencies");
  const objectApartments = CommonData.getData("objectApartments");
  const dataTemp = {
    action: "templates/modalWindow",
  };
  const loadingPromises = [api.send(dataTemp, "/src/GatewayPublicData.php")];
  const [result] = await api.safeLoad(loadingPromises);
  window.modalTemplate = result.data;

  let scriptLocal = document.createElement("script");
  scriptLocal.id = "Localization";
  scriptLocal.async = true;
  scriptLocal.type = "module";
  scriptLocal.src = `/js/common/Localization.js`;
  document.body.appendChild(scriptLocal);

  const flag = objectLanguages[window.language].flag;
  document.querySelector("#buttonNav31").classList.add("flag-" + flag);

  const currencyCode = objectCurrencies[window.currency].currencyCode;
  document.querySelector("#buttonNav20").classList.add("currency-" + currencyCode.toLowerCase());
  document.querySelector("#buttonNav21").textContent = currencyCode;

  const script1 = document.createElement("script");
  script1.async = true;
  script1.type = "module";
  script1.src = `/js/common/Navigation.js`;
  document.body.appendChild(script1);
  const vw = document.documentElement.clientWidth;
  const breakpoint = getVarCss("--media-max-width");
  document.querySelector("#apartmentTitle1").textContent = objectApartments[window.apartment].apartmentName;
  document.querySelector("#apartmentTitle2").textContent = objectApartments[window.apartment].apartmentName;
  if (vw <= breakpoint) {
    /*@media (max-width: 990px) /css/adminPart/booking.css --media-max-width /css/adminPart/constans.css*/
    window.column = 1;
    const backToBookingBtn = document.getElementById("backToBookingBtn");
    backToBookingBtn.classList.remove("btn-hidden");

    const backToCalendarBtn = document.getElementById("backToCalendarBtn");
    backToCalendarBtn.classList.remove("btn-hidden");
  } else {
    window.column = 2;
    document.querySelector("#apartmentTitle2").style.display = "none";
    document.querySelector("#fieldsetTitleDateArrival2").style.display = "none";
  }
  let script = document.createElement("script");
  script.id = "MainMenu";
  script.async = true;
  script.type = "module";
  script.src = `/js/booking/MainMenu.js`;
  document.body.appendChild(script);

  injectScript(scriptsArr.pageCalendar);
  injectScript(scriptsArr.page0);

  const favoritePages = api.getLocalStorage(localStoragePathGeneral + ":filters:pages") || {};
  const page0 = document.getElementById("page0");
  const pageCalendar = document.getElementById("pageCalendar");

  if (window.column === 1) {
    if (favoritePages.page0 && !favoritePages.pageCalendar) {
      page0?.classList.remove("page-hidden");
    } else {
      pageCalendar?.classList.remove("page-hidden");
    }
  } else {
    page0?.classList.remove("page-hidden");
    pageCalendar?.classList.remove("page-hidden");
  }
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
  script.src = `/js/booking/${scriptId}.js`;
  document.body.appendChild(script);
};
