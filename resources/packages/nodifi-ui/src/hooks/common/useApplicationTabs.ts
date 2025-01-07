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

  if (isBusiness || isIndividualForBusiness) {
    return BusinessTabs;
  }

  if (isIndividualNotForBusiness) {
    return IndividualTabs;
  }

  throw new Error('Unsupported application type.');
};
