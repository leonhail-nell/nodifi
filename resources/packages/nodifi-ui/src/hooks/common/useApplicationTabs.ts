import { BusinessTabs, CommercialTabs, IndividualTabs } from '@/constants';
import { useApplication, useApplicationType } from '@/hooks';
import { ApplicationTab } from '@/types';
import { useParams } from 'react-router-dom';

export const useApplicationTabs = (): ApplicationTab[] => {
  const { application } = useParams();
  const { isLoading } = useApplication(application);
  const { isCommercial, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness } = useApplicationType();

  if (isLoading) {
    return [];
  }

  if (isCommercial) {
    return CommercialTabs;
  }

  if (isBusiness) {
    return BusinessTabs;
  }

  if (isIndividualNotForBusiness || isIndividualForBusiness) {
    return IndividualTabs;
  }

  throw new Error('Unsupported application type.');
};
