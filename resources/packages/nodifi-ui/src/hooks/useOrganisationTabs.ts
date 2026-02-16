import { useCallback } from 'react';
import { useParams } from 'react-router';
import { organisationsTabs } from '../constants';
import { DetailsTab } from '../types';
import { useGetOrganisation } from './useGetOrganisation';

export const useOrganisationTabs = (): DetailsTab[] => {
  const { organisation } = useParams();
  const { data: organisationData, isPending } = useGetOrganisation(organisation);

  const filterCrmTabs = useCallback(
    (tabs: DetailsTab[]) => tabs.filter((tab) => !(tab.label === 'Introducer' && !organisationData?.isIntroducer)),
    [organisationData?.isIntroducer]
  );

  if (isPending) {
    return [];
  }

  return [...filterCrmTabs(organisationsTabs)];
};
