import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useMatch, useNavigate, useParams } from 'react-router-dom';
import {
  AccordionSelectorItem,
  AddAssetsAndLiabilitiesComponentMapperForm,
  AssetsAndLiabilitiesTypeSelector,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../../../components';
import { AssetsAndLiabilitiesTypeSelectorValue } from '../../../../../constants';
import { useApplicationType, useNode, useApplicants as usePeopleApplicants } from '../../../../../hooks';

export const AddAssetsAndLiabilities = () => {
  const { application, node: nodeId, person } = useParams();
  const { isCommercial, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness } = useApplicationType();
  const isHouseholdRoutes = useMatch('/v2/applications/:application/individual/assets-and-liabilities/household/*');
  const navigate = useNavigate();
  const { data: node } = useNode(application, nodeId);
  const { data: dataApplicants } = usePeopleApplicants(application);
  const [showSelector, setShowSelector] = useState(true);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();

  const { to, isCommercialApp, household } = useMemo(() => {
    if (isIndividualForBusiness || isIndividualNotForBusiness) {
      if (isHouseholdRoutes) {
        return { to: '../', isCommercial: false, household: true };
      }

      return { to: '../', isCommercial: false };
    }

    return { to: '../../', isCommercialApp: isCommercial || isBusiness };
  }, [isHouseholdRoutes, isCommercial, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness]);

  const handleTypeSelected = useCallback((item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
    if (!item.value) return;

    setShowSelector(!!item.children);
    setCurrentValue(item);
  }, []);

  const handleBack = useCallback(() => {
    if (currentValue && !showSelector) {
      setShowSelector(true);
      setCurrentValue(undefined);
      return;
    }

    navigate(to);
  }, [to, currentValue, navigate, showSelector]);

  const name = useMemo(() => node?.entity.name, [node?.entity.name]);

  const noChildren = useMemo(() => !currentValue?.children?.find((child) => child?.children), [currentValue?.children]);

  const pageTitle = useMemo(() => {
    if (showSelector) {
      return 'Add Asset or Liability';
    }

    return 'Add Record';
  }, [showSelector]);

  const subTitle = useMemo(() => {
    if (showSelector) {
      switch (isCommercialApp) {
        case true:
          return name ?? 'Business';
        default:
          return household ? 'Household' : (name ?? 'Applicant');
      }
    }

    return currentValue?.value.subtitle;
  }, [isCommercialApp, currentValue?.value.subtitle, household, name, showSelector]);

  const applicants = useMemo(() => {
    if (isCommercialApp && node) {
      return [node];
    }

    return dataApplicants ?? [];
  }, [isCommercialApp, dataApplicants, node]);

  // If the application is commercial asset we expect the assignedTo kinds to be either people or businesses
  // If the application is consumer asset we expect the assignedTo kinds to always be people
  const assignedToKind = useMemo(() => {
    if (!isCommercialApp) {
      return NodifiEnumKindsPerson.Person;
    }

    return node?.entity.parentKind.id === NodifiEnumKindsBusiness.Business
      ? NodifiEnumKindsBusiness.Business
      : NodifiEnumKindsPerson.Person;
  }, [isCommercialApp, node]);

  const assignedTo = useMemo(() => {
    if (isCommercialApp && node?.entity.id) {
      return [node.entity.id];
    }

    if (person) {
      return household ? applicants.map((applicant) => applicant.entity.id) : [person];
    }

    return [];
  }, [applicants, isCommercialApp, household, node?.entity.id, person]);

  const handleOnSuccess = useCallback(() => {
    setShowSelector(true);
    setCurrentValue(undefined);
  }, [setShowSelector, setCurrentValue]);

  return (
    <PageContainer size={showSelector ? 'xs' : 'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack onClick={handleBack} label="Assets & Liabilities" />

        <PageTitle title={pageTitle} subtitle={subTitle} />
      </PageHeader>

      <PageContent pb={0}>
        {currentValue && !showSelector ? (
          <AddAssetsAndLiabilitiesComponentMapperForm
            option={currentValue.value}
            applicants={applicants}
            assignedTo={assignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={{ to: to }}
            onSuccess={handleOnSuccess}
          />
        ) : (
          <AssetsAndLiabilitiesTypeSelector onSelected={handleTypeSelected} noChildren={noChildren} />
        )}
      </PageContent>
    </PageContainer>
  );
};
