import { paths } from '@/routes/paths';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@nodifi/types';
import {
  AccordionSelectorItem,
  AddAssetsAndLiabilitiesComponentMapperForm,
  AssetsAndLiabilitiesTypeSelector,
  AssetsAndLiabilitiesTypeSelectorValue,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicants,
  useApplicationType,
  useNode,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const CreateAssetsAndLiabilities = () => {
  const { application, structure, node: nodeId, entity } = useParams();
  const { isBusiness } = useApplicationType();
  const [label, setLabel] = useState<string | null>(null);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();
  const navigate = useNavigate();
  const { data: node } = useNode(application, nodeId);
  const { data: applicants } = useApplicants(application);
  const noChildren = useMemo(() => !currentValue?.children?.find((child) => child?.children), [currentValue?.children]);

  const handleTypeSelected = useCallback(
    (item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
      if (!item.value) return;

      if (!currentValue) {
        setLabel(item.label);
      }

      setCurrentValue(item);
    },
    [currentValue]
  );

  const selectableApplicants = useMemo(() => {
    if (isBusiness && entity) {
      return [];
    }

    return applicants || [];
  }, [applicants, entity, isBusiness]);

  const defaultAssignedTo = useMemo(() => {
    if (isBusiness && entity) {
      return [entity];
    }

    return applicants?.length === 1 ? [applicants[0].entity.id] : [];
  }, [applicants, isBusiness, entity]);

  const assignedToKind = useMemo(() => {
    if (node?.entity?.parentKind.id !== NodifiEnumKindsPerson.Person) {
      return NodifiEnumKindsBusiness.Business;
    }
    return NodifiEnumKindsPerson.Person;
  }, [node]);

  const backRoutePath = useMemo(() => {
    if (!application) {
      console.error('No application ID found');
      return '';
    }

    return isBusiness
      ? paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        )
      : paths.applications.application.individual.assetsAndLiabilities.household.href(application);
  }, [application, isBusiness, nodeId, structure]);

  const handleOnSuccess = useCallback(() => {
    if (!application) {
      console.error('No application ID found');
      return;
    }

    navigate(backRoutePath);
  }, [application, navigate, backRoutePath]);

  if (!application || (isBusiness && (!nodeId || !structure || !node?.entity.id))) {
    console.error('Missing application or business parameters');
    return null;
  }

  return (
    <PageContainer size={currentValue && !currentValue.children ? 'lg' : 'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={backRoutePath} label={'Assets & Liabilities'} />

        <PageTitle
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
