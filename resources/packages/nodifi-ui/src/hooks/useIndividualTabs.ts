import { useCallback } from 'react';
import { useParams } from 'react-router';
import { individualsTabs } from '../constants';
import { DetailsTab } from '../types';
import { useGetIndividual } from './useGetIndividual';

export const useIndividualTabs = (): DetailsTab[] => {
  const { individual } = useParams();
  const { data: individualData, isPending } = useGetIndividual(individual);

  const filterCrmTabs = useCallback(
    (tabs: DetailsTab[]) => tabs.filter((tab) => !(tab.label === 'Introducer' && !individualData?.isIntroducer)),
    [individualData?.isIntroducer]
  );

  if (isPending) {
    return [];
  }

  return [...filterCrmTabs(individualsTabs)];
};
