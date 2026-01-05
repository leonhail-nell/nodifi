import { NavigationBack } from '@/components/common/NavigationBack.component';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@nodifi/types';
import {
  AccordionSelectorItem,
  AddAssetsAndLiabilitiesComponentMapperForm,
  AssetsAndLiabilitiesTypeSelector,
  AssetsAndLiabilitiesTypeSelectorValue,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicants,
  useApplicationType,
  useNavigation,
  useNode,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router';

const CreateAssetsAndLiabilities = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams(['application']);
  const { structure, node: nodeId, entity } = useParams();
  const { isBusiness, isIndividualForBusiness } = useApplicationType();

  const backRoutePath = useMemo(() => {
    if (!application) {
      console.error('No application ID found');
      return '';
    }

    if ((isBusiness || isIndividualForBusiness) && structure && nodeId) {
      return isIndividualForBusiness
        ? paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
            application,
            structure,
            nodeId
          )
        : paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
            application,
            structure,
            nodeId
          );
    }

    return paths.applications.application.individual.assetsAndLiabilities.household.href(application);
  }, [application, isBusiness, isIndividualForBusiness, nodeId, structure]);

  const { setNavigation, onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(backRoutePath),
    navigateLabel: 'Assets & Liabilities',
  });

  const [label, setLabel] = useState<string | null>(null);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();
  const { data: node } = useNode(application, nodeId);
  const { data: applicants } = useApplicants(application);
  const noChildren = useMemo(() => !currentValue?.children?.find((child) => child?.children), [currentValue?.children]);

  const selectableApplicants = useMemo(() => {
    if (isBusiness && entity) {
      return [];
    }

    return applicants || [];
  }, [applicants, entity, isBusiness]);

  const defaultAssignedTo = useMemo(() => {
    if ((isBusiness || isIndividualForBusiness) && entity) {
      return [entity];
    }

    return applicants?.length === 1 ? [applicants[0].entity.id] : [];
  }, [applicants, isBusiness, isIndividualForBusiness, entity]);

  const assignedToKind = useMemo(() => {
    if (!structure || node?.entity?.parentKind.id === NodifiEnumKindsPerson.Person) {
      return NodifiEnumKindsPerson.Person;
    }
    return NodifiEnumKindsBusiness.Business;
  }, [node?.entity?.parentKind.id, structure]);

  const handleOnSuccess = useCallback(() => {
    navigate(backRoutePath);
  }, [navigate, backRoutePath]);

  const clearSelectedKindValue = useCallback(() => {
    setLabel(null);
    setCurrentValue(undefined);
    setNavigation({
      onNavigate: () => navigate(backRoutePath),
      navigateLabel: 'Assets & Liabilities',
    });
  }, [backRoutePath, navigate, setNavigation]);

  const handleTypeSelected = useCallback(
    (item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
      if (!item.value) return;

      if (!currentValue) {
        setLabel(item.label);
      }

      if (!item.children || item.children.length === 0) {
        setNavigation({
          onNavigate: clearSelectedKindValue,
          navigateLabel: 'Back',
        });
      }

      setCurrentValue(item);
    },
    [clearSelectedKindValue, currentValue, setNavigation]
  );

  return (
    <PageContainer size={currentValue && !currentValue.children ? 'lg' : 'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={label ? `Add ${label}` : 'Add Asset or Liability'}
          subtitle={
            currentValue && !currentValue.children ? currentValue.value?.subtitle || currentValue.label : undefined
          }
        />
      </PageHeader>

      <PageContent>
        {currentValue && !currentValue.children ? (
          <AddAssetsAndLiabilitiesComponentMapperForm
            option={currentValue.value}
            applicants={selectableApplicants}
            assignedTo={defaultAssignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={{
              to: backRoutePath,
            }}
            onSuccess={handleOnSuccess}
          />
        ) : (
          <AssetsAndLiabilitiesTypeSelector onSelected={handleTypeSelected} noChildren={noChildren} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default CreateAssetsAndLiabilities;
