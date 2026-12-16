import { CommonData } from "/js/admin/CommonData.js";

export class StructureReferences {
  constructor(context) {
    this.context = context;
  }

  init = (version) => {
    const methodName = `init${version}`;
    return this[methodName]();
  };
  init1 = () => {
    /**
     * Description of the structure of the currencies table and its menu
     */
    const tableFields = {
      0: {
        type: "button",
        width: "150px",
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
        columnName: "table.currencies.col.delete",
        enumeration: { isDelete: CommonData.enumYesNo },
        nameFieldDatabase: ["isDelete"],
        editorFieldNames: { isDelete: "table.currencies.editor.delete" },
        editorType: { isDelete: "select" },
      },
      3: {
        type: "text",
        width: "auto",
        columnName: "table.currencies.col.currencyCode",
        nameFieldDatabase: ["currencyCode"],
        editorFieldNames: { currencyCode: "table.currencies.editor.currencyCode" },
        editorType: { currencyCode: "input text" },
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.currencies.col.currencyExchangeRates",
        nameFieldDatabase: ["currencyExchangeRates"],
        editorFieldNames: { currencyExchangeRates: "table.currencies.col.currencyExchangeRates" },
        editorType: { currencyExchangeRates: "input number" },
      },
      5: {
        type: "text",
        width: "auto",
        columnName: "table.currencies.col.baseCurrencyExchangeRates",
        nameFieldDatabase: ["baseCurrencyExchangeRates"],
        editorFieldNames: { baseCurrencyExchangeRates: "table.currencies.col.baseCurrencyExchangeRates" },
        editorType: { baseCurrencyExchangeRates: "input number" },
      },
      6: {
        type: "text",
        width: "auto",
        columnName: "table.currencies.col.baseWebsite",
        enumeration: { baseWebsite: CommonData.enumYesNo },
        nameFieldDatabase: ["baseWebsite"],
        editorFieldNames: { baseWebsite: "table.currencies.editor.baseWebsite" },
        editorType: { baseWebsite: "select" },
      },
      7: {
        type: "text",
        width: "auto",
        columnName: "table.currencies.col.currencyDate",
        nameFieldDatabase: ["currencyDate"],
      },
      8: {
        type: "text",
        width: "auto",
        columnName: "table.currencies.col.currencySign",
        nameFieldDatabase: ["currencySign"],
        editorFieldNames: { currencySign: "table.currencies.editor.currencySign" },
        editorType: { currencySign: "input text" },
      },
      9: {
        type: "text",
        width: "auto",
        columnName: "table.currencies.col.baseForCalculations",
        enumeration: { baseForCalculations: CommonData.enumYesNo },
        nameFieldDatabase: ["baseForCalculations"],
        editorFieldNames: { baseForCalculations: "table.currencies.editor.baseForCalculations" },
        editorType: { baseForCalculations: "select" },
      },
    };
    return tableFields;
  };

  init2 = () => {
    /**
     * Description of the structure of the languages table and its menu
     */
    const menu = {
      2: {
        action: "up",
        label: "global.menu.up",
      },
      3: {
        action: "down",
        label: "global.menu.down",
      },
    };
    const mergedMenu = {
      ...CommonData.classicMenu,
      ...menu,
    };
    const tableFields = {
      0: {
        type: "button",
        width: "150px",
        menu: mergedMenu,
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
        columnName: "table.languages.col.delete",
        enumeration: { isDelete: CommonData.enumYesNo },
        nameFieldDatabase: ["isDelete"],
        editorFieldNames: { isDelete: "table.languages.editor.delete" },
        editorType: { isDelete: "select" },
      },
      3: {
        type: "text",
        width: "auto",
        columnName: "table.languages.col.languageCode",
        nameFieldDatabase: ["languageCode"],
        editorFieldNames: { languageCode: "table.languages.editor.languageCode" },
        editorType: { languageCode: "input text" },
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.languages.col.languageName",
        nameFieldDatabase: ["languageName"],
        editorFieldNames: { languageName: "table.languages.editor.languageName" },
        editorType: { languageName: "input text" },
      },
      5: {
        type: "text",
        width: "auto",
        columnName: "table.languages.col.base",
        enumeration: { base: CommonData.enumYesNo },
        nameFieldDatabase: ["base"],
        editorFieldNames: { base: "table.languages.editor.base" },
        editorType: { base: "select" },
      },
      6: {
        type: "text",
        width: "auto",
        columnName: "table.languages.col.flag",
        nameFieldDatabase: ["flag"],
        editorFieldNames: { flag: "table.languages.editor.flag" },
        editorType: { flag: "input text" },
      },
      7: {
        type: "text",
        width: "auto",
        columnName: "table.languages.col.ordering",
        nameFieldDatabase: ["ordering"],
      },
      8: {
        type: "text",
        width: "auto",
        columnName: "table.languages.col.adminPanel",
        enumeration: { adminPanel: CommonData.enumYesNo },
        nameFieldDatabase: ["adminPanel"],
        editorFieldNames: { adminPanel: "table.languages.editor.adminPanel" },
        editorType: { adminPanel: "select" },
      },
    };
    return tableFields;
  };

  init3 = () => {
    /**
     * Description of the structure of the apartments table and its menu
     */

    const tableFields = {
      0: {
        type: "button",
        width: "150px",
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
        columnName: "table.apartments.col.delete",
        enumeration: { isDelete: CommonData.enumYesNo },
        nameFieldDatabase: ["isDelete"],
        editorFieldNames: { isDelete: "table.apartments.editor.delete" },
        editorType: { isDelete: "select" },
      },
      3: {
        type: "text",
        width: "auto",
        columnName: "table.apartments.col.isDefault",
        enumeration: { isDefault: CommonData.enumYesNo },
        nameFieldDatabase: ["isDefault"],
        editorFieldNames: { isDefault: "table.apartments.editor.isDefault" },
        editorType: { isDefault: "select" },
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.apartments.col.isGeneral",
        enumeration: { isGeneral: CommonData.enumYesNo },
        nameFieldDatabase: ["isGeneral"],
        editorFieldNames: { isGeneral: "table.apartments.editor.isGeneral" },
        editorType: { isGeneral: "select" },
      },
      5: {
        type: "text",
        width: "auto",
        columnName: "table.apartments.col.apartmentName",
        nameFieldDatabase: ["apartmentName"],
        editorFieldNames: { apartmentName: "table.apartments.editor.apartmentName" },
        editorType: { apartmentName: "input text" },
      },
    };
    return tableFields;
  };

  init4 = () => {
    /**
     * Description of the structure of the users table and its menu
     */

    const tableFields = {
      0: {
        type: "button",
        width: "150px",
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
        columnName: "table.users.col.delete",
        enumeration: { isDelete: CommonData.enumYesNo },
        nameFieldDatabase: ["isDelete"],
        editorFieldNames: { isDelete: "table.users.editor.delete" },
        editorType: { isDelete: "select" },
      },
      3: {
        type: "text",
        width: "auto",
        columnName: "table.users.col.token",
        nameFieldDatabase: ["token"],
        editorFieldNames: { token: "table.users.editor.token" },
        editorType: { token: "input text" },
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.users.col.name",
        nameFieldDatabase: ["name", "surname"],
        editorFieldNames: { name: "table.users.editor.name", surname: "table.users.editor.surname" },
        editorType: { name: "input text", surname: "input text" },
        template: {
          name: { separators: ["{DATA_HERE}", "\n"] },
          surname: { separators: ["{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      5: {
        type: "text",
        width: "auto",
        columnName: "Telegram",
        nameFieldDatabase: ["telegram"],
        editorFieldNames: { telegram: "Telegram" },
        editorType: { telegram: "input text" },
      },
      6: {
        type: "text",
        width: "auto",
        columnName: "Viber",
        nameFieldDatabase: ["viber"],
        editorFieldNames: { viber: "Viber" },
        editorType: { viber: "input text" },
      },
      7: {
        type: "text",
        width: "auto",
        columnName: "Email",
        nameFieldDatabase: ["email"],
        editorFieldNames: { email: "Email" },
        editorType: { email: "input text" },
      },
      8: {
        type: "text",
        width: "auto",
        columnName: "table.users.col.languageId",
        enumeration: { languageId: CommonData.enumLanguage },
        nameFieldDatabase: ["languageId"],
        editorFieldNames: { languageId: "table.users.editor.languageId" },
        editorType: { languageId: "select" },
      },
    };
    return tableFields;
  };

  init5 = () => {
    /**
     * Description of the structure of the tasks table and its menu
     */
    const tableFields = {
      0: {
        type: "button",
        width: "150px",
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
        columnName: "table.tasks.col.delete",
        enumeration: { isDelete: CommonData.enumYesNo },
        nameFieldDatabase: ["isDelete"],
        editorFieldNames: { isDelete: "table.tasks.editor.delete" },
        editorType: { isDelete: "select" },
      },
      3: {
        type: "text",
        width: "auto",
        columnName: "table.tasks.col.userId",
        enumeration: { userId: CommonData.enumUser },
        nameFieldDatabase: ["userId"],
        editorFieldNames: { userId: "table.tasks.editor.userId" },
        editorType: { userId: "select" },
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.tasks.col.task",
        enumeration: { task: CommonData.enumTask },
        nameFieldDatabase: ["task"],
        editorFieldNames: { task: "table.tasks.editor.task" },
        editorType: { task: "select" },
      },
    };
    return tableFields;
  };
}
