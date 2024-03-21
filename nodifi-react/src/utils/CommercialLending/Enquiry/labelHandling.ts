export const getPersonPrimaryLabel = (option: App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData) => {
  return option.name.length > 0 ? option.name : `Person ${option.id}`;
};

export const getPersonSecondaryLabel = (option: App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData) => {
  const additional = Object.entries(option).map((e) => {
    switch (e[0]) {
      case 'email':
      case 'phone':
        if (`${e[1]}`.length < 0) {
          return null;
        }
        return `${e[1]}`;
      default:
        return null;
    }
  });
  return additional.filter((n) => n).length > 0 ? `${additional.filter((n) => n).join(' • ')}` : null;
};

export const handlePersonOption = (option: App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData) => {
  const primary = getPersonPrimaryLabel(option);
  const secondary = getPersonSecondaryLabel(option);
  return secondary ? `${primary} - ${secondary}` : primary;
};

export const getBusinessPrimaryLabel = (option: App.ApplicationForms.Data.Responses.BusinessData) => {
  const name = option.businessName.length === 0 ? option.legalEntityName : option.businessName;
  return name.length > 0 ? name : `Business ${option.id}`;
};

export const getBusinessSecondaryLabel = (option: App.ApplicationForms.Data.Responses.BusinessData) => {
  const additional = Object.entries(option).map((e) => {
    switch (e[0]) {
      case 'entityType':
        return (e[1] as App.Data.KindData).name;
      case 'abn':
        if (`${e[1]}`.length < 0) {
          return null;
        }
        return `${e[1]}`;
      default:
        return null;
    }
  });
  return additional.filter((n) => n).length > 0 ? `${additional.filter((n) => n).join(' • ')}` : null;
};
