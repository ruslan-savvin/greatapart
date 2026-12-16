import { scriptsArr } from "/js/admin/Constants.js";
import { StructureChannel } from "/js/admin/structureOfTables/StructureChannel.js";
import { modalWindow } from "/js/common/ModalWindow.js";
import { TableManagement } from "/js/common/TableManagement.js";
import { DynamicForm } from "/js/common/DynamicForm.js";
import { api } from "/js/common/ApiClient.js";
import { getModuleName, translateAndShow } from "/js/common/GeneralFunctions.js";

const context = {};
const moduleName = getModuleName(import.meta.url);
let pageName = scriptsArr.find((item) => item[0] === moduleName)[1];
const localizationMap = {
  propKeyChanelManager: "forma.channel.inscription.key",
  roomIdChanelManager: "forma.channel.inscription.roomNumer",
  isApartmentChanelManagerUsed: "forma.channel.inscription.use",
};

document.getElementById(moduleName).onload = function () {
  const data = { refresh: false };
  init(data);
};

const init = async (data) => {
  const tableStructure = new StructureChannel(context);
  const table = new TableManagement();
  table.refresh = data.refresh;
  table.additionalInfo = { apartmentId: window.apartmentId };
  table.queryParams = {
    select: { 0: { action: "+", prefix: "prices", columns: "*" } },
    tables: ["prices"],
    where: `WHERE prices.apartmentId IN (${window.apartmentId})`,
  };
  table.setTableNode("channelPrice");
  table.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  table.callPhpSave = ["/src/GatewayAuthorizedData.php", "reference/authorization/save"];
  table.savingSettings = {
    ignoredKeys: { edit: ["filterData"], add: ["filterData"] },
  };
  table.tableFields = tableStructure.init(2);

  const channelForm = new DynamicForm();
  channelForm.additionalInfo = { changed: 3 };
  channelForm.queryParams = {
    select: { 0: { action: "+", prefix: "apartments", columns: "propKeyChanelManager,roomIdChanelManager,id,isApartmentChanelManagerUsed" } },
    tables: ["apartments"],
    where: `WHERE apartments.id IN (${window.apartmentId})`,
  };
  channelForm.mountPoint = "page3-fields";
  channelForm.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  channelForm.callPhpSave = ["/src/GatewayAuthorizedData.php", "reference/authorization/save"];
  channelForm.checkboxFields = ["isApartmentChanelManagerUsed"];
  channelForm.myInsertions = {};
  channelForm.localizationMap = localizationMap;
  channelForm.saveAttribute = "saveattribute" + pageName;
  channelForm.textarea = [];
  const loadingPromises = [table.loadData(), channelForm.load()];
  await api.safeLoad(loadingPromises);
  channelForm.render();

  const saveBtn = document.querySelector("#buttonChannelManagerOptionSet");
  saveBtn.onclick = async () => {
    buttonSaveSettingsOnclick(channelForm);
  };
  await translateAndShow(pageName);
};

const buttonSaveSettingsOnclick = async (channelForm) => {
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
  await channelForm.save();
};
