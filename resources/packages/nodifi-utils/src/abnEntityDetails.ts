export const abnEntityDetails = (entity?: App.Nodifi.Abr.Data.BusinessEntity) => {
  const gstRegistered = entity?.goodsAndServicesTax.filter((value) => value.effectiveTo === null)[0]?.effectiveFrom;

  const abnRegistered = entity?.entityStatus.filter((value) => value.effectiveTo === null)[0]?.effectiveFrom;

  const mainTradingName = entity?.mainTradingName.filter((value) => value.effectiveTo === null)[0]?.organisationName;
  const otherTradingName = entity?.otherTradingName.filter((value) => value.effectiveTo === null)[0]?.organisationName;
  const mainName = entity?.mainName.filter((value) => value.effectiveTo === null)[0]?.organisationName;
  const businessName = entity?.businessName.filter((value) => value.effectiveTo === null)[0]?.organisationName;
  const legalName = entity?.legalName.filter((value) => value.effectiveTo === null)[0]?.fullName;
  const name = mainTradingName || otherTradingName || mainName || businessName || legalName;

  const mainBusinessLocation = `${entity?.mainBusinessPhysicalAddress[0]?.postcode ?? ''} ${entity?.mainBusinessPhysicalAddress[0]?.stateCode ?? ''}`;

  const entityType = entity?.entityType?.entityDescription;

  return {
    abn: entity?.ABN[0]?.identifierValue ?? undefined,
    acn: entity?.ASICNumber ?? undefined,
    gstRegistered,
    abnRegistered,
    legalEntityName: name,
    mainBusinessLocation,
    entityType,
  };
};
