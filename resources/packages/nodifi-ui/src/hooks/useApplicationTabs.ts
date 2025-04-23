import { useParams } from 'react-router-dom';
import { BusinessTabs, CommercialTabs, IndividualTabs } from '../constants';
import { ApplicationTab } from '../types';
import { useApplication } from './useApplication';
import { useApplicationType } from './useApplicationType';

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
