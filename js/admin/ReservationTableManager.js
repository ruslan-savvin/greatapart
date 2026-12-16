import { scriptsArr } from "/js/admin/Constants.js";
import { StructureReservationTableManager } from "/js/admin/structureOfTables/StructureReservationTableManager.js";
import { TableManagement } from "/js/common/TableManagement.js";
import { api } from "/js/common/ApiClient.js";
import { getModuleName, reportStatus, translateAndShow } from "/js/common/GeneralFunctions.js";
import { modalWindow } from "/js/common/ModalWindow.js";
import { CommonData } from "/js/admin/CommonData.js";
import { translate } from "/js/common/Localization.js";

const context = {};
const moduleName = getModuleName(import.meta.url);
const objectApartment = CommonData.getData("objectApartments");
let isPaymentSystemUsed = false;
let pageName = scriptsArr.find((item) => item[0] === moduleName)[1];
document.getElementById(moduleName).onload = async function () {
  const tableStructure = new StructureReservationTableManager(context);
  const table = new TableManagement();
  const where = `WHERE bookings.completed {DATA_HERE/bookings.completed} AND bookings.apartmentId IN (${window.apartmentId})`;
  table.queryParams = {
    select: {
      0: {
        action: "+",
        prefix: "bookings",
        columns: `apartmentId, canceled, countNights, wishes, amount,  
           currencyId, countAdultGuest, countChildren, reasonCancellation,
           completed, bookingNumberChannelManager, reservationSource, commission, country,
           countAdditionalCleaning, countAdditionalBedLinenChange, baseAmount, total_paid, total_held, balance_to_pay * -1 AS balance_to_pay,
           correction, id, isDelete, rate, currencyBaseId,name,surname,languageId,telegram,viber,email`,
      },
      1: {
        action: "+",
        prefix: "",
        columns: `DATE_FORMAT(dateBooking, '%d-%m-%Y') AS dateBooking,DATE_FORMAT(dateBooking, '%H:%i:%s') AS timeBooking, 
           DATE_FORMAT(bookings.datePayment, '%d-%m-%Y') AS datePayment, DATE_FORMAT(bookings.dateCancellation, '%d-%m-%Y') AS dateCancellation,DATE_FORMAT(bookings.dateArrival, '%d-%m-%Y') AS dateArrival, 
           DATE_FORMAT(bookings.dateDeparture, '%d-%m-%Y') AS dateDeparture`,
      },
    },
    tables: ["bookings"],
    where: where,
  };
  table.setTableNode("bookings");
  table.topOffset = 35;
  const dateBooking = new Date("2026-08-05").toISOString().split("T")[0].split("-").reverse().join("-");
  const timeBooking = new Date().toTimeString().slice(0, 8);
  table.additionalInfo = {
    apartmentId: window.apartmentId,
    iSchannelCallback: false,
    reservationSource: 2,
    completed: 0,
    dateBooking: dateBooking,
    timeBooking: timeBooking,
    id: "",
    amount: 0,
    rate: 0,
    baseAmount: 0,
    currencyBaseId: "",
    correction: 0,
    total_held: 0,
    total_paid: 0,
    datePayment: "",
    balance_to_pay: 0,
    canceled: "",
    dateCancellation: "",
    reasonCancellation: 0,
    countNights: 0,
    bookingNumberChannelManager: "",
    usedTemplates: "",
  };

  const keysToIgnore = [
    "completed",
    "dateBooking",
    "timeBooking",
    "amount",
    "rate",
    "baseAmount",
    "currencyBaseId",
    "correction",
    "total_held",
    "total_paid",
    "datePayment",
    "balance_to_pay",
    "canceled",
    "dateCancellation",
    "reasonCancellation",
    "countNights",
    "bookingNumberChannelManager",
    "usedTemplates",
  ];

  table.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  table.callPhpSave = ["/src/GatewayAuthorizedData.php", "bookings/createEditBooking"];
  table.savingSettings = {
    ignoredKeys: {
      edit: ["filterData"],
      add: ["filterData", "id", ...keysToIgnore],
    },
  };

  table.tableFields = tableStructure.init(1);
  table.refresh = false;
  table.menuFilter = tableStructure.init(4, table.objectId);
  table.callBackAction = callBackAction;
  table.callbackCellRender = callbackCellRender;

  const [phpFile, action] = ["/src/GatewayAuthorizedData.php", "bookings/isPaymentSystemUsed"];
  const data = {
    action: action,
  };
  const loadingPromises = [table.loadData(), api.send(data, phpFile)];
  const [, result] = await api.safeLoad(loadingPromises);
  isPaymentSystemUsed = result.data.isPaymentSystemUsed;
  await translateAndShow(pageName);
};

const callbackCellRender = async (data) => {
  const fieldDatabaseArray = data?.tableFields?.nameFieldDatabase;
  if (Array.isArray(fieldDatabaseArray) && fieldDatabaseArray.includes("canceled")) {
    const canceled = data.inPutData?.[data.row]?.canceled;
    if (canceled) {
      const originalTranslate = data.cell.dataset.translate;
      const originalText = data.cell.textContent;

      data.cell.innerHTML = "";
      data.cell.removeAttribute("data-translate"); // Прибираємо локалізацію з головного контейнера
      data.cell.classList.add("stamped-container");

      const valueCell = document.createElement("div");
      valueCell.classList.add("cell-base-value");
      if (originalTranslate) {
        valueCell.dataset.translate = originalTranslate; // Повертаємо масив локалізації дати
      } else {
        valueCell.textContent = originalText;
      }
      data.cell.appendChild(valueCell);

      const stampCell = document.createElement("div");
      stampCell.classList.add("stamp-text");
      stampCell.dataset.translate = "table.bookings.col.canceled"; // Окрема локалізація штампу
      data.cell.appendChild(stampCell);
    }
  }
};

const callBackAction = async (data) => {
  // Called from the table object
  const action = data.menu.action;
  if (!action || action === "onAfterTableCreate") return;
  if (action === "onBeforeTableCreate") {
    return;
  }
  if (data.menu.action === "newTableOpen") {
    newTableOpen(data);
    return true;
  }
  if (data.menu.action === "openReceiptPdf") {
    const dataTemp = {};
    dataTemp.action = "bookings/openReceiptPdf";
    const row = data.menu.row;
    const inPutData = data.context.inPutData;
    dataTemp.queryData = {
      0: {
        id: inPutData[row].id,
      },
    };
    const result = await getDate(dataTemp);
    const blobUrl = URL.createObjectURL(result);
    window.open(blobUrl, "_blank");
  }
  if (data.menu.action === "sendReceipt") {
    const dataTemp = {};
    dataTemp.action = "bookings/sendReceipt";
    const row = data.menu.row;
    const inPutData = data.context.inPutData;
    dataTemp.queryData = {
      0: {
        id: inPutData[row].id,
      },
    };
    const result = await getDate(dataTemp);
    reportStatus(result);
    return;
  }
  const actions = ["cancelBooking", "sendMessage", "sendInvoice", "sendConfirmation", "addPayment"];
  if (!actions.includes(action)) {
    return;
  }

  const mW = new modalWindow();
  mW.action = action;
  mW.row = data.menu.row;
  mW.parent = context; // Once finished, context.onModalResolve will be called context.onModalResolve
  mW.buttons = ["global.button.yes", "global.button.no"];
  if (action === "sendMessage" || action === "sendInvoice") {
    mW.header = "modalWindow.inscription.sendingMail";
  } else {
    mW.header = "modalWindow.inscription.changeData";
  }
  mW.inPutData = data.context.inPutData;
  mW.fields = data.context.tableFields;
  mW.setSettings();

  if (action === "addPayment" && isPaymentSystemUsed < 1) {
    const button = document.querySelector("#inputModal_paymentType")?.previousElementSibling;
    const menu = button.__menuStorage.menu;
    for (const key in menu) {
      if (menu[key]?.label !== "enumeration.paymentType.cash") {
        delete menu[key];
      }
    }
  }

  if (!(await mW.show())) return;

  const dataTemp = {};
  if (action === "cancelBooking") {
    dataTemp.action = "bookings/cancelBooking";
    const inPutData = data.context.inPutData;
    const row = data.menu.row;
    dataTemp.queryData = {
      0: {
        reasonCancellation: mW.outPutData.reasonCancellation,
        id: inPutData[row].id,
        iSchannelCallback: false,
      },
    };
  } else if (action === "sendMessage" || action === "sendInvoice") {
    const inPutData = data.context.inPutData;
    const row = data.menu.row;
    const selectSubject = document.querySelector("#inputModal_selectSubject");
    if (selectSubject.dataset.translate === "enumeration.guestNotification.bookingConfirmation") {
      dataTemp.action = "bookings/sendConfirmation";
    } else if (selectSubject.dataset.translate === "enumeration.guestNotification.invoiceForPayment") {
      dataTemp.action = "bookings/invoice";
    } else {
      dataTemp.action = "bookings/sendMessage";
    }
    dataTemp.queryData = {
      0: {
        message: mW.outPutData.notification,
        subject: mW.outPutData.subject,
        id: inPutData[row].id,
      },
    };
  } else if (action === "addPayment") {
    mW.outPutData.invoiceId = data.context.additionalInfo.parentId;
    data.context.inPutData.push(mW.outPutData);
    data.context.isChange = true;
    data.context.updateStatus();
    data.context.refreshTable();
    return;
  } else {
    return;
  }
  const result = await getDate(dataTemp);
  reportStatus(result);
};

context.onModalResolve = async (data) => {
  // Handles click events inside the modal window opened during the callBackAction procedure
  if (data.action === "sendMessage" || data.action === "sendInvoice") {
    const subject = document.querySelector("#inputModal_subject");
    const message = document.querySelector("#inputModal_notification");
    const selectSubject = document.querySelector("#inputModal_selectSubject");
    const usedTemplates = document.querySelector("#inputModal_usedTemplates");
    selectSubject.dataset.translate = data.value;

    const row = data.context?.row;
    const rowData = data.context?.inPutData?.[row] || {};
    const apartment = objectApartment[window.apartmentId]?.["apartmentName"] || "";
    const name = (rowData.name || rowData.surname || "").trim();
    const languageId = rowData.languageId;
    const apartmentId = rowData.apartmentId;
    const date = rowData.dateDeparture;
    const time = objectApartment[window.apartmentId]?.checkOutTime || "";

    if (data.value === "enumeration.guestNotification.bookingConfirmation") {
      subject.dataset.translate = "['enumeration.guestNotification.autoGeneratedSubject']";
      message.dataset.translate = "['enumeration.guestNotification.autoGeneratedMessage']";
      usedTemplates.textContent = [
        "templates.booking.confirmation.greeting",
        "apartments.individualTranslations.nameAdmin",
        "apartments.individualTranslations.description",
      ].join("\n");
    } else if (data.value === "enumeration.guestNotification.checkInInstructions") {
      const span1 = document.createElement("span");
      const span2 = document.createElement("span");
      span1.dataset.translate = `['apartments.checkInInstructions.subject','${apartment}']`;
      span2.dataset.translate = `['apartments.individualTranslations.checkInInstructions.message','${name}','apartments.individualTranslations.nameAdmin']`;
      await translate([span1], languageId, 1);
      await translate([span2], languageId, apartmentId);
      subject.value = span1.textContent;
      message.value = span2.textContent;
      usedTemplates.textContent = [
        "apartments.checkInInstructions.subject",
        "apartments.individualTranslations.nameAdmin",
        "apartments.individualTranslations.checkInInstructions.message",
      ].join("\n");
      data.context.resizeTextareas();
    } else if (data.value === "enumeration.guestNotification.welcomeStay") {
      const span1 = document.createElement("span");
      const span2 = document.createElement("span");
      span1.dataset.translate = `['apartments.welcomeStay.subject','${apartment}']`;
      span2.dataset.translate = `['apartments.individualTranslations.welcomeStay.message','${name}','apartments.individualTranslations.nameAdmin']`;
      await translate([span1], languageId, 1);
      await translate([span2], languageId, apartmentId);
      subject.value = span1.textContent;
      message.value = span2.textContent;
      usedTemplates.textContent = [
        "apartments.welcomeStay.subject",
        "apartments.individualTranslations.nameAdmin",
        "apartments.individualTranslations.welcomeStay.message",
      ].join("\n");
      data.context.resizeTextareas();
    } else if (data.value === "enumeration.guestNotification.checkOutReminder") {
      const span1 = document.createElement("span");
      const span2 = document.createElement("span");
      span1.dataset.translate = `['apartments.checkOutReminder.subject','${apartment}']`;
      span2.dataset.translate = `['apartments.individualTranslations.checkOutReminder.message','${name}','${date}','${time}','apartments.individualTranslations.nameAdmin']`;
      await translate([span1], languageId, 1);
      await translate([span2], languageId, apartmentId);
      subject.value = span1.textContent;
      message.value = span2.textContent;
      usedTemplates.textContent = [
        "apartments.checkOutReminder.subject",
        "apartments.individualTranslations.nameAdmin",
        "apartments.individualTranslations.checkOutReminder.message",
      ].join("\n");
      data.context.resizeTextareas();
    } else if (data.value === "enumeration.guestNotification.thankYouFeedback") {
      const span1 = document.createElement("span");
      const span2 = document.createElement("span");
      span1.dataset.translate = `['apartments.thankYouFeedback.subject','${apartment}']`;
      span2.dataset.translate = `['apartments.individualTranslations.thankYouFeedback.message','${name}','apartments.individualTranslations.nameAdmin']`;
      await translate([span1], languageId, 1);
      await translate([span2], languageId, apartmentId);
      subject.value = span1.textContent;
      message.value = span2.textContent;
      usedTemplates.textContent = [
        "apartments.thankYouFeedback.subject",
        "apartments.individualTranslations.nameAdmin",
        "apartments.individualTranslations.thankYouFeedback.message",
      ].join("\n");
      data.context.resizeTextareas();
    } else if (data.value === "enumeration.guestNotification.customSubject") {
      subject.dataset.translate = " ";
      message.dataset.translate = " ";
      usedTemplates.textContent = "";
    } else if (data.value === "enumeration.guestNotification.invoiceForPayment") {
      subject.dataset.translate = "['enumeration.guestNotification.autoGeneratedSubject']";
      message.dataset.translate = "['enumeration.guestNotification.autoGeneratedMessage']";
      usedTemplates.textContent = ["paymentInvoice.productName", "templates.booking.invoiceMessage"].join("\n");
    } else {
      subject.dataset.translate = " ";
      message.dataset.translate = " ";
      usedTemplates.textContent = "";
    }
  } else if (data.action === "addPayment") {
    if (!data.value?.includes("enumeration.paymentType")) return;
    const selectPaymentType = document.querySelector("#inputModal_paymentType");
    const selectStatus = document.querySelector("#inputModal_status");
    const translateKey = selectPaymentType?.dataset.translate;
    const button = document.querySelector("#inputModal_status")?.previousElementSibling;
    const amount = document.querySelector("#inputModal_amount");
    const currencyId = document.querySelector("#inputModal_currencyId");
    const currencyBtn = currencyId.previousElementSibling;

    if (!button.__menuStorage._backup) {
      button.__menuStorage._backup = { ...button.__menuStorage.menu };
    }
    const full = button.__menuStorage._backup;
    if (translateKey === "enumeration.paymentType.hold") {
      button.__menuStorage.menu = { 0: full[0], 1: full[3] };
      amount.disabled = true;
      currencyBtn.disabled = true;
      selectStatus.value = "";
      selectStatus.dataset.translate = "";
    } else if (translateKey === "enumeration.paymentType.available") {
      button.__menuStorage.menu = { 0: full[3] };
      amount.disabled = false;
      currencyBtn.disabled = false;
      selectStatus.value = "";
      selectStatus.dataset.translate = "";
    } else if (translateKey === "enumeration.paymentType.cash") {
      button.__menuStorage.menu = { 0: full[0], 3: full[3] };
      amount.disabled = false;
      currencyBtn.disabled = false;
      selectStatus.value = "";
      selectStatus.dataset.translate = "";
    }
  }
};

const getDate = async (dataTemp) => {
  document.querySelector("#indicatorBook").classList.remove("indicator-book-none");
  try {
    const loadProm = [api.send(dataTemp, "/src/GatewayAuthorizedData.php")];
    const [result] = await api.safeLoad(loadProm);
    return result;
  } finally {
    document.querySelector("#indicatorBook").classList.add("indicator-book-none");
  }
};

const newTableOpen = async (data) => {
  const button = data.settings.node;
  const tables = data.menu.nestedtabletype;
  const parentCell = button.closest(".table-cell");
  const row = data.menu.row;
  const parentId = data.context.inPutData[row].id;
  let table;
  if (!parentCell.__nestedTable) {
    table = new TableManagement();
    parentCell.__nestedTable = table;
    button.textContent = "-";
  } else {
    parentCell.__nestedTable.destructor();
    parentCell.__nestedTable = null;
    button.textContent = "+";
    return;
  }
  const tableStructure = new StructureReservationTableManager(context);
  parentCell.__nestedTable = table;
  if (tables === "invoices") {
    table.queryParams = {
      select: {
        0: {
          action: "+",
          prefix: "invoices",
          columns:
            "id,bookingId,total_paid,total_held,balance_to_pay * -1 AS balance_to_pay,invoiceLink,amount,baseAmount,rate,currencyId,currencyBaseId,languageId,invoiceType",
        },
        1: { action: "+", prefix: "", columns: "DATE_FORMAT(invoices.date, '%d-%m-%Y') AS date,DATE_FORMAT(invoices.date, '%H:%i:%s') AS time" },
      },
      tables: ["invoices"],
      where: `WHERE invoices.bookingId IN (${parentId})`,
    };
    table.tableFields = tableStructure.init(2);
    table.callPhpSave = ["/src/GatewayAuthorizedData.php", "payments/processInvoices"];
  } else if (tables === "payments") {
    table.queryParams = {
      select: {
        0: {
          action: "+",
          prefix: "payments",
          columns: "id,bookingId,invoiceId,date,status,amount,baseAmount,fiscalReceiptNumer,rate,currencyId,currencyBaseId,paymentType",
        },
        1: { action: "+", prefix: "", columns: "DATE_FORMAT(payments.date, '%d-%m-%Y') AS date,DATE_FORMAT(payments.date, '%H:%i:%s') AS time" },
      },
      tables: ["payments"],
      where: `WHERE payments.invoiceId IN (${parentId})`,
    };
    table.tableFields = tableStructure.init(3);
    table.callPhpSave = ["/src/GatewayAuthorizedData.php", "bookings/processPayments"];
  }
  table.additionalInfo = { parentId: parentId, row: row, usedTemplates: "" };
  //nested table
  table.setTableNode(null, parentCell);
  table.createSearchPanel = false;
  //nested table
  table.callBackAction = callBackAction;
  table.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  table.savingSettings = {
    ignoredKeys: { edit: ["filterData"], add: ["filterData", "inPutData", "row", "usedTemplates"] },
    forceSendKeys: { del: ["paymentType"] },
  };
  table.columnWidthRule = "auto";
  table.refresh = false;

  const loadingPromises = [table.loadData()];
  await api.safeLoad(loadingPromises);
  const newItems = table.nodeTable.querySelectorAll("[data-translate]");
  await translate(newItems);
};
