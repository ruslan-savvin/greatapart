import { DynamicForm } from "/js/common/DynamicForm.js";
import { api } from "/js/common/ApiClient.js";
export { translate };

const localTranslationCache = {};
const translate = async (elements, languagePar = null, apartmentPar = 1) => {
  const language = languagePar ?? window.language;
  let keysForQuery = [];
  elements.forEach((element) => {
    if (!element?.dataset?.translate) return;
    getListKeys(element.dataset.translate).forEach((key) => {
      const isMissing =
        localTranslationCache[key] === undefined ||
        localTranslationCache[key][language] === undefined ||
        localTranslationCache[key][language][apartmentPar] === undefined;
      if (isMissing && /^[a-zA-Z][a-zA-Z0-9]*\.[a-zA-Z0-9.]+$/.test(key) && !keysForQuery.includes(key)) {
        keysForQuery.push(key);
      }
    });
  });
  if (keysForQuery.length > 0) {
    /*keysForQuery.forEach((key) => {
      if (localTranslationCache[key] === undefined) localTranslationCache[key] = {};
      if (localTranslationCache[key][language] === undefined) localTranslationCache[key][language] = {};
      if (localTranslationCache[key][language][apartmentPar] === undefined) {
        localTranslationCache[key][language][apartmentPar] = { textValue: key };
      }
    });*/
    const sqlInQueryString = keysForQuery.map((k) => `'${k}'`).join(",");
    const dataRequest = new DynamicForm();
    dataRequest.callPhpLoader = ["/src/GatewayPublicData.php", "reference/notAuthorization/fetch"];
    dataRequest.queryParams = {
      tables: ["localization"],
      where: `WHERE localization.textKey IN (${sqlInQueryString}) AND localization.languageId IN (${language})  AND localization.apartmentId IN (${apartmentPar})`,
    };
    await api.safeLoad([dataRequest.load()]);
    if (dataRequest.inPutData) {
      Object.keys(dataRequest.inPutData).forEach((key) => {
        if (!localTranslationCache[key]) localTranslationCache[key] = {};
        Object.keys(dataRequest.inPutData[key]).forEach((lang) => {
          localTranslationCache[key][lang] = Object.assign(localTranslationCache[key][lang] || {}, dataRequest.inPutData[key][lang]);
        });
      });
    }
  }
  elements.forEach((element) => {
    const targetElement = element.querySelector("[data-translate]") || element;
    if (!targetElement?.dataset?.translate) return;
    const finalValue = setValues(targetElement.dataset.translate, language, apartmentPar);
    if (["INPUT", "TEXTAREA"].includes(targetElement.tagName)) {
      targetElement.value = finalValue;
    } else {
      const prop = /<span/i.test(String(finalValue)) ? "innerHTML" : "textContent";
      targetElement[prop] = finalValue;
    }
  });
};

const getListKeys = (input) => {
  if (typeof input === "string" && input.trim().startsWith("[")) {
    try {
      return JSON.parse(input.replace(/'/g, '"'));
    } catch {
      return [String(input).trim()];
    }
  } else {
    return [String(input).trim()];
  }
};

const parseArrayPipeline = (array, languagePar = null, apartmentPar = 1) => {
  let result = "";
  languagePar ??= window.language;
  let i = 0;
  while (i < array.length) {
    const item = array[i];
    if (typeof item === "string" || typeof item === "number") {
      const strItem = String(item).trim();
      if (/^[a-zA-Z][a-zA-Z0-9_]*\.[a-zA-Z0-9_.]+$/.test(strItem)) {
        let textTemplate = localTranslationCache[strItem]?.[languagePar]?.[apartmentPar]?.textValue || strItem;
        const placeholderCount = (textTemplate.match(/%s/g) || []).length;
        if (placeholderCount > 0) {
          const params = array.slice(i + 1, i + 1 + placeholderCount);
          params.forEach((param) => {
            const translatedParam = setValues(param, languagePar, apartmentPar);
            textTemplate = textTemplate.replace("%s", () => translatedParam);
          });
          i += 1 + placeholderCount;
        } else {
          i++;
        }
        result += textTemplate;
      } else {
        result += item;
        i++;
      }
    } else {
      result += setValues(item, languagePar, apartmentPar);
      i++;
    }
  }
  return result;
};

const setValues = (input, languagePar, apartmentPar) => {
  let parsed = input;
  if (typeof input === "string" && input.trim().startsWith("[")) {
    try {
      parsed = JSON.parse(input.replace(/'/g, '"'));
    } catch {
      parsed = input;
    }
  }
  if (Array.isArray(parsed)) {
    return parseArrayPipeline(parsed, languagePar, apartmentPar);
  }
  const k = String(parsed).trim();
  if (/^[a-zA-Z][a-zA-Z0-9_]*\.[a-zA-Z0-9_.]+$/.test(k)) {
    return localTranslationCache[k]?.[languagePar]?.[apartmentPar]?.textValue || k;
  }
  return parsed;
};
