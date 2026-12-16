import { scriptsArr } from "/js/admin/Constants.js";
import { StructureSystemManager } from "/js/admin/structureOfTables/StructureSystemManager.js";
import { TableManagement } from "/js/common/TableManagement.js";
import { getModuleName, translateAndShow } from "/js/common/GeneralFunctions.js";
import { api } from "/js/common/ApiClient.js";
import { reportStatus } from "/js/common/GeneralFunctions.js";

const moduleName = getModuleName(import.meta.url);
let pageName = scriptsArr.find((item) => item[0] === moduleName)[1];

document.getElementById(moduleName).onload = function () {
  const data = { refresh: false };
  init(data);
};

const init = async (data) => {
  const table = new TableManagement();
  table.callBackAction = callBackAction;
  table.refresh = data.refresh;
  table.additionalInfo = {};
  table.queryParams = {
    limit: "LIMIT ",
  };
  table.setTableNode("log");
  table.callPhpLoader = ["/src/GatewayAuthorizedData.php", "log/fetch"];
  const tableStructure = new StructureSystemManager();
  table.tableFields = tableStructure.init(1);
  table.topOffset = 50;
  const loadingPromises = [table.loadData()];
  const [result] = await api.safeLoad(loadingPromises);
  if (!result) return;
  await translateAndShow(pageName);
  if (data.refresh) return;
};

const callBackAction = async (menuStorage) => {
  if (menuStorage.menu.action === "refresh") {
    const data = { refresh: true };
    const indicator = document.querySelector("#indicatorBook");
    try {
      indicator.classList.remove("indicator-book-none");
      await init(data);
    } finally {
      indicator.classList.add("indicator-book-none");
    }
  }
};

document.getElementById("scheduled").addEventListener("click", async function () {
  const [phpFile, action] = ["/src/GatewayAuthorizedData.php", "user/scheduled"];
  const data = {
    action: action,
    queryParams: this.queryParams,
  };

  const indicator = document.querySelector("#indicatorBook");
  try {
    indicator.classList.remove("indicator-book-none");
    const [result] = await api.safeLoad([api.send(data, phpFile)]);
    reportStatus(result);
  } finally {
    indicator.classList.add("indicator-book-none");
  }
});
