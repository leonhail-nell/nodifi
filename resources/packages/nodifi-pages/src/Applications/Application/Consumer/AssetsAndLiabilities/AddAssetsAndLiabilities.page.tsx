import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@nodifi/types';
import {
  AccordionSelectorItem,
  AddAssetsAndLiabilitiesComponentMapperForm,
  AssetsAndLiabilitiesTypes,
  AssetsAndLiabilitiesTypeSelector,
  AssetsAndLiabilitiesTypeSelectorValue,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicationType,
  useNode,
  useApplicants as usePeopleApplicants,
} from '@nodifi/ui';
import { deepFlatten } from '@nodifi/utils';
import { find } from 'lodash';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useLocation, useMatch, useNavigate, useParams } from 'react-router';

const AddAssetsAndLiabilities = () => {
  const { application, structure, node: nodeId, person } = useParams();
  const location = useLocation();
  const { isBusiness, isIndividualForBusiness, isIndividualNotForBusiness } = useApplicationType();
  const isHouseholdRoutes = useMatch('/v2/applications/:application/individual/assets-and-liabilities/household/*');
  const isGuarantorRoutes = useMatch('/v2/applications/:application/individual/guarantor/*');
  const navigate = useNavigate();
  const { data: node } = useNode(application, nodeId);
  const { data: dataApplicants } = usePeopleApplicants(application);
  const [showSelector, setShowSelector] = useState(true);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();

  const { to, isCommercialApp } = useMemo(() => {
    if (isIndividualForBusiness || isIndividualNotForBusiness) {
      if (isGuarantorRoutes) {
        return {
          to: paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
            application,
            structure,
            nodeId
          ),
          isCommercialApp: true,
        };
      }

      return {
        to: paths.applications.application.individual.assetsAndLiabilities.href(application),
        isCommercial: false,
      };
    }

    if (isBusiness) {
      return {
        to: paths.applications.application.business.entityStructure.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        ),
        isCommercialApp: true,
      };
    }

    return {
      to: paths.applications.application.commercial.discovery.roleTree.structure.node.assetsAndLiabilities.href(
        application,
        structure,
        nodeId
      ),
      isCommercialApp: true,
    };
  }, [
    isBusiness,
    isIndividualForBusiness,
    isIndividualNotForBusiness,
    application,
    structure,
    nodeId,
    isGuarantorRoutes,
  ]);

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
          return isHouseholdRoutes ? 'Household' : (name ?? 'Applicant');
      }
    }

    return currentValue?.value.subtitle;
  }, [isCommercialApp, currentValue?.value.subtitle, isHouseholdRoutes, name, showSelector]);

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
      return isHouseholdRoutes ? applicants.map((applicant) => applicant.entity.id) : [person];
    }

    return [];
  }, [applicants, isCommercialApp, isHouseholdRoutes, node?.entity.id, person]);

  const handleOnSuccess = useCallback(() => {
    setShowSelector(true);
    setCurrentValue(undefined);
  }, [setShowSelector, setCurrentValue]);

  useEffect(() => {
    if (!location.state) return;

    const flatAssetAndLiabilitiesTypes = deepFlatten<typeof AssetsAndLiabilitiesTypes>(AssetsAndLiabilitiesTypes);
    const accordionItemFromState = find(
      flatAssetAndLiabilitiesTypes,
      (item) => item.value?.kind === location.state.kind
    );

    if (accordionItemFromState) {
      handleTypeSelected(accordionItemFromState);
    }
  }, [location, handleTypeSelected]);

  return (
    <PageContainer size={showSelector ? 'xs' : 'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack onClick={handleBack} label="Assets & Liabilities" />}
          title={pageTitle}
          subtitle={subTitle}
        />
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

export default AddAssetsAndLiabilities;
