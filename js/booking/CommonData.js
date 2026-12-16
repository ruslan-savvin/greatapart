import { DynamicForm } from "/js/common/DynamicForm.js";
import { api } from "/js/common/ApiClient.js";

export class CommonData {
  static objectLanguages = {};
  static objectCurrencies = {};
  static objectApartments = {};
  static environment = "";
  static enumLanguage = {};
  static enumCurrencies = {};
  static enumYesNo = {};
  static enumNumbers = {};
  static captchaSitekey = null;

  static getData = (objName) => {
    return CommonData[objName];
  };

  static getDataFromServer = async () => {
    const dataRequest1 = new DynamicForm();
    dataRequest1.callPhpLoader = ["/src/GatewayPublicData.php", "reference/notAuthorization/fetch"];
    dataRequest1.queryParams = {
      tables: ["languages"],
      where: "WHERE languages.isDelete <> 1",
    };

    const dataRequest2 = new DynamicForm();
    dataRequest2.callPhpLoader = ["/src/GatewayPublicData.php", "reference/notAuthorization/fetch"];
    dataRequest2.queryParams = {
      tables: ["currencies"],
      where: "WHERE currencies.isDelete <> 1",
    };

    const dataRequest3 = new DynamicForm();
    dataRequest3.callPhpLoader = ["/src/GatewayPublicData.php", "environment/notAuthorization/fetch"];

    const dataRequest4 = new DynamicForm();
    dataRequest4.callPhpLoader = ["/src/GatewayPublicData.php", "reference/notAuthorization/fetch"];
    dataRequest4.queryParams = {
      tables: ["apartments"],
    };

    const dataRequest5 = new DynamicForm();
    dataRequest5.callPhpLoader = ["/src/GatewayPublicData.php", "reference/notAuthorization/fetch"];
    dataRequest5.queryParams = {
      select: { 0: { action: "+", prefix: "generalSettings", columns: "captchaSitekey" } },
      tables: ["generalSettings"],
    };

    const loadingPromises = [dataRequest1.load(), dataRequest2.load(), dataRequest3.load(), dataRequest4.load(), dataRequest5.load()];
    await api.safeLoad(loadingPromises);

    CommonData.objectLanguages = dataRequest1.inPutData;
    CommonData.objectCurrencies = dataRequest2.inPutData;
    CommonData.environment = dataRequest3.inPutData[0].environment;
    CommonData.objectApartments = dataRequest4.inPutData;
    CommonData.captchaSitekey = dataRequest5.inPutData[0]["captchaSitekey"];

    CommonData.enumLanguage = Object.freeze(CommonData.getEnumeration(CommonData.objectLanguages, "languageCode"));
    CommonData.enumCurrency = Object.freeze(CommonData.getEnumeration(CommonData.objectCurrencies, "currencyCode"));
    CommonData.enumYesNo = Object.freeze({
      0: "enumeration.yesNo.no",
      1: "enumeration.yesNo.yes",
    });
    CommonData.enumNumbers = Object.freeze({
      0: "0",
      1: "1",
      2: "2",
      3: "3",
      4: "4",
      5: "5",
    });
  };

  static getEnumeration = (data, columnName) => {
    return Object.fromEntries(Object.entries(data).map(([id, d]) => [id, d[columnName]]));
  };
}
