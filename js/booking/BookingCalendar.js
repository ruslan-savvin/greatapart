import { api } from "/js/common/ApiClient.js";
import { reportStatus, getModuleName } from "/js/common/GeneralFunctions.js";
import { calendarPage, localStoragePathGeneral } from "/js/booking/Constants.js";
import { translate } from "/js/common/Localization.js";
import { CommonData } from "/js/booking/CommonData.js";

const colorPalette = {
  // Dark Theme (Background: #373737)
  "calendar-dark-theme": {
    red: "#FF5F5F", // Light neon red
    green: "#33FF33", // Bright green
    yellow: "#FFFF00", // Pure yellow
    default: "#FFFFFF", // White
  },
  // Light Theme (Background: #FFFFFF)
  "calendar-light-theme": {
    red: "#C00000", // Deep red
    green: "#007000", // Forest green
    yellow: "#f5b904", // Mustard yellow (high contrast on white)
    default: "#000000", // Black
  },
  // Dedicated Cell (Background: #1A237E - Saturated Deep Blue)
  "calendar-dedicated-theme": {
    red: "#FF1744", // Electric red (vibrant & visible)
    green: "#00E676", // Spring neon green
    yellow: "#FFEA00", // Accent yellow
    default: "#FFFFFF", // White
  },
};

const context = {};
const moduleName = getModuleName(import.meta.url);
let pageName = [calendarPage];
let startMonth = null;
let startYear = null;
let periodLength = 0;
let objectCalendar = null;
let currencyCode = null;
let currencyExchangeRates = 1;

document.getElementById(moduleName).onload = async function () {
  const today = new Date();
  const dbDate = new Date().toISOString().split("T")[0];
  startMonth = today.getMonth() + 1;
  startYear = today.getFullYear();
  const [phpFile, action] = ["/src/GatewayPublicData.php", "reference/notAuthorization/fetch"];
  const data1 = {
    action: action,
    dbDate: dbDate,
    apartmentId: window.apartment,
    queryParams: { tables: ["booking"] },
  };
  const data2 = {
    action: action,
    queryParams: { tables: ["apartments"] },
  };

  const [result1, result2] = await api.safeLoad([api.send(data1, phpFile), api.send(data2, phpFile)]);
  const objectApartments = result2["data"];
  const apart = objectApartments?.[window.apartment];
  periodLength = Number(apart.periodLength) - 1;

  objectCalendar = Object.fromEntries(
    Object.entries(result1["data"]).map(([date, values]) => {
      const [year, month, day] = date.split("-");
      const newDate = `${day}-${month}-${year}`;
      return [newDate, values];
    }),
  );
  await setCalendar();
  pageName.forEach(() => {
    const elementPage = document.querySelector(".container-calendar");
    elementPage.addEventListener("click", actionClick);
  });
  const items = document.querySelectorAll("#" + pageName + " [data-translate]");
  await translate(items);
  document.querySelector("#indicatorBook").classList.add("indicator-book-none");
};

const newDay = (data, themes, condition, containerCalendarMonth) => {
  const calendarDay = document.createElement("div");
  calendarDay.classList.add("calendar-day-cell", themes[0]);
  calendarDay.style.color = getColor(themes[0], condition);
  calendarDay.__themes = themes;
  calendarDay.dataset.condition = condition;
  calendarDay.textContent = data;
  containerCalendarMonth.appendChild(calendarDay);
  return calendarDay;
};

const newDetails = (cell, data, themes, condition) => {
  const div = document.createElement("div");
  div.classList.add("calendar-micro-cell");
  div.style.color = getColor(themes[0], condition);
  div.__themes = themes;
  div.dataset.condition = condition;
  div.textContent = data;
  cell.appendChild(div);
  return div;
};

const getColor = (theme, condition) => {
  return colorPalette[theme][condition];
};

const setData = (day, date, time, themes, container) => {
  if (!day) return newDay("", themes, "default", container);
  const dayData = objectCalendar[day];
  const dt = +day.split("-")[0];
  if (!dayData) return newDay(dt, themes, "default", container);
  const cell = newDay("", themes, "default", container);
  const { available, price, minimumDays } = dayData;
  const avail = String(available);
  const isFreeNight = avail === "1" || avail === "2" || avail === "3";

  Object.assign(cell.dataset, { day, time, available: avail, minDays: minimumDays });

  cell.__menuStorage = { context, menu: { action: "calendarDayClick" } };
  newDetails(cell, dt, themes, isFreeNight ? "default" : "red");
  const addDetail = (val, prefix, color) =>
    newDetails(cell, `${prefix}${val}`, themes, !isFreeNight || Number(val) === 0 ? "red" : color).classList.add("calendar-font-style-italic");
  const raw = Math.floor(Number(price) * currencyExchangeRates);
  addDetail(raw, `${currencyCode} `, "green");
};

const newMonth = (themes, condition, containerCalendarMonth) => {
  const calendarMonth = document.createElement("div");
  calendarMonth.classList.add("calendar-month-cell", themes[0]);
  calendarMonth.style.color = getColor(themes[0], condition);
  calendarMonth.dataset.condition = condition;
  containerCalendarMonth.appendChild(calendarMonth);
  return calendarMonth;
};

const newWeek = (themes, condition, containerCalendarMonth) => {
  const calendarWeek = document.createElement("div");
  calendarWeek.classList.add("calendar-week-cell", themes[0]);
  calendarWeek.style.color = getColor(themes[0], condition);
  calendarWeek.dataset.condition = condition;
  containerCalendarMonth.appendChild(calendarWeek);
  return calendarWeek;
};

export const setCalendar = async () => {
  if (periodLength <= 0) {
    reportStatus("table.calendar.inscription");
    return;
  }
  currencyCode = CommonData.getData("objectCurrencies")[window.currency].currencySign;
  currencyExchangeRates = CommonData.getData("objectCurrencies")[window.currency].currencyExchangeRates;

  const containerCalendar = document.querySelector(".container-calendar");
  const selectedTimes = Array.from(document.querySelectorAll("[data-time][data-dedicated]")).map((el) => Number(el.dataset.time));
  let savedMin = null;
  let savedMax = null;

  if (selectedTimes.length) {
    savedMin = Math.min(...selectedTimes);
    savedMax = Math.max(...selectedTimes);
  }

  containerCalendar.innerHTML = "";
  const baseThemes = ["calendar-dark-theme", "calendar-light-theme", "calendar-dedicated-theme"];
  let dateCursor = new Date(startYear, startMonth - 1, 1);

  const mockElement = {
    tagName: "DIV",
    dataset: { translate: "['table.calendar.cellLabel.months', 'table.calendar.cellLabel.weekdays']" },
    textContent: "",
    querySelector() {
      return null;
    },
    set innerHTML(val) {
      this.textContent = val;
    },
  };
  await translate([mockElement]);
  const matches = mockElement.textContent.match(/\[[^\]]+\]/g);
  const monthsArray = JSON.parse(matches[0]);
  const weekdaysArray = JSON.parse(matches[1]);

  for (let k = 0; k <= periodLength; k++) {
    const m = dateCursor.getMonth() + 1;
    const y = dateCursor.getFullYear();
    const containerCalendarMonth = document.createElement("div");
    containerCalendarMonth.classList.add("container-calendar-month");
    const themes = k % 2 === 0 ? baseThemes : [baseThemes[1], baseThemes[0], baseThemes[2]];
    containerCalendarMonth.classList.add("container-" + themes[0]);
    const calendarMonth = newMonth(themes, "default", containerCalendarMonth);
    calendarMonth.textContent = monthsArray[m - 1] + " " + y;
    containerCalendar.appendChild(containerCalendarMonth);
    for (let i = 1; i <= 7; i++) {
      newWeek(themes, "default", containerCalendarMonth).textContent = weekdaysArray[i - 1];
    }
    const firstDay = new Date(y, m - 1, 1).getDay() || 7;
    const daysInMonth = new Date(y, m, 0).getDate();
    const totalCellsNeeded = Math.ceil((daysInMonth + (firstDay - 1)) / 7) * 7;
    let dayCounter = 1 - (firstDay - 1);
    for (let totalCells = 0; totalCells < totalCellsNeeded; totalCells++) {
      let dayStr = null,
        dayObj = null,
        timestamp = null;
      if (dayCounter >= 1 && dayCounter <= daysInMonth) {
        dayObj = new Date(y, m - 1, dayCounter);
        timestamp = dayObj.getTime();
        dayStr = `${dayCounter.toString().padStart(2, "0")}-${m.toString().padStart(2, "0")}-${y}`;
      }
      setData(dayStr, dayObj, timestamp, themes, containerCalendarMonth);
      dayCounter++;
    }
    dateCursor.setMonth(dateCursor.getMonth() + 1);
  }
  if (savedMin !== null && savedMax !== null) {
    setPeriod(savedMin, savedMax);
  }
};

const actionClick = (event) => {
  const microCell = event.target.closest(".calendar-micro-cell");
  const dayCell = event.target.closest(".calendar-day-cell");
  if (!microCell && !dayCell) {
    clearCalendar();
    return;
  }
  event.stopPropagation();
  const cell = dayCell ? dayCell : microCell.parentElement;
  const storage = cell.__menuStorage;
  if (!storage || storage.context !== context || storage.menu?.action !== "calendarDayClick") {
    clearCalendar();
    return;
  }
  const avail = cell.dataset.available;
  const selected = document.querySelectorAll("[data-time][data-dedicated]");

  if (avail === "0" || cell.dataset.dedicated !== undefined) {
    clearCalendar();
    return;
  }
  if (selected.length === 0) {
    if (avail === "3") {
      clearCalendar();
      return;
    }
    setPeriod(cell.dataset.time, cell.dataset.time);
  } else {
    const times = Array.from(selected).map((el) => Number(el.dataset.time));
    times.push(Number(cell.dataset.time));
    const min = Math.min(...times);
    const max = Math.max(...times);
    setPeriod(min, max);
  }
};

const clearCalendar = async () => {
  const elements = document.querySelectorAll("[data-time][data-dedicated]");
  for (const element of elements) {
    delete element.dataset.dedicated;
    element.classList.remove(element.__themes[2], "calendar-day-departure");
    element.classList.add(element.__themes[0]);
    const microCells = element.querySelectorAll(".calendar-micro-cell");
    for (const cell of microCells) {
      cell.style.color = getColor(cell.__themes[0], cell.dataset.condition);
    }
  }
  const { setBookingDates, getBookingPreviewCost } = await import("/js/booking/BookingPage.js");
  document.querySelector("#titleDateArrival2").value = "";
  setBookingDates(null, null, 0, 0);
  getBookingPreviewCost();
};

const setPeriod = async (min, max) => {
  const elements = document.querySelectorAll("[data-time]");
  const filtered = Array.from(elements).filter((el) => {
    const t = Number(el.dataset.time);
    return t >= Number(min) && t <= Number(max);
  });
  if (filtered.length === 0) return;

  const hasUnavailable = filtered.some((el, idx) => {
    const avail = el.dataset.available;
    const isFirst = idx === 0;
    const isLast = filtered.length > 1 && idx === filtered.length - 1;

    if (isFirst) return avail !== "1" && avail !== "2";
    if (isLast) return avail !== "1" && avail !== "3";
    return avail !== "1";
  });
  if (hasUnavailable) {
    clearCalendar();
    return;
  }

  const nights = filtered.length - 1;
  const minDays = Number(filtered[0].dataset.minDays);
  if (nights > 0 && nights < minDays) {
    clearCalendar();
    reportStatus(["forma.calendar.editor.minimumDays", ": ", minDays]);
    return;
  }

  filtered.forEach((element, index) => {
    const themes = element.__themes;
    const isDeparture = filtered.length > 1 && index === filtered.length - 1;
    element.classList.remove(themes[0], themes[2], "calendar-day-departure");
    if (isDeparture) {
      element.classList.add(themes[0], "calendar-day-departure");
    } else {
      element.classList.add(themes[2]);
    }
    element.dataset.dedicated = "";
    const microCells = element.querySelectorAll(".calendar-micro-cell");
    for (const cell of microCells) {
      const textTheme = isDeparture && themes[0] === "calendar-dark-theme" ? themes[0] : themes[2];
      cell.style.color = getColor(textTheme, cell.dataset.condition);
    }
  });

  const dateArrival = filtered[0].dataset.day;
  const dateDeparture = filtered.length > 1 ? filtered[filtered.length - 1].dataset.day : null;
  const { setBookingDates, getBookingPreviewCost } = await import("/js/booking/BookingPage.js");
  setBookingDates(dateArrival, dateDeparture, nights, minDays);
  getBookingPreviewCost();
  document.querySelector("#titleDateArrival2").value = [dateArrival, dateDeparture]
    .map((date) => (typeof date === "string" ? date.trim() : ""))
    .filter(Boolean)
    .join(" — ");
};
