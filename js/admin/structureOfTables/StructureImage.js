import { CommonData } from "/js/admin/CommonData.js";

export class StructureImage {
  constructor(context) {
    this.context = context;
  }
  init = (version, tableObjectId) => {
    const methodName = `init${version}`;
    return this[methodName](tableObjectId);
  };
  init1 = () => {
    /**
     * Description of the structure of the imageResizes table and its menu
     */

    const tableFields = {
      0: {
        type: "button",
        width: "auto",
        menu: CommonData.classicMenu,
        menuHeader: CommonData.classicMenuHeader,
      },
      1: {
        type: "line number",
        width: "auto",
        columnName: "№",
      },
      2: {
        type: "text",
        width: "auto",
        columnName: "table.imageResizes.col.resize",
        enumeration: { resize: CommonData.enumResize },
        nameFieldDatabase: ["resize"],
        availableForMenu: { resize: ["add"] },
        editorFieldNames: { resize: "table.imageResizes.editor.resize" },
        editorType: { resize: "select" },
      },
      3: {
        type: "text",
        columnName: "table.imageResizes.editor.sendPhoto",
        enumeration: { sendPhoto: CommonData.enumYesNo },
        nameFieldDatabase: ["sendPhoto"],
        editorFieldNames: { sendPhoto: "table.imageResizes.editor.sendPhoto" },
        editorType: { sendPhoto: "select" },
      },
    };
    return tableFields;
  };

  init2 = () => {
    /**
     * Description of the structure of the images table and its menu
     */
    const menuHeader = {
      0: {
        action: "add",
        label: "global.menu.add",
        onAfterModalOpen: true,
      },
      1: {
        action: "save",
        label: "global.menu.save",
        confirmKey: "global.menu.save",
      },
    };

    const menu = {
      0: {
        action: "del",
        label: "global.menu.delete",
        onAfterModalOpen: true,
      },
      1: {
        action: "edit",
        label: "global.menu.edit",
        onAfterModalOpen: true,
      },
      2: {
        action: "up",
        label: "global.menu.up",
      },
      3: {
        action: "down",
        label: "global.menu.down",
      },
    };
    const menuNewTableOpen = {
      0: {
        action: "newTableOpen",
        nestedtabletype: "imageDetails",
        onBeforeModalOpen: true,
        flatExecution: true,
      },
    };
    const tableFields = {
      0: {
        type: "button",
        width: "auto",
        menu: menu,
        menuHeader: menuHeader,
      },
      1: {
        type: "img",
        columnName: "table.images.col.image",
        srcset: "srcset",
        dataSrcset: "dataSrcset",
        nameFieldDatabase: ["dataSrcset"],
      },
      2: {
        type: "table",
        columnName: "table.images.col.detail",
        width: "auto",
        menu: menuNewTableOpen,
        nameFieldDatabase: ["detail"],
      },
      3: {
        type: "text",
        columnName: "table.images.col.apartmentId",
        enumeration: { apartmentId: CommonData.enumApartment },
        nameFieldDatabase: ["apartmentId"],
        editorFieldNames: { apartmentId: "table.images.editor.apartmentId" },
        editorType: { apartmentId: "select" },
      },
      4: {
        type: "text",
        columnName: "table.images.col.info",
        nameFieldDatabase: ["type", "sizeStr", "width", "height", "originalId"],
        template: {
          type: { separators: ["{DATA_HERE}", "\n"] },
          sizeStr: { separators: ["{DATA_HERE}", "\n"] },
          width: { separators: ["{DATA_HERE}", "x"] },
          height: { separators: ["{DATA_HERE}", "\n"] },
          originalId: { separators: ["ID: ", "{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      5: {
        type: "text",
        columnName: "table.images.col.resize",
        enumeration: { resize: CommonData.enumResize, main: CommonData.enumYesNo },
        nameFieldDatabase: ["resize", "main"],
        editorFieldNames: { main: "Main photo" },
        editorType: { main: "select" },
        template: {
          resize: { separators: ["{DATA_HERE}", "\n"] },
          main: { separators: ["Main photo: ", "{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      6: {
        type: "text",
        width: "auto",
        columnName: "table.images.col.ordering",
        nameFieldDatabase: ["ordering"],
      },
    };
    return tableFields;
  };

  init3 = (tableObjectId) => {
    /**
     * Description of the structure of the images table filter
     */
    const menuFilter = {};
    let x = 0;
    for (const index in this.context["objectApartments"]) {
      menuFilter[x] = {
        action: "toggleCheckbox",
        storage: tableObjectId + ":filters:apartmentId:" + index,
        label: this.context["objectApartments"][index].apartmentName,
        checkbox: true,
      };
      x++;
    }
    for (const index in this.context["objectImageResizes"]) {
      const displayName = CommonData.enumResize[index];
      menuFilter[x] = {
        action: "toggleCheckbox",
        storage: tableObjectId + ":filters:resize:" + index,
        label: JSON.stringify(["table.images.col.resize", " ", displayName]),
        checkbox: true,
      };
      x++;
    }
    return menuFilter;
  };

  init4 = () => {
    /**
     * Description of the structure of the imageDetails table and its menu
     */
    const tableFields = {
      0: {
        type: "button",
        width: "auto",
        menu: CommonData.classicMenu,
        menuHeader: CommonData.classicMenuHeader,
      },
      1: {
        type: "text",
        columnName: "table.imageDetails.col.alt",
        nameFieldDatabase: ["alt"],
        editorFieldNames: { alt: "table.imageDetails.editor.alt" },
        editorType: { alt: "input text" },
      },
      2: {
        type: "text",
        width: "auto",
        columnName: "table.imageDetails.col.languageId",
        enumeration: { languageId: CommonData.enumLanguage },
        nameFieldDatabase: ["languageId"],
        editorFieldNames: { languageId: "table.imageDetails.editor.languageId" },
        editorType: { languageId: "select" },
      },
    };
    return tableFields;
  };
}
