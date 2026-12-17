import { scriptsArr, localStoragePath, menuNumberOfLines, numberOfRowDefault } from "/js/admin/Constants.js";
import { StructureImage } from "/js/admin/structureOfTables/StructureImage.js";
import { TableManagement } from "/js/common/TableManagement.js";
import { api } from "/js/common/ApiClient.js";
import { getModuleName, translateAndShow } from "/js/common/GeneralFunctions.js";
import { CommonData } from "/js/admin/CommonData.js";
import { translate } from "/js/common/Localization.js";

const context = {};
const moduleName = getModuleName(import.meta.url);
let pageName = scriptsArr.find((item) => item[0] === moduleName)[1];
document.getElementById(moduleName).onload = async function () {
  context["objectApartments"] = CommonData.getData("objectApartments");
  context["objectImageResizes"] = CommonData.getData("objectImageResizes");
  const tableStructure = new StructureImage(context);
  const table = new TableManagement();
  table.additionalInfo = {};
  table.queryParams = {
    select: { 0: { action: "+", prefix: "imageResizes", columns: "id,resize,sendPhoto" } },
    tables: ["imageResizes"],
    orderBy: "ORDER BY imageResizes.resize",
  };
  table.setTableNode("imageResizes");
  table.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  table.callPhpSave = ["/src/GatewayAuthorizedData.php", "imageResizes/authorization/save"];
  table.savingSettings = {
    ignoredKeys: { edit: ["filterData"], add: ["filterData"] },
    forceSendKeys: { del: ["resize"] },
  };
  table.tableFields = tableStructure.init(1);

  table.refresh = false;
  table.callBackAction = callBackAction1;
  const table2 = new TableManagement();
  table2.additionalInfo = { apartmentId: window.apartmentId };
  const columns1 = "id,ordering,apartmentId,size,originalId,type,width,height,main";
  const columns2 = `CONCAT(ROUND(images.size / 1048576, 2), 'mb') AS sizeStr,
     GROUP_CONCAT(CONCAT(languages.languageCode, ' ', imageDetails.alt) SEPARATOR '\n') AS detail,
    imageResizes.resize AS  resize`;
  const where = `WHERE imageResizes.resize {DATA_HERE/imageResizes.resize} AND images.apartmentId {DATA_HERE/images.apartmentId}`;
  table2.queryParams = {
    select: { 0: { action: "+", prefix: "images", columns: columns1 }, 1: { action: "+", columns: columns2 } },
    tables: ["images", "imageDetails", "imageResizes", "languages"],
    join: `LEFT JOIN imageDetails ON images.id = imageDetails.imageId 
           LEFT JOIN imageResizes ON images.resizeId = imageResizes.id
           LEFT JOIN languages ON imageDetails.languageId = languages.id`,
    where: where,
    groupBy: "GROUP BY images.id",
    orderBy: "ORDER BY images.ordering",
    limit: " LIMIT ",
  };
  table2.setTableNode("images");
  table2.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
  table2.callPhpSave = ["/src/GatewayAuthorizedData.php", "image/authorization/save"];
  table2.savingSettings = {
    ignoredKeys: {
      edit: ["filterData", "dataSrcset", "sizeStr", "size", "width", "height", "detail", "resize", "originalId"],
      add: ["filterData", "resize", "sizeStr"],
    },
    forceSendKeys: { del: ["type", "originalId"] },
  };
  table2.formData = true;
  table2.tableFields = tableStructure.init(2);
  table2.tableFields[0].menuHeader[1].onBeforeSave = true;
  table2.menuFilter = tableStructure.init(3, table2.objectId);
  table2.refresh = false;
  table2.callBackAction = callBackAction;
  const loadingPromises = [table.loadData(), table2.loadData()];
  await api.safeLoad(loadingPromises);
  await translateAndShow(pageName);
};

const callBackAction1 = async (menuStorage) => {
  if (!menuStorage.menu.action) return;
  if (menuStorage.menu.action === "onAfterSave") {
    location.reload();
  }
};

const callBackAction = async (menuStorage) => {
  if (!menuStorage.menu.action) return;
  if (menuStorage.menu.action === "save") {
    menuStorage.settings.queryData = menuStorage.settings.queryData.filter((row) => row.changed !== 3 || Object.keys(row).length > 2);
    return true;
  }

  if (menuStorage.menu.action === "add") {
    const fileInput = document.getElementById("selectFile2");
    fileInput.__contextTable = menuStorage.context;
    fileInput.__selectedApartmentId = menuStorage.settings.outPutData.apartmentId;
    fileInput.__main = menuStorage.settings.outPutData.main;
    fileInput.click();
    return false;
  } else if (menuStorage.menu.action === "del") {
    const row = menuStorage.menu.row;
    const originalId = menuStorage.context.inPutData[row].originalId;
    menuStorage.context.inPutData.forEach((item) => {
      if (item.originalId === originalId) {
        item.changed = 2;
      }
    });
    menuStorage.context.refreshTable();
    menuStorage.context.isChange = true;
    menuStorage.context.updateStatus();
    return false;
  } else if (menuStorage.menu.action === "edit") {
    const row = menuStorage.menu.row;
    const originalId = menuStorage.context.inPutData[row].originalId;
    const apartmentId = menuStorage.settings.outPutData.apartmentId;
    const main = menuStorage.settings.outPutData.main;
    menuStorage.context.inPutData.forEach((item) => {
      if (item.originalId === originalId) {
        item.main = main;
        if (item.apartmentId !== apartmentId) {
          menuStorage.context.isChange = true;
          item.apartmentId = apartmentId;
        }
      }
    });
    menuStorage.context.refreshTable();
    menuStorage.context.isChange = true;
    menuStorage.context.updateStatus();
    return false;
  } else if (menuStorage.menu.action === "onAfterSave") {
    location.reload();
  } else if (menuStorage.menu.action === "onBeforeTableCreate") {
    menuStorage.context.inPutData.forEach((item) => {
      if (item.id) {
        item.dataSrcset = `/images/gallery/${item.id}.webp`;
      } else {
        item.sizeStr = item.size;
      }
    });
  } else if (menuStorage.menu.action === "onAfterTableCreate") {
    // Show or hide the button that opens the additional details table
    const table = menuStorage.context.nodeTable;
    const allCodes = menuStorage.context["inPutData"].map((item) => item.apartmentId);
    const tooManyApartments = new Set(allCodes).size > 1;
    const hasOtherResizes = menuStorage.context["inPutData"].some((item) => Number(item.resize) !== -1);
    const numberOfRow = api.getLocalStorage(`${localStoragePath}:${menuStorage.context.objectId}:filters:numberOfRow`) || numberOfRowDefault;
    const textNumberOfRow = menuNumberOfLines.find((item) => item[0] == numberOfRow)[1];
    const hasLimit = textNumberOfRow !== "all";
    const buttons = table.querySelectorAll("[data-column='0'] .table-btn");
    const inPutData = menuStorage.context.inPutData;
    buttons.forEach((button) => {
      const menu = button.__menuStorage.menu;
      if (menu[0]?.row && inPutData[menu[0].row].resize !== -1) {
        button.style.visibility = "hidden";
      }
      for (const key in menu) {
        const action = menu[key].action;
        if (action === "up" || action === "down") {
          menu[key].inactive = tooManyApartments || hasOtherResizes || hasLimit;
        }
      }
    });
    const buttons2 = table.querySelectorAll("[data-column='2'] .table-btn");
    buttons2.forEach((button) => {
      const menu = button.__menuStorage.menu;
      if (menu[0]?.row && inPutData[menu[0].row].resize !== -1) {
        button.style.visibility = "hidden";
      }
    });
  } else if (menuStorage.menu.action === "newTableOpen") {
    const button = menuStorage.settings.node;
    const parentCell = button.closest(".table-cell");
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
    const row = menuStorage.menu.row;
    const imageId = menuStorage.context.inPutData[row].id;
    const tableStructure = new StructureImage(context);
    parentCell.__nestedTable = table;
    table.additionalInfo = { imageId: imageId };
    table.queryParams = {
      select: { 0: { action: "+", prefix: "imageDetails", columns: "id,alt,languageId,imageId" } },
      tables: ["imageDetails"],
      where: `WHERE imageDetails.imageId IN (${imageId})`,
    };
    //--------nested table
    table.setTableNode(null, parentCell);
    table.createSearchPanel = false;
    //--------nested table
    table.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
    table.callPhpSave = ["/src/GatewayAuthorizedData.php", "reference/authorization/save"];
    table.savingSettings = {
      ignoredKeys: { edit: ["filterData"], add: ["filterData"] },
    };
    table.tableFields = tableStructure.init(4);
    table.refresh = false;
    const loadingPromises = [table.loadData()];
    await api.safeLoad(loadingPromises);
    const newItems = table.nodeTable.querySelectorAll("[data-translate]");
    await translate(newItems);
  }
};

document.getElementById("selectFile2").onchange = async (event) => {
  const fileInput = event.target;
  const table = fileInput.__contextTable;
  const promises = Array.from(fileInput.files).map((file) => {
    return new Promise((resolve) => {
      const img = new Image();
      img.src = URL.createObjectURL(file);
      img.onload = () => {
        const fields = {
          dataSrcset: img.src,
          apartmentId: fileInput.__selectedApartmentId,
          main: fileInput.__main,
          resize: -1,
          size: `${(file.size / 1048576).toFixed(2)} MB (${img.naturalWidth}x${img.naturalHeight})`,
          type: file.type,
          ordering: 0,
          blobFile: file,
        };
        resolve(fields);
      };
    });
  });
  const allFields = await Promise.all(promises);
  allFields.forEach((f) => table.inPutData.unshift(f));
  table.refreshTable();
};
