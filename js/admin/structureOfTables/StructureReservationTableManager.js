import { CommonData } from "/js/admin/CommonData.js";

export class StructureReservationTableManager {
  constructor(context) {
    this.context = context;
  }
  init = (version, objectId) => {
    const methodName = `init${version}`;
    return this[methodName](objectId);
  };

  init1 = () => {
    /*
     *bookings table structure
     */
    const menu = {
      0: {
        action: "cancelBooking",
        label: "table.bookings.menu.cancelBooking",
      },
      1: {
        action: "sendMessage",
        label: "table.bookings.menu.sendMessageGuest",
        modalDialogHandledExternally: true,
      },
      2: {
        action: "edit",
        label: "global.menu.edit",
      },
    };
    const menuNewTableOpen = {
      0: {
        action: "newTableOpen",
        nestedtabletype: "invoices",
        onBeforeModalOpen: true,
        flatExecution: true,
      },
    };
    const localMenuHeader = JSON.parse(JSON.stringify(CommonData.classicMenuHeader));
    localMenuHeader[1].confirmKey = "table.bookings.editor.saveBooking";
    const tableFields = {
      0: {
        type: "button",
        width: "150px",
        menu: menu,
        menuHeader: localMenuHeader,
      },
      1: {
        type: "line number",
        width: "auto",
        columnName: "№",
      },
      2: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.date",
        enumeration: { completed: CommonData.enumYesNo },
        nameFieldDatabase: ["completed", "id", "dateBooking", "timeBooking"],
        editorFieldNames: { completed: "table.bookings.editor.isCompleted" },
        editorType: { completed: "select" },
        availableForMenu: { completed: ["edit"] },
        template: {
          completed: { separators: ["table.bookings.val.completed", " ", "{DATA_HERE}", "\n"] },
          id: { separators: ["№ ", "{DATA_HERE}", "\n"] },
          dateBooking: { separators: ["", "{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      3: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.cost",
        enumeration: { currencyId: CommonData.enumCurrency, currencyBaseId: CommonData.enumCurrency },
        nameFieldDatabase: ["amount", "currencyId", "rate", "baseAmount", "currencyBaseId"],
        editorFieldNames: { currencyId: "table.bookings.editor.currencyId" }, //amount: "table.bookings.editor.amount",
        editorType: { currencyId: "select" }, //amount: "input number",
        availableForMenu: { currencyId: ["add"] }, //amount: ["edit", "add"],
        template: {
          amount: { separators: ["{DATA_HERE}", " "] },
          currencyId: { separators: ["{DATA_HERE}", "\n"] },
          rate: { separators: ["table.bookings.val.rate", " ", "{DATA_HERE}", "\n"] },
          baseAmount: { separators: ["{DATA_HERE}", " "] },
        },
        preLine: true,
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.costAdjustment",
        enumeration: { currencyBaseId: CommonData.enumCurrency },
        nameFieldDatabase: ["correction", "currencyBaseId"],
        editorFieldNames: { correction: "table.bookings.editor.correction" },
        editorType: { correction: "input number" },
        availableForMenu: { correction: ["edit"] },
        editorSkipValidation: ["correction"],
        template: {
          correction: {
            separators: ["<span class={CLASS__HERE}>", "{DATA_HERE}", " "],
            where: [{ condition: "greaterThanZero", className: "warning" }],
          },
          currencyBaseId: {
            separators: ["{DATA_HERE}", "</span>"],
          },
        },
        preLine: true,
      },
      5: {
        type: "table",
        width: "auto",
        menu: menuNewTableOpen,
        columnName: "table.bookings.col.payments",
        enumeration: { currencyBaseId: CommonData.enumCurrency },
        nameFieldDatabase: ["total_held", "total_paid", "currencyBaseId"],
        template: {
          total_held: {
            separators: ["<span class={CLASS__HERE}>", "table.bookings.val.hold", " ", "{DATA_HERE}", "</span>", "\n"],
            where: [{ condition: "greaterThanZero", className: "warning" }],
          },
          total_paid: {
            separators: ["<span class={CLASS__HERE}>", "table.bookings.val.paid", " ", "{DATA_HERE}", "</span>", "\n"],
            where: [{ condition: "greaterThanZero", className: "positive" }],
          },
        },
        preLine: true,
      },
      6: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.balance",
        enumeration: { currencyBaseId: CommonData.enumCurrency },
        nameFieldDatabase: ["datePayment", "balance_to_pay", "currencyBaseId"],
        template: {
          balance_to_pay: {
            separators: ["<span class={CLASS__HERE}>", "{DATA_HERE}", "</span>"],
            where: [
              { condition: "lessThanZero", className: "negative" },
              { condition: "equalToZero", className: "positive" },
              { condition: "greaterThanZero", className: "warning" },
            ],
          },
          datePayment: {
            separators: ["<span class={CLASS__HERE}>", "{DATA_HERE}", "</span>"],
            where: [{ condition: "isOverdue", extraField: { balance: "balance_to_pay" }, className: "negative" }],
          },
        },
        preLine: true,
      },
      7: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.cancellationDeadline",
        enumeration: { reasonCancellation: CommonData.enumReasonCancellation },
        nameFieldDatabase: ["canceled", "dateCancellation", "reasonCancellation"],
        editorFieldNames: { reasonCancellation: "table.bookings.editor.reasonCancellation" },
        editorType: { reasonCancellation: "select" },
        availableForMenu: { reasonCancellation: ["edit", "cancelBooking"] },
        template: {
          canceled: { separators: [""] },
          dateCancellation: { separators: ["{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      8: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.guestName",
        enumeration: { languageId: CommonData.enumLanguage },
        nameFieldDatabase: ["languageId", "name", "surname"],
        editorFieldNames: {
          languageId: "table.bookings.editor.language",
          name: "table.bookings.editor.name",
          surname: "table.bookings.editor.surname",
        },
        editorType: { languageId: "select", name: "input text", surname: "input text" },
        availableForMenu: { languageId: ["edit", "add"], surname: ["edit", "add"], name: ["edit", "add"] },
        template: {
          languageId: { separators: ["{DATA_HERE}", "\n"] },
          name: { separators: ["{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      9: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.stayDates",
        nameFieldDatabase: ["dateArrival", "dateDeparture"],
        availableForMenu: { dateArrival: ["add"], dateDeparture: ["add"] },
        editorFieldNames: { dateArrival: "table.bookings.editor.dateArrival", dateDeparture: "table.bookings.editor.dateDeparture" },
        editorType: { dateArrival: "input date", dateDeparture: "input date" },
        template: {
          dateArrival: { separators: ["{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      10: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.quantity",
        nameFieldDatabase: ["countNights", "countAdultGuest", "countChildren"],
        availableForMenu: { countAdultGuest: ["add"], countChildren: ["add"] },
        editorFieldNames: { countAdultGuest: "table.bookings.editor.countAdultGuest", countChildren: "table.bookings.editor.countChildren" },
        editorType: { countAdultGuest: "input number", countChildren: "input number" },
        editorSkipValidation: ["countChildren"],
        template: {
          countNights: { separators: ["table.bookings.val.countNights", "{DATA_HERE}", "\n"] },
          countAdultGuest: { separators: ["table.bookings.val.countAdultGuest", "{DATA_HERE}", "\n"] },
          countChildren: { separators: ["table.bookings.val.countChildren", "{DATA_HERE}", ""] },
        },
        preLine: true,
      },
      11: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.source",
        enumeration: { reservationSource: CommonData.enumReservationSource },
        nameFieldDatabase: ["reservationSource", "bookingNumberChannelManager"],
        template: {
          reservationSource: { separators: [" ", "{DATA_HERE}", "\n"] },
          bookingNumberChannelManager: { separators: [" ", "{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      12: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.additionalServices",
        enumeration: { countAdditionalBedLinenChange: CommonData.enumNumbers, countAdditionalCleaning: CommonData.enumNumbers },
        nameFieldDatabase: ["countAdditionalBedLinenChange", "countAdditionalCleaning"],
        editorFieldNames: {
          countAdditionalBedLinenChange: "table.bookings.editor.countAdditionalBedLinenChange",
          countAdditionalCleaning: "table.bookings.editor.countAdditionalCleaning",
        },
        editorType: { countAdditionalBedLinenChange: "select", countAdditionalCleaning: "select" },
        availableForMenu: { countAdditionalBedLinenChange: ["add"], countAdditionalCleaning: ["add"] },
        allowZero: ["countAdditionalBedLinenChange", "countAdditionalCleaning"],
        template: {
          countAdditionalBedLinenChange: { separators: ["table.bookings.val.countAdditionalBedLinenChange", " ", "{DATA_HERE}", "\n"] },
          countAdditionalCleaning: { separators: ["table.bookings.val.countAdditionalCleaning", " ", "{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      13: {
        type: "text",
        width: "auto",
        columnName: "table.bookings.col.wishes",
        nameFieldDatabase: ["wishes"],
        editorFieldNames: {
          wishes: "table.bookings.editor.wishes",
        },
        editorType: { wishes: "textarea" },
        editorSkipValidation: ["wishes"],
        availableForMenu: { wishes: ["edit", "add"] },
      },
      14: {
        width: "auto",
        columnName: "",
        enumeration: { selectSubject: CommonData.enumMessageSubjects },
        nameFieldDatabase: ["usedTemplates", "selectSubject", "subject", "notification"],
        editorFieldNames: {
          selectSubject: "modalWindow.inscription.selectSubject",
          usedTemplates: "Templates",
          subject: "modalWindow.inscription.subject",
          notification: "modalWindow.inscription.message",
        },
        editorType: { usedTemplates: "p", selectSubject: "select", subject: "textarea", notification: "textarea" },
        availableForMenu: { selectSubject: ["sendMessage"], usedTemplates: ["sendMessage"], subject: ["sendMessage"], notification: ["sendMessage"] },
      },
      15: {
        type: "text",
        width: "auto",
        columnName: "Messengers",
        nameFieldDatabase: ["telegram", "viber", "email"],
        editorFieldNames: {
          telegram: "telegram",
          viber: "viber",
          email: "email",
        },
        editorType: { telegram: "input text", viber: "input text", email: "input text" },
        editorSkipValidation: ["telegram", "viber", "email"],
        template: {
          telegram: { separators: ["telegram", " ", "{DATA_HERE}", "\n"] },
          viber: { separators: ["viber", " ", "{DATA_HERE}", "\n"] },
          email: { separators: ["email", " ", "{DATA_HERE}"] },
        },
        preLine: true,
        availableForMenu: { telegram: ["edit", "add"], viber: ["edit", "add"], email: ["edit", "add"] },
      },
    };
    return tableFields;
  };

  init4 = (objectId) => {
    /**
     * Description of the structure of the boolings table filter
     */
    const menuFilter = {
      0: {
        action: "toggleCheckbox",
        storage: objectId + ":filters:completed:0",
        label: "table.bookings.menu.bookingIncomplete",
        onBeforeModalOpen: true,
        checkbox: true,
      },
    };
    return menuFilter;
  };

  init2 = () => {
    /*
     *Invoice table structure
     */
    const menuHeader = {
      0: {
        action: "add",
        label: "global.menu.add",
      },
      1: {
        action: "save",
        label: "global.menu.save",
        confirmKey: "table.bookings.editor.saveInvoice",
      },
    };
    const menu = {
      0: {
        action: "del",
        label: "global.menu.delete",
      },
      1: {
        action: "sendInvoice",
        label: "table.invoices.menu.sendInvoice",
      },
    };
    const menuNewTableOpen = {
      0: {
        action: "newTableOpen",
        nestedtabletype: "payments",
        onBeforeModalOpen: true,
        flatExecution: true,
      },
    };
    const tableFields = {
      0: {
        type: "button",
        width: "auto",
        menuHeader: menuHeader,
        menu: menu,
      },
      1: {
        type: "a",
        width: "auto",
        columnName: "table.invoices.col.date",
        enumeration: { languageId: CommonData.enumLanguage },
        nameFieldDatabase: ["bookingId", "id", "date", "time", "languageId"],
        editorFieldNames: { languageId: "table.invoices.editor.languageId" },
        editorType: { languageId: "select" },
        availableForMenu: { languageId: ["add"] },
        template: {
          bookingId: { separators: ["№ ", "{DATA_HERE}", "_"] },
          id: { separators: ["{DATA_HERE}", "\n"] },
          date: { separators: ["{DATA_HERE}", "\n"] },
          time: { separators: ["{DATA_HERE}", "\n"] },
        },
        link: "invoiceLink",
        preLine: true,
      },
      2: {
        type: "text",
        width: "auto",
        columnName: "table.invoices.col.cost",
        enumeration: { currencyId: CommonData.enumCurrency, currencyBaseId: CommonData.enumCurrency },
        nameFieldDatabase: ["amount", "currencyId", "rate", "baseAmount", "currencyBaseId"],
        editorFieldNames: { amount: "table.invoices.editor.amount", currencyId: "table.invoices.editor.currencyId" },
        editorType: { amount: "input number", currencyId: "select" },
        availableForMenu: { amount: ["add", "add"], currencyId: ["add", "add"] },
        template: {
          amount: { separators: ["{DATA_HERE}", " "] },
          currencyId: { separators: ["{DATA_HERE}", "\n"] },
          rate: { separators: ["table.bookings.val.rate", " ", "{DATA_HERE}", "\n"] },
          baseAmount: { separators: ["{DATA_HERE}", " "] },
        },
        preLine: true,
      },
      3: {
        type: "table",
        width: "auto",
        menu: menuNewTableOpen,
        columnName: "table.invoices.col.payments",
        enumeration: { currencyBaseId: CommonData.enumCurrency },
        nameFieldDatabase: ["total_held", "total_paid", "currencyBaseId"],
        template: {
          total_held: {
            separators: ["<span class={CLASS__HERE}>", "table.bookings.val.hold", " ", "{DATA_HERE}", "</span>", "\n"],
            where: [{ condition: "greaterThanZero", className: "warning" }],
          },
          total_paid: {
            separators: ["<span class={CLASS__HERE}>", "table.bookings.val.paid", " ", "{DATA_HERE}", "</span>", "\n"],
            where: [{ condition: "greaterThanZero", className: "positive" }],
          },
        },
        preLine: true,
      },
      4: {
        type: "text",
        width: "auto",
        columnName: "table.invoices.col.balance",
        enumeration: { currencyBaseId: CommonData.enumCurrency },
        nameFieldDatabase: ["balance_to_pay", "currencyBaseId"],
        template: {
          balance_to_pay: {
            separators: ["<span class={CLASS__HERE}>", "{DATA_HERE}", "</span>"],
            where: [
              { condition: "lessThanZero", className: "negative" },
              { condition: "equalToZero", className: "positive" },
              { condition: "greaterThanZero", className: "warning" },
            ],
          },
        },
        preLine: true,
      },
      5: {
        width: "auto",
        columnName: "",
        enumeration: { selectSubject: CommonData.enumMessageInvoice },
        nameFieldDatabase: ["usedTemplates", "selectSubject", "subject", "notification"],
        editorFieldNames: {
          usedTemplates: "Templates",
          selectSubject: "modalWindow.inscription.selectSubject",
          subject: "modalWindow.inscription.subject",
          notification: "modalWindow.inscription.message",
        },
        editorType: { usedTemplates: "p", selectSubject: "select", subject: "textarea", notification: "textarea" },
        availableForMenu: { usedTemplates: ["sendInvoice"], selectSubject: ["sendInvoice"], subject: ["sendInvoice"], notification: ["sendInvoice"] },
      },
      6: {
        type: "text",
        width: "auto",
        columnName: "table.invoices.col.invoiceType",
        enumeration: { invoiceType: CommonData.enumInvoiceType },
        nameFieldDatabase: ["invoiceType"],
        editorFieldNames: { invoiceType: "table.invoices.col.invoiceType" },
        editorType: { invoiceType: "select" },
        availableForMenu: { invoiceType: ["add"] },
      },
    };
    return tableFields;
  };

  init3 = () => {
    /*
     *Payments table structure
     */
    const menu = {
      0: {
        action: "edit",
        label: "global.menu.addReceipt",
      },
      1: {
        action: "openReceiptPdf",
        label: "table.payments.menu.openReceipt",
      },
      2: {
        action: "sendReceipt",
        label: "table.payments.menu.sendReceipt",
      },
    };

    const menuOpenReceipt = {
      0: {
        action: "openReceiptPdf",
        flatExecution: true,
      },
    };

    const menuHeader = {
      0: {
        action: "addPayment",
        label: "global.menu.add",
      },
      1: {
        action: "save",
        label: "global.menu.save",
        confirmKey: "forma.global.button.save",
      },
    };

    const tableFields = {
      0: {
        type: "button",
        width: "auto",
        menuHeader: menuHeader,
        menu: menu,
      },
      1: {
        type: "text",
        width: "auto",
        columnName: "№",
        nameFieldDatabase: ["bookingId", "invoiceId", "date", "time"],
        template: {
          bookingId: {
            separators: ["№ ", "{DATA_HERE}", "_"],
          },
          invoiceId: {
            separators: ["{DATA_HERE}", "\n"],
          },
          date: {
            separators: ["{DATA_HERE}", "\n"],
          },
        },
        preLine: true,
      },
      2: {
        type: "text",
        width: "auto",
        columnName: "table.payments.col.typeAndStatus",
        enumeration: { status: CommonData.enumPaymentsStatus, paymentType: CommonData.enumPaymentType },
        nameFieldDatabase: ["paymentType", "status"],
        editorFieldNames: { paymentType: "global.editor.paymentType", status: "global.editor.status" },
        editorType: { paymentType: "select", status: "select" },
        availableForMenu: { paymentType: ["addPayment"], status: ["addPayment"] },
        template: {
          paymentType: {
            separators: ["{DATA_HERE}", "\n"],
          },
          status: {
            separators: ["<span class={CLASS__HERE}>", "{DATA_HERE}", "</span>"],
            where: [
              { condition: "isWaitingAuth", className: "warning" },
              { condition: "isApproved", className: "positive" },
              { condition: "isRefunded", className: "negative" },
              { condition: "isVoided", className: "negative" },
            ],
          },
        },
        preLine: true,
      },
      3: {
        type: "text",
        width: "auto",
        columnName: "table.payments.col.payments",
        enumeration: { currencyId: CommonData.enumCurrency, currencyBaseId: CommonData.enumCurrency },
        nameFieldDatabase: ["amount", "currencyId", "rate", "baseAmount", "currencyBaseId"],
        editorSkipValidation: ["amount", "currencyId"],
        editorFieldNames: { currencyId: "global.editor.currencyId", amount: "global.editor.amount" },
        editorType: { currencyId: "select", amount: "input number" },
        availableForMenu: { amount: ["addPayment"], currencyId: ["addPayment"] },
        template: {
          amount: { separators: ["{DATA_HERE}", " "] },
          currencyId: { separators: ["{DATA_HERE}", "\n"] },
          rate: { separators: ["table.bookings.val.rate", " ", "{DATA_HERE}", "\n"] },
          baseAmount: { separators: ["{DATA_HERE}", " "] },
          currencyBaseId: { separators: ["{DATA_HERE}", "\n"] },
        },
        preLine: true,
      },
      4: {
        type: "text",
        width: "auto",
        menu: menuOpenReceipt,
        columnName: "table.payments.col.fiscalReceipt",
        nameFieldDatabase: ["fiscalReceiptNumer"],
        editorFieldNames: { fiscalReceiptNumer: "table.payments.editor.fiscalReceipt" },
        editorType: { fiscalReceiptNumer: "input text" },
        availableForMenu: { fiscalReceiptNumer: ["edit"] },
      },
    };
    return tableFields;
  };
}
