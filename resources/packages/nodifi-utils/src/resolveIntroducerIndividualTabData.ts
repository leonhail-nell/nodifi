export const resolveIntroducerIndividualTabData = (
  introducerData: App.Crm.Individuals.Data.Responses.IntroducersData
) => {
  return [
    ...(introducerData.soleTraderIntroducerGroup
      ? [
          {
            label: introducerData.soleTraderIntroducerGroup.name,
            value: 'sole-trader',
            isActive: introducerData.soleTraderIntroducerGroup.isActive,
            createdAt: introducerData.soleTraderIntroducerGroup.createdAt,
          },
        ]
      : []),
    ...introducerData.introducerUsers.map((introducer) => ({
      label: introducer.organisationName,
      value: introducer.id,
      isActive: introducer.isActive,
      createdAt: introducer.createdAt,
    })),
  ].sort((a, b) => {
    // Sort tabs by active, then the date the individual was
    // linked to the group.
    if (a.isActive && !b.isActive) {
      return -1;
    }

    if (b.isActive && !a.isActive) {
      return 1;
    }

    return new Date(a.createdAt) < new Date(b.createdAt) ? -1 : 1;
  });
};
