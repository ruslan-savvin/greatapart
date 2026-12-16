import { scriptsArr } from "/js/admin/Constants.js";
import { StructureBookingSettings } from "/js/admin/structureOfTables/StructureBookingSettings.js";
import { modalWindow } from "/js/common/ModalWindow.js";
import { TableManagement } from "/js/common/TableManagement.js";
import { DynamicForm } from "/js/common/DynamicForm.js";
import { api } from "/js/common/ApiClient.js";
import { getModuleName, translateAndShow } from "/js/common/GeneralFunctions.js";

const localizationMap = {
  publish: "forma.bookingSettings.inscription.publish",
  coordinates: "forma.bookingSettings.inscription.coordinates",
  maxDaysArrival: "forma.bookingSettings.inscription.maxDaysArrival",
  checkInTime: "forma.bookingSettings.inscription.checkInTime",
  checkOutTime: "forma.bookingSettings.inscription.checkOutTime",
  ageChild: "forma.bookingSettings.inscription.ageChild",
  numberDaysFreeCancellation: "forma.bookingSettings.inscription.numberDaysFreeCancellation",
  paymentDeferment: "forma.bookingSettings.inscription.paymentDeferment",
  priceBedLinenChange: "forma.bookingSettings.inscription.priceBedLinenChange",
  bedLinenChangeInterval: "forma.bookingSettings.inscription.bedLinenChangeInterval",
  maxGuest: "forma.bookingSettings.inscription.maxGuest",
  maxChildren: "forma.bookingSettings.inscription.maxChildren",
  priceCleaning: "forma.bookingSettings.inscription.priceCleaning",
  priceAdditionalCleaning: "forma.bookingSettings.inscription.priceAdditionalCleaning",
  periodLength: "forma.bookingSettings.inscription.periodLength",
  numberDaysCalendar: "forma.bookingSettings.inscription.numberDaysCalendar",
  price: "forma.bookingSettings.inscription.price",
  minimumDays: "forma.bookingSettings.inscription.minimumDays",
  countGuestsBasePrice: "forma.bookingSettings.inscription.countGuestsBasePrice",
  priceAdditionalGuests: "forma.bookingSettings.inscription.priceAdditionalGuests",
  priceForChildren: "forma.bookingSettings.inscription.priceForChildren",
  telefon: "forma.bookingSettings.inscription.telefon",
};

const context = {};
const moduleName = getModuleName(import.meta.url);
let pageName = scriptsArr.find((item) => item[0] === moduleName)[1];

document.getElementById(moduleName).onload = function () {
  const data = { refresh: false };
  init(data);
};

const init = async (data) => {
  const table = new TableManagement();
  //table.callBackAction = callBackAction;
  table.refresh = data.refresh;
  table.additionalInfo = { apartmentId: window.apartmentId };
  table.queryParams = {
    select: { 0: { action: "+", prefix: "discounts", columns: "*" } },
    tables: ["discounts"],
    join: "",
    where: `WHERE discounts.apartmentId IN (${window.apartmentId})`,
    groupBy: "",
    orderBy: "ORDER BY discounts.minimumDaysDiscount DESC",

    buildMap: [],
  };
  table.setTableNode("discounts");
  table.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  table.callPhpSave = ["/src/GatewayAuthorizedData.php", "reference/authorization/save"];
  table.savingSettings = {
    ignoredKeys: { edit: ["filterData"], add: ["filterData"] },
  };
  const tableStructure = new StructureBookingSettings(context);
  table.tableFields = tableStructure.init(1);
  const apartmentForm = new DynamicForm();
  apartmentForm.additionalInfo = { changed: 3 };
  const select1 = { action: "+", prefix: "apartments", columns: "*" };
  const select2 = { action: "-", prefix: "apartments", columns: "apartmentName,isDefault,isGeneral" };
  apartmentForm.queryParams = {
    select: { 0: select1, 1: select2 },
    tables: ["apartments"],
    join: "",
    where: `WHERE apartments.id IN (${window.apartmentId})`,
    groupBy: "",
    orderBy: "",

    buildMap: [],
  };
  apartmentForm.mountPoint = "page1-fields";
  apartmentForm.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  apartmentForm.callPhpSave = ["/src/GatewayAuthorizedData.php", "reference/authorization/save"];
  apartmentForm.checkboxFields = ["publish"];
  apartmentForm.myInsertions = {
    periodLength: `<div  class="page-header" data-translate="forma.bookingSettings.inscription.calendar"></div>`,
    countGuestsBasePrice: `<div data-translate="forma.bookingSettings.inscription.channel" class="page-header"></div>`,
  };
  apartmentForm.localizationMap = localizationMap;
  apartmentForm.saveAttribute = "saveattribute" + pageName;
  apartmentForm.textarea = [];
  const loadingPromises = [table.loadData(), apartmentForm.load()];
  if (!(await api.safeLoad(loadingPromises))) return;
  apartmentForm.render();
  const saveBtn = document.querySelector("#buttonSaveSettings");
  if (saveBtn) {
    saveBtn.onclick = async () => {
      buttonSaveSettingsOnclick(apartmentForm);
    };
  }
  await translateAndShow(pageName);
};

const buttonSaveSettingsOnclick = async (apartmentForm) => {
  const mW = new modalWindow();
  mW.inPutData = { 0: { message: JSON.stringify(["forma.global.button.save", "?"]) } };
  mW.row = 0;
  mW.fields = {
    0: {
      type: "p",
      nameFieldDatabase: ["message"],
      editorFieldNames: { message: "" },
      editorType: { message: "p" },
    },
  };
  mW.buttons = ["global.button.yes", "global.button.no"];
  mW.header = "modalWindow.inscription.question";
  mW.setSettings();
  if (!(await mW.show())) return;
  await apartmentForm.save();
};
