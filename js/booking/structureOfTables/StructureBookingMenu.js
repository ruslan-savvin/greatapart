export class StructureBookingMenu {
  constructor() {}

  init = (version, context) => {
    const methodName = `init${version}`;
    return this[methodName](context);
  };

  init1 = (context) => {
    const { maxGuest } = context.objectApartments[window.apartment];
    const menu1 = {};
    for (let index = 0; index < maxGuest; index++) {
      menu1[index] = {
        action: context.ACTIONS.selectAdultsCount,
        label: index + 1,
        value: index + 1,
      };
    }
    return { context, menu: menu1, settings: { type: "button", parent: null, children: [], isParentNav: false } };
  };

  init2 = (context) => {
    const { maxChildren } = context.objectApartments[window.apartment];
    const menu2 = {};
    for (let index = 0; index <= maxChildren; index++) {
      menu2[index] = {
        action: context.ACTIONS.selectChildrenCount,
        label: index,
        value: index,
      };
    }
    return { context, menu: menu2, settings: { type: "button", parent: null, children: [], isParentNav: false } };
  };

  init3 = (context) => {
    const menu3 = {};
    for (let index = 0; index <= 4; index++) {
      menu3[index] = {
        action: context.ACTIONS.selectExtraLinenChangesCount,
        label: index,
        value: index,
      };
    }
    return { context, menu: menu3, settings: { type: "button", parent: null, children: [], isParentNav: false } };
  };

  init4 = (context) => {
    const menu4 = {};
    for (let index = 0; index <= 4; index++) {
      menu4[index] = {
        action: context.ACTIONS.selectExtraCleaningsCount,
        label: index,
        value: index,
      };
    }
    return { context, menu: menu4, settings: { type: "button", parent: null, children: [], isParentNav: false } };
  };
}
