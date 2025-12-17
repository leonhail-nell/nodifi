export const filterCommercialEntities = (item: App.ApplicationForms.Data.Responses.BorrowerData, filter: string) => {
  const sanitise = (value: string | undefined) => value?.trim()?.toLocaleLowerCase() ?? '';

  const abnContains = item.abn?.includes(sanitise(filter));
  const businessContains = sanitise(item.businessName)?.includes(sanitise(filter));
  const typeContains = sanitise(item?.entityType)?.includes(sanitise(filter));

  return abnContains || businessContains || typeContains;
};
