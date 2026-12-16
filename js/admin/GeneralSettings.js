import { modalWindow } from "/js/common/ModalWindow.js";
import { DynamicForm } from "/js/common/DynamicForm.js";
import { api } from "/js/common/ApiClient.js";
import { getModuleName, translateAndShow } from "/js/common/GeneralFunctions.js";
import { scriptsArr } from "/js/admin/Constants.js";

const localizationMap = {
  domain: "forma.systemSettings.inscription.domain",
  testDomain: "forma.systemSettings.inscription.testDomain",
  mailHost: "forma.systemSettings.inscription.mailHost",
  mailUser: "forma.systemSettings.inscription.mailUser",
  mailPass: "forma.systemSettings.inscription.mailPass",
  telegramBotIp: "forma.systemSettings.inscription.telegramBotIp",
  viberBotIp: "forma.systemSettings.inscription.viberBotIp",
  isChanelManagerUsed: "forma.systemSettings.inscription.isChanelManagerUsed",
  bed24ApiKeyInviteCode: "forma.systemSettings.inscription.bed24ApiKeyInviteCode",
  bed24ApiKey: "forma.systemSettings.inscription.bed24ApiKey",
  isPaymentSystemUsed: "forma.systemSettings.inscription.isPaymentSystemUsed",
  paymentProviderAccount: "forma.systemSettings.inscription.paymentProviderAccount",
  paymentProviderPassword: "forma.systemSettings.inscription.paymentProviderPassword",
  paymentProviderTestMode: "forma.systemSettings.inscription.paymentProviderTestMode",
  paymentProviderAccountTest: "forma.systemSettings.inscription.paymentProviderAccountTest",
  paymentProviderPasswordTest: "forma.systemSettings.inscription.paymentProviderPasswordTest",
};

const moduleName = getModuleName(import.meta.url);
let pageName = scriptsArr.find((item) => item[0] === moduleName)[1];

document.getElementById(moduleName).onload = async function () {
  const GeneralSettingsForm = new DynamicForm();
  GeneralSettingsForm.additionalInfo = { changed: 3 };
  GeneralSettingsForm.queryParams = {
    select: { 0: { action: "+", prefix: "generalSettings", columns: "*" } },
    tables: ["generalSettings"],
  };
  GeneralSettingsForm.mountPoint = "page5-fields";
  GeneralSettingsForm.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  GeneralSettingsForm.callPhpSave = ["/src/GatewayAuthorizedData.php", "reference/authorization/save"];
  GeneralSettingsForm.checkboxFields = ["isPaymentSystemUsed", "paymentProviderTestMode", "isChanelManagerUsed"];
  GeneralSettingsForm.myInsertions = {
    isPaymentSystemUsed: `<div  class="page-header" data-translate="forma.systemSettings.inscription.paymentProviderWayForPay"></div>`,
  };
  GeneralSettingsForm.textarea = [];
  GeneralSettingsForm.localizationMap = localizationMap;
  GeneralSettingsForm.saveAttribute = "saveattribute" + pageName;
  const loadingPromises = [GeneralSettingsForm.load()];
  if (!(await api.safeLoad(loadingPromises))) return;
  GeneralSettingsForm.render();

  const saveBtn = document.querySelector("#buttonSaveGeneralSettings");
  if (saveBtn) {
    saveBtn.onclick = async () => {
      buttonSaveGeneralSettingsOnclick(GeneralSettingsForm);
    };
  }

  const input = document.getElementById("bed24ApiKeyInviteCode");
  input.parentElement.insertAdjacentHTML(
    "afterend",
    `
  <button type="button" id="buttonRefreshTokenByInviteCode" class="standard-btn">
    Get API key
  </button>
`,
  );

  await translateAndShow(pageName);

  document.querySelector("#buttonRefreshTokenByInviteCode").onclick = async () => {
    buttonRefreshTokenByInviteCodeOnclick();
  };
};

const buttonRefreshTokenByInviteCodeOnclick = async () => {
  const inviteCode = document.getElementById("bed24ApiKeyInviteCode").value;
  const [phpFile, action] = ["/src/GatewayAuthorizedData.php", "chanelmanager/getRefreshToken"];
  const data = {
    action: action,
    queryParams: { inviteCode: inviteCode },
  };
  const [result] = await api.safeLoad([api.send(data, phpFile)]);
  const bed24ApiKey = document.getElementById("bed24ApiKey");
  bed24ApiKey.value = result.data;
  bed24ApiKey.dispatchEvent(new Event("input", { bubbles: true }));
  bed24ApiKey.dispatchEvent(new Event("change", { bubbles: true }));
};

const buttonSaveGeneralSettingsOnclick = async (GeneralSettingsForm) => {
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
  await GeneralSettingsForm.save();
};
