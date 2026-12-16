import { CommonData } from "/js/admin/CommonData.js";

export class StructureLocalizationReference {
  constructor(context) {
    this.context = context;
  }
  init = (version, tableObjectId) => {
    const methodName = `init${version}`;
    return this[methodName](tableObjectId);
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
        type: "text",
        width: "auto",
        columnName: "table.localizations.col.languageId",
        enumeration: { languageId: CommonData.enumLanguage },
        nameFieldDatabase: ["languageId"],
        editorFieldNames: { languageId: "table.localizations.col.languageId" },
        editorType: { languageId: "select" },
      },
      2: {
        type: "text",
        width: "auto",
        columnName: "table.localizations.col.apartments",
        nameFieldDatabase: ["apartmentId"],
        enumeration: { apartmentId: CommonData.enumApartment },
        editorFieldNames: { apartmentId: "table.localizations.col.apartments" },
        editorType: { apartmentId: "select" },
        editorSkipValidation: ["apartmentId"],
      },
      3: {
        type: "text",
        width: "auto",
        textPosition: "start",
        columnName: "table.localizations.col.textValue",
        nameFieldDatabase: ["textValue"],
        editorFieldNames: { textValue: "table.localizations.col.textValue" },
        editorType: { textValue: "textarea" },
      },
      4: {
        type: "text",
        width: "auto",
        textPosition: "start",
        columnName: "table.localizations.col.textKey",
        nameFieldDatabase: ["textKey"],
        notTranslate: true,
        editorFieldNames: { textKey: "table.localizations.col.textKey" },
        editorType: { textKey: "input text" },
      },
    };
    return tableFields;
  };
}
