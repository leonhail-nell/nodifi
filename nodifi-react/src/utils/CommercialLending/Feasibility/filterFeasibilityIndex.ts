const sanitise = (value: string | undefined) => value?.trim()?.toLocaleLowerCase() ?? '';

export const filterFeasibilityPeople = (
  item: App.ApplicationForms.Feasibility.Data.PersonCalculatorData,
  searchTerm: string
) => {
  return sanitise(item.person.name)?.includes(sanitise(searchTerm));
};

export const filterFeasibilityBusinesses = (
  item: App.ApplicationForms.Feasibility.Data.BusinessCalculatorData,
  searchTerm: string
) => {
  return sanitise(item.business.legalEntityName)?.includes(sanitise(searchTerm));
};
