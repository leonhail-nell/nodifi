export const filterCommercialEntities = (item: App.ApplicationForms.Data.Responses.BusinessData, filter: string) => {
  const sanitise = (value: string | undefined) => value?.trim()?.toLocaleLowerCase() ?? '';

  const abnContains = item.abn?.includes(sanitise(filter));
  const businessContains = sanitise(item.businessName)?.includes(sanitise(filter));
  const typeContains = sanitise(item?.entityType?.name)?.includes(sanitise(filter));

  return abnContains || businessContains || typeContains;
};
