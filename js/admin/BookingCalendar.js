import { api } from "/js/common/ApiClient.js";
import { DynamicForm } from "/js/common/DynamicForm.js";
import { CommonData } from "/js/admin/CommonData.js";
import { StructureBookingCalendar } from "/js/admin/structureOfTables/StructureBookingCalendar.js";
import { reportStatus, getModuleName, translateAndShow } from "/js/common/GeneralFunctions.js";
import { modalWindow } from "/js/common/ModalWindow.js";
import { calendarPage } from "/js/admin/Constants.js";
import { translate } from "/js/common/Localization.js";

const context = {};

const moduleName = getModuleName(import.meta.url);
let pageName = [calendarPage];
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

let objectCurrencies = null;
let objectApartments = null;
let currencyCode = null;
let startMonth = null;
let startYear = null;
let objectCalendar = null;
let periodLength = null;

document.getElementById(moduleName).onload = async function () {
  objectCurrencies = CommonData.getData("objectCurrencies");
  const structureManager = new StructureBookingCalendar(context);
  const button = document.querySelector("#setData");
  button.__menuStorage = structureManager.init(1);
  const dropdown = document.querySelector("#dropdown");
  dropdown.addEventListener("click", (event) => actionClick2(event));
  objectApartments = CommonData.getData("objectApartments");
  currencyCode = Object.values(objectCurrencies).find((currency) => currency.baseWebsite === 1)?.currencySign; //currencyCode;
  const apart = objectApartments?.[window.apartmentId];
  periodLength = apart && apart.periodLength !== undefined ? Number(apart.periodLength) - 1 : 11;
  const today = new Date();
  const dbDate = new Date().toISOString().split("T")[0];
  startMonth = today.getMonth() + 1;
  startYear = today.getFullYear();
  const dataRequest1 = new DynamicForm();
  dataRequest1.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  dataRequest1.queryParams = {
    select: {
      0: { action: "+", prefix: "calendar", columns: "id,apartmentId,dateCalendar,price,minimumDays,closed" },
      1: {
        action: "+",
        prefix: "",
        columns: `CASE 
            WHEN b_out.id IS NOT NULL AND b_in.id IS NOT NULL THEN CONCAT(b_out.id, ':', b_in.id)
            WHEN b_out.id IS NOT NULL AND b_in.id IS NULL THEN CONCAT(b_out.id, ':0')
            WHEN b_out.id IS NULL AND b_in.id IS NOT NULL THEN CONCAT('0:', b_in.id)
            ELSE COALESCE(b_stay.id, 0)
          END AS bookingId`,
      },
    },
    tables: ["calendar", "bookings"],
    join: `LEFT JOIN bookings AS b_out 
             ON calendar.apartmentId = b_out.apartmentId 
             AND b_out.dateDeparture = calendar.dateCalendar 
             AND b_out.canceled IS NULL
           LEFT JOIN bookings AS b_in 
             ON calendar.apartmentId = b_in.apartmentId 
             AND b_in.dateArrival = calendar.dateCalendar 
             AND b_in.canceled IS NULL
           LEFT JOIN bookings AS b_stay 
             ON calendar.apartmentId = b_stay.apartmentId 
             AND calendar.dateCalendar > b_stay.dateArrival 
             AND calendar.dateCalendar < b_stay.dateDeparture 
             AND b_stay.canceled IS NULL`,
    where: `WHERE calendar.apartmentId IN (${window.apartmentId}) AND calendar.dateCalendar > '${dbDate}'`,
    buildMap: [["dateCalendar"], ["price", "bookingId", "minimumDays", "closed", "id", "apartmentId"]],
  };
  const loadingPromises = [dataRequest1.load()];
  await api.safeLoad(loadingPromises);
  objectCalendar = Object.fromEntries(
    Object.entries(dataRequest1.inPutData).map(([date, values]) => {
      const [year, month, day] = date.split("-");
      const newDate = `${day}-${month}-${year}`;
      return [newDate, values];
    }),
  );
  await setCalendar();
  pageName.forEach((page) => {
    const elementPage = document.querySelector("#" + page);
    elementPage.addEventListener("click", actionClick);
  });
  await translateAndShow(pageName);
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

export const setCalendar = async () => {
  if (periodLength <= 0) {
    reportStatus("table.calendar.inscription");
    return;
  }
  const containerCalendar = document.querySelector(".container-calendar");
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
};

const setData = (day, date, time, themes, container) => {
  if (!day) return newDay("", themes, "default", container);
  const dayData = objectCalendar[day];
  const dt = +day.split("-")[0];
  if (!dayData) return newDay(dt, themes, "default", container);
  const cell = newDay("", themes, "default", container);
  Object.assign(cell.dataset, { day, time });
  cell.__menuStorage = { context, menu: { action: "calendarDayClick" } };
  newDetails(cell, dt, themes, "default");
  const { bookingId: booked, minimumDays, price, closed } = dayData;
  renderBooking(cell, booked, themes);
  const addDetail = (val, prefix, color) =>
    newDetails(cell, `${prefix}${val}`, themes, val === 0 ? "red" : color).classList.add("calendar-font-style-italic");
  addDetail(minimumDays, "min ", "green");
  addDetail(price, `${currencyCode} `, "green");
  if (closed !== 0) newDetails(cell, "blocked", themes, "red").classList.add("calendar-font-style-italic");
};

const renderBooking = (cell, booked, theme) => {
  if (!booked || booked === "0" || booked === 0 || booked === "0:0") return;
  const parts = String(booked).split(":");
  const val1 = Number(parts[0]);
  const val2 = parts.length > 1 ? Number(parts[1]) : undefined;
  const addEntry = (text, color) => {
    const div = newDetails(cell, text, theme, color);
    div.classList.add("calendar-font-style-italic");
    return div;
  };
  if (val2 === undefined) {
    addEntry(`${val1}`, "yellow");
  } else if (val1 > 0 && val2 === 0) {
    addEntry(`${val1} x`, "yellow");
  } else if (val1 === 0 && val2 > 0) {
    addEntry(`→ ${val2}`, "yellow");
  } else if (val1 > 0 && val2 > 0) {
    addEntry(`${val1} x`, "yellow");
    addEntry(`→ ${val2}`, "yellow");
  }
};

const actionClick = (event) => {
  const microCell = event.target.closest(".calendar-micro-cell");
  const dayCell = event.target.closest(".calendar-day-cell");
  if (microCell || dayCell) {
    event.stopPropagation();
    const cell = dayCell ? dayCell : microCell.parentElement;
    const storage = cell.__menuStorage;
    if (storage && storage.context === context && storage.menu?.action === "calendarDayClick") {
      if (cell.dataset.dedicated !== undefined) {
        clearCalendar();
        return;
      }
      cell.dataset.dedicated = "";
      const elements = document.querySelectorAll("[data-dedicated");
      setPeriod(elements[0].dataset.time, elements[elements.length - 1].dataset.time);
    }
  }
};

const clearCalendar = () => {
  let elements = document.querySelectorAll("[data-time][data-dedicated");
  for (let element of elements) {
    delete element.dataset.dedicated;
    element.classList.add(element.__themes[0]);
    element.classList.remove(element.__themes[2]);
    const microCells = element.querySelectorAll(".calendar-micro-cell");
    for (let cell of microCells) {
      cell.style.color = getColor(cell.__themes[0], cell.dataset.condition);
    }
  }
};

const setPeriod = (min, max) => {
  const elements = document.querySelectorAll("[data-time]");
  const filtered = Array.from(elements).filter((el) => {
    return Number(el.dataset.time) >= min && Number(el.dataset.time) <= max;
  });
  for (let element of filtered) {
    const themes = element.__themes;
    element.classList.remove(themes[0]);
    element.classList.add(themes[2]);
    element.dataset.dedicated = "";
    const microCells = element.querySelectorAll(".calendar-micro-cell");
    for (let cell of microCells) {
      cell.style.color = getColor(themes[2], cell.dataset.condition);
    }
  }
};

const actionClick2 = async (event) => {
  const storage = event.target.__menuStorage;
  if (!storage || storage.context !== context) return;
  const action = storage.menu?.action;
  if (!action) return;
  const elements = document.querySelectorAll("[data-dedicated]");
  if (!elements.length) return reportStatus("forma.calendar.modalWindow.noDatesSelected");
  const mW = new modalWindow();
  if (action === "changeBasePrice") {
    mW.header = "forma.calendar.modalWindow.setBasePrice";
    mW.fields = {
      0: {
        type: "text",
        columnName: "forma.editor.price",
        nameFieldDatabase: ["price"],
        editorFieldNames: { price: "forma.editor.price" },
        editorType: { price: "input number" },
      },
    };
  } else if (action === "changeMinimumStayDays") {
    mW.header = "forma.calendar.modalWindow.setMinimumDays";
    mW.fields = {
      0: {
        type: "text",
        columnName: "forma.calendar.editor.minimumDays",
        nameFieldDatabase: ["minimumDays"],
        editorFieldNames: { minimumDays: "forma.calendar.editor.minimumDays" },
        editorType: { minimumDays: "input number" },
      },
    };
  } else if (action === "closeDate") {
    mW.header = "modalWindow.inscription.question";
    mW.fields = {
      0: {
        type: "text",
        columnName: "forma.calendar.modalWindow.dateIsClosed",
        nameFieldDatabase: ["closed"],
        enumeration: { closed: CommonData.enumYesNo },
        editorFieldNames: { closed: "forma.calendar.modalWindow.dateIsClosed" },
        editorType: { closed: "select" },
      },
    };
  }
  mW.buttons = ["global.button.yes", "global.button.no"];
  mW.setSettings();
  if (!(await mW.show())) return;
  const queryData = {};
  elements.forEach((el, i) => {
    const source = objectCalendar?.[el.dataset.day];
    queryData[i] = { id: source?.id, changed: 3, isUpdate: 1, ...mW.outPutData };
  });
  const data = {
    table: "calendar",
    action: "reference/authorization/save",
    queryData: queryData,
  };
  const loadingPromises = [api.send(data, "/src/GatewayAuthorizedData.php")];
  const [result] = await api.safeLoad(loadingPromises);
  document.querySelector("#indicatorBook").classList.remove("indicator-book-none");
  reportStatus(result);
};
