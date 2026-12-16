import { scriptsArr } from "/js/admin/Constants.js";
import { StructureLocalizationReference } from "/js/admin/structureOfTables/StructureLocalizationReference.js";
import { TableManagement } from "/js/common/TableManagement.js";
import { api } from "/js/common/ApiClient.js";
import { getModuleName, translateAndShow } from "/js/common/GeneralFunctions.js";
import { CommonData } from "/js/admin/CommonData.js";

const context = {};
const moduleName = getModuleName(import.meta.url);
let pageName = scriptsArr.find((item) => item[0] === moduleName)[1];
document.getElementById(moduleName).onload = async function () {
  context["objectLanguages"] = CommonData.getData("objectLanguages");
  context["objectApartments"] = CommonData.getData("objectApartments");
  const tableStructure = new StructureLocalizationReference(context);
  const table = new TableManagement();
  table.additionalInfo = {};
  const where = `WHERE localization.languageId {DATA_HERE/localization.languageId}`;
  table.queryParams = {
    select: { 0: { action: "+", prefix: "localization", columns: "*" } },
    tables: ["localization"],
    where: where,
  };
  table.setTableNode("localization");
  table.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  table.callPhpSave = ["/src/GatewayAuthorizedData.php", "reference/authorization/save"];
  table.savingSettings = {
    ignoredKeys: { edit: ["filterData"], add: ["filterData"] },
  };
  table.tableFields = tableStructure.init(1);
  // table.menuFilter = tableStructure.init(2, table.objectId);
  table.refresh = false;
  table.callBackAction = callBackAction;
  const loadingPromises = [table.loadData()];
  await api.safeLoad(loadingPromises);
  await translateAndShow(pageName);
};

const callBackAction = (data) => {
  //
};
