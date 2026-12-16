import { CommonData } from "/js/admin/CommonData.js";

export class StructureChannel {
  constructor(context) {
    this.context = context;
  }
  init = (version) => {
    const methodName = `init${version}`;
    return this[methodName]();
  };
  init2 = () => {
    /**
     * Description of the structure of the prices table and its menu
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
        columnName: "table.prices.col.delete",
        enumeration: { isDelete: CommonData.enumYesNo },
        nameFieldDatabase: ["isDelete"],
        editorFieldNames: { isDelete: "table.prices.editor.delete" },
        editorType: { isDelete: "select" },
      },
      3: {
        type: "text",
        width: "auto",
        columnName: "table.prices.col.bookingSystemName",
        nameFieldDatabase: ["bookingSystemName"],
        editorFieldNames: { bookingSystemName: "table.prices.editor.bookingSystemName" },
        editorType: { bookingSystemName: "input text" },
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.prices.col.currencyId",
        enumeration: { currencyId: CommonData.enumCurrency },
        nameFieldDatabase: ["currencyId"],
        editorFieldNames: { currencyId: "table.prices.editor.currencyId" },
        editorType: { currencyId: "select" },
      },
      5: {
        type: "text",
        width: "auto",
        columnName: "table.prices.col.percent",
        nameFieldDatabase: ["percent"],
        editorFieldNames: { percent: "table.prices.editor.percent" },
        editorType: { percent: "input number" },
      },
      6: {
        type: "text",
        width: "auto",
        columnName: "table.prices.col.discount",
        nameFieldDatabase: ["discount"],
        editorFieldNames: { discount: "table.prices.editor.discount" },
        editorType: { discount: "input number" },
        editorSkipValidation: ["discount"],
      },
      7: {
        type: "text",
        width: "auto",
        columnName: "table.prices.col.minimumStay",
        nameFieldDatabase: ["minimumStay"],
        editorFieldNames: { minimumStay: "table.prices.editor.minimumStay" },
        editorType: { minimumStay: "input number" },
      },
      8: {
        type: "text",
        width: "auto",
        columnName: "table.prices.col.maximumStay",
        nameFieldDatabase: ["maximumStay"],
        editorFieldNames: { maximumStay: "table.prices.editor.maximumStay" },
        editorType: { maximumStay: "input number" },
      },
      9: {
        type: "text",
        width: "auto",
        columnName: "table.prices.col.channelPriceName",
        nameFieldDatabase: ["channelPriceName"],
        editorFieldNames: { channelPriceName: "table.prices.editor.channelPriceName" },
        editorType: { channelPriceName: "input text" },
      },
    };
    return tableFields;
  };
}
