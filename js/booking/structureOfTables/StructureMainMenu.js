export class StructureMainMenu {
  constructor() {}
  init = (version, context) => {
    const methodName = `init${version}`;
    return this[methodName](context);
  };

  init2 = (context) => {
    const menuCurrency = {};
    for (let index in context.objectCurrencies) {
      const item = context.objectCurrencies[index];
      menuCurrency[index] = {
        action: "changeCurrency",
        value: index,
        label: item.currencyCode,
        backgroundImage: `currency-${item.currencyCode.toLowerCase()}`,
      };
    }
    return { context, menu: menuCurrency, settings: { type: "button", parent: null, children: [], isParentNav: true } };
  };

  init3 = (context) => {
    const menuLanguages = {};
    for (let index in context.objectLanguages) {
      const lang = context.objectLanguages[index];
      if (lang.adminPanel === 0) continue;
      menuLanguages[index] = {
        action: "changeLanguage",
        label: lang.languageName,
        value: index,
        backgroundImage: `flag-${lang.flag}`,
      };
    }
    return { context, menu: menuLanguages, settings: { type: "button", parent: null, children: [], isParentNav: true } };
  };
}
