import { CommonData } from "/js/admin/CommonData.js";

export class StructureBookingSettings {
  constructor(context) {
    this.context = context;
  }
  init = (version) => {
    const methodName = `init${version}`;
    return this[methodName]();
  };
  init1 = () => {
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
        columnName: "table.discounts.col.minimumDaysDiscount",
        nameFieldDatabase: ["minimumDaysDiscount"],
        editorFieldNames: { minimumDaysDiscount: "table.discounts.editor.minimumDaysDiscount" },
        editorType: { minimumDaysDiscount: "input number" },
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.discounts.col.discount",
        nameFieldDatabase: ["discount"],
        editorFieldNames: { discount: "table.discounts.editor.discount" },
        editorType: { discount: "input number" },
      },
    };
    return tableFields;
  };
}
