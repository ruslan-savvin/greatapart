export class StructureBookingCalendar {
  constructor(context) {
    this.context = context;
  }
  init = (version) => {
    const methodName = `init${version}`;
    return this[methodName]();
  };
  init1 = () => {
    //menu on the button
    const menu = {
      0: {
        action: "changeBasePrice",
        label: "table.calendar.menu.changeBasePrice",
      },
      1: {
        action: "changeMinimumStayDays",
        label: "table.calendar.menu.changeMinimumStayDays",
      },
      2: {
        action: "closeDate",
        label: "table.calendar.menu.closeDate",
      },
    };
    return { context: this.context, menu, settings: { type: "button", parent: null, children: [], isParentNav: false } };
  };
}
