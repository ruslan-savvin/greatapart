import { calendarPage } from "/js/admin/Constants.js";
export class StructureMainMenu {
  constructor() {}
  init = (version, context) => {
    const methodName = `init${version}`;
    return this[methodName](context);
  };
  init1 = (context) => {
    const menu3 = {
      0: {
        action: "page1",
        label: "global.nav.page1",
      },
      1: {
        action: "page3",
        label: "global.nav.page3",
      },
    };
    const menu4 = {
      0: {
        action: "page5",
        label: "global.nav.page5",
      },
      1: {
        action: "page6",
        label: "global.nav.page6",
      },
      2: {
        action: "page9",
        label: "global.nav.page9",
      },
    };
    const menu2 = {
      0: {
        action: calendarPage,
        label: "global.nav.calendarPage",
      },
      1: {
        action: "page0",
        label: "global.nav.page0",
      },
      2: {
        action: "page10",
        label: "global.nav.page10",
      },
      3: {
        action: "page4",
        label: "global.nav.page4",
      },
      4: {
        action: "fezjtd",
        label: JSON.stringify(["global.nav.subApartments", " ", "▿"]),
        menu: menu3,
      },
      5: {
        action: "vlgyyc",
        label: JSON.stringify(["global.nav.subSettings", " ", "▿"]),
        menu: menu4,
      },
    };
    if (window.column === 2) delete menu2[0];
    return { context, menu: menu2, settings: { type: "button", parent: null, children: [], isParentNav: true } };
  };

  init2 = (context) => {
    const objectApartments = context.objectApartments;
    const menuApartments = {};
    for (let index in objectApartments) {
      const item = context.objectApartments[index];
      if (item.isGeneral === 1) continue;
      menuApartments[index] = {
        action: "changeApartments",
        value: index,
        label: item.apartmentName,
      };
    }
    return { context, menu: menuApartments, settings: { type: "button", parent: null, children: [], isParentNav: true } };
  };

  init3 = (context) => {
    const menu5 = {};
    for (let index in context.objectLanguages) {
      const lang = context.objectLanguages[index];
      if (lang.adminPanel === 0) continue;
      menu5[index] = {
        action: "changeLanguage",
        label: lang.languageName,
        value: index,
        backgroundImage: `flag-${lang.flag}`,
      };
    }
    return { context, menu: menu5, settings: { type: "button", parent: null, children: [], isParentNav: true } };
  };
}
