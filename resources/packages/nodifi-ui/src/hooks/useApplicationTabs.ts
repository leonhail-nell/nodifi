import { EnumsApplicationsProductType } from '@nodifi/types';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { AmortisationTabs, BusinessTabs, CommercialTabs, IndividualTabs } from '../constants';
import { ApplicationTab } from '../types';
import { useApplication } from './useApplication';
import { useApplicationType } from './useApplicationType';

export const useApplicationTabs = (): ApplicationTab[] => {
  const { application } = useParams();
  const { data: applicationData, isLoading } = useApplication(application);
  const { isCommercial, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness } = useApplicationType();

  const includesAmortisation = useMemo(
    () => applicationData?.productType !== EnumsApplicationsProductType.BusinessFunding,
    [applicationData]
  );

  if (isLoading) {
    return [];
  }

  if (isCommercial) {
    return CommercialTabs;
  }

  if (isBusiness) {
    return [...BusinessTabs, ...(includesAmortisation ? AmortisationTabs : [])];
  }

  if (isIndividualNotForBusiness || isIndividualForBusiness) {
    return [...IndividualTabs, ...(includesAmortisation ? AmortisationTabs : [])];
  }

  throw new Error('Unsupported application type.');
};
