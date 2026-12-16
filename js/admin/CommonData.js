import { DynamicForm } from "/js/common/DynamicForm.js";
import { api } from "/js/common/ApiClient.js";

export class CommonData {
  static objectLanguages = {};
  static objectApartments = {};
  static objectCurrencies = {};
  static objectUsers = {};
  static objectImageResizes = {};
  static environment = "";

  static enumLanguage = {};
  static enumCurrencies = {};
  static enumUser = {};
  static enumGeust = {};
  static enumResize = {};
  static enumYesNo = {};
  static enumReasonCancellation = {};
  static enumReservationSource = {};
  static enumNumbers = {};

  static getData = (objName) => {
    return CommonData[objName];
  };

  static getDataFromServer = async () => {
    const dataRequest2 = new DynamicForm();
    dataRequest2.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
    dataRequest2.queryParams = {
      select: { 0: { action: "+", prefix: "languages", columns: "*" } },
      tables: ["languages"],
      where: "WHERE languages.isDelete <> 1",
      buildMap: [["id"], ["flag", "languageName", "adminPanel", "languageCode"]],
    };
    const dataRequest3 = new DynamicForm();
    dataRequest3.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
    dataRequest3.queryParams = {
      select: { 0: { action: "+", prefix: "apartments", columns: "checkOutTime,id,apartmentName,periodLength,isDefault,isGeneral" } },
      tables: ["apartments"],
      where: "WHERE apartments.isDelete <> 1",
      buildMap: [["id"], ["apartmentName", "periodLength", "isDefault", "isGeneral", "checkOutTime"]],
    };
    const dataRequest4 = new DynamicForm();
    dataRequest4.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
    dataRequest4.queryParams = {
      select: { 0: { action: "+", prefix: "currencies", columns: "id,currencyCode ,currencySign,baseWebsite" } },
      tables: ["currencies"],
      where: "WHERE currencies.isDelete <> 1",
      buildMap: [["id"], ["currencySign", "baseWebsite", "currencyCode"]],
    };
    const dataRequest6 = new DynamicForm();
    dataRequest6.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
    dataRequest6.queryParams = {
      select: { 0: { action: "+", prefix: "users", columns: "*" }, 1: { columns: "CONCAT(users.name, ' ', users.surname) AS nameSurname" } },
      tables: ["users"],
      where: "WHERE users.isDelete <> 1",
      buildMap: [["id"], ["nameSurname"]],
    };
    const dataRequest7 = new DynamicForm();
    dataRequest7.callPhpLoader = ["/src/GatewayAuthorizedData.php", "reference/authorization/fetch"];
    dataRequest7.queryParams = {
      select: { 0: { action: "+", prefix: "imageResizes", columns: "resize" } },
      tables: ["imageResizes"],
      buildMap: [["resize"]],
    };
    const dataRequest8 = new DynamicForm();
    dataRequest8.callPhpLoader = ["/src/GatewayAuthorizedData.php", "environment/authorization/fetch"];

    const loadingPromises = [
      dataRequest2.load(),
      dataRequest3.load(),
      dataRequest4.load(),
      dataRequest6.load(),
      dataRequest7.load(),
      dataRequest8.load(),
    ];
    await api.safeLoad(loadingPromises);

    CommonData.objectLanguages = dataRequest2.inPutData;
    CommonData.objectApartments = dataRequest3.inPutData;
    CommonData.objectCurrencies = dataRequest4.inPutData;
    CommonData.objectUsers = dataRequest6.inPutData;
    CommonData.objectImageResizes = dataRequest7.inPutData;
    CommonData.environment = dataRequest8.inPutData[0].environment;

    CommonData.enumLanguage = Object.freeze(CommonData.getEnumeration(CommonData.objectLanguages, "languageCode"));
    CommonData.enumCurrency = Object.freeze(CommonData.getEnumeration(CommonData.objectCurrencies, "currencyCode"));
    CommonData.enumApartment = Object.freeze(CommonData.getEnumeration(CommonData.objectApartments, "apartmentName"));
    CommonData.enumUser = Object.freeze(CommonData.getEnumeration(CommonData.objectUsers, "nameSurname"));
    CommonData.enumPaymentType = Object.freeze({
      1: "enumeration.paymentType.hold",
      2: "enumeration.paymentType.available",
      3: "enumeration.paymentType.cash",
    });
    CommonData.enumInvoiceType = Object.freeze({
      1: "enumeration.InvoiceType.internal",
      2: "enumeration.InvoiceType.paymentSystem",
    });
    CommonData.enumPaymentsStatus = Object.freeze({
      1: "enumeration.paymentsStatus.approved",
      2: "enumeration.paymentsStatus.waitingAuthComplete",
      3: "enumeration.paymentsStatus.voided",
      4: "enumeration.paymentsStatus.refunded",
    });
    CommonData.enumResize = Object.freeze({
      "-1": "Original",
      400: "400",
      800: "800",
      1200: "1200",
      1920: "1920",
    });
    CommonData.enumYesNo = Object.freeze({
      0: "enumeration.yesNo.no",
      1: "enumeration.yesNo.yes",
    });
    CommonData.enumReasonCancellation = Object.freeze({
      0: "enumeration.reasonCancellation.notCanceled",
      1: "enumeration.reasonCancellation.request",
      2: "enumeration.reasonCancellation.prepayment",
    });
    CommonData.enumNumbers = Object.freeze({
      0: "0",
      1: "1",
      2: "2",
      3: "3",
      4: "4",
      5: "5",
    });
    CommonData.enumReservationSource = Object.freeze({
      1: "enumeration.reservationSource.site",
      2: "enumeration.reservationSource.adminPanel",
      3: "enumeration.reservationSource.channel",
    });
    CommonData.enumTask = Object.freeze({
      1: "Daily task",
      2: "new task 1",
      3: "new task 2",
      4: "new task 3",
    });
    CommonData.enumMessageSubjects = Object.freeze({
      0: "enumeration.guestNotification.customSubject",
      1: "enumeration.guestNotification.bookingConfirmation", // Booking confirmation
      2: "enumeration.guestNotification.checkInInstructions", // Check-in instructions
      3: "enumeration.guestNotification.welcomeStay", // Welcome note (Wi-Fi, etc.)
      4: "enumeration.guestNotification.checkOutReminder", // Check-out reminder
      5: "enumeration.guestNotification.thankYouFeedback", // Thank you & feedback request
    });
    CommonData.enumMessageInvoice = Object.freeze({
      0: "enumeration.guestNotification.invoiceForPayment", // Invoice for payment
    });

    CommonData.classicMenuHeader = {
      0: {
        action: "add",
        label: "global.menu.add",
      },
      1: {
        action: "save",
        label: "global.menu.save",
        confirmKey: "forma.global.button.save",
      },
    };
    CommonData.classicMenu = {
      0: {
        action: "del",
        label: "global.menu.delete",
      },
      1: {
        action: "edit",
        label: "global.menu.edit",
      },
    };
  };

  static getEnumeration = (data, columnName) => {
    return Object.fromEntries(Object.entries(data).map(([id, d]) => [id, d[columnName]]));
  };
}
