import {
  AccordionSelectorItem,
  AddAssetAndLiabilitiesForm,
  AddAssetForm,
  AddLiabilityForm,
  AddOwnerOccupiedForm,
  AssetsAndLiabilitiesTypeSelector,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AddInvestmentForm } from '@/components/Blocks/AssetsAndLiabilities/AddInvestmentForm.component';
import { AssetsAndLiabilitiesTypeSelectorValue } from '@/constants';
import { useApplicant, useApplicants } from '@/hooks';
import { memo, useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';

type AddAssetsAndLiabilitiesProps = {
  household?: boolean;
};

export const AddAssetsAndLiabilities = ({ household = false }: AddAssetsAndLiabilitiesProps) => {
  const { application, person } = useParams();
  const { data: applicant } = useApplicant(application, person, { useErrorBoundary: true });
  const { data: applicants } = useApplicants(application);
  const [showSelector, setShowSelector] = useState(true);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();

  const handleTypeSelected = useCallback((item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
    if (!item.value) return;

    setShowSelector(!!item.children);
    setCurrentValue(item);
  }, []);

  const noChildren = useMemo(() => !currentValue?.children?.find((child) => child?.children), [currentValue?.children]);

  const pageTitle = useMemo(() => {
    if (showSelector) {
      return 'Add Asset or Liability';
    }

    return 'Add Record';
  }, [showSelector]);

  const subTitle = useMemo(() => {
    if (showSelector) {
      return household ? 'Household' : applicant?.name ?? 'Applicant';
    }

    return currentValue?.value.subtitle;
  }, [applicant?.name, currentValue?.value.subtitle, household, showSelector]);

  return (
    <PageContainer size={showSelector ? 'xs' : 'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={'../'} label="Assets & Liabilities" />

        <PageTitle title={pageTitle} subtitle={subTitle} />
      </PageHeader>

      <PageContent pb={0}>
        {currentValue && !showSelector ? (
          <ComponentMapper option={currentValue.value} household={household} applicants={applicants ?? []} />
        ) : (
          <AssetsAndLiabilitiesTypeSelector onSelected={handleTypeSelected} noChildren={noChildren} />
        )}
      </PageContent>
    </PageContainer>
  );
};

type ComponentMapperProps = {
  option: AssetsAndLiabilitiesTypeSelectorValue;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household: boolean;
};

export const ComponentMapper = memo(({ option, household, applicants }: ComponentMapperProps) => {
  switch (option.type) {
    case 'AssetForm':
      return <AddAssetForm kind={option.kind} household={household} applicants={applicants} />;
    case 'LiabilityForm':
      return <AddLiabilityForm kind={option.kind} household={household} applicants={applicants} />;
    case 'AssetAndLiabilityForm':
      return (
        <AddAssetAndLiabilitiesForm
          kind={option.kind}
          liability={option.liability}
          household={household}
          applicants={applicants}
        />
      );
    case 'MortgageOwnerOccupiedForm':
      return <AddOwnerOccupiedForm applicants={applicants} liability={option.liability} household={household} />;
    case 'PropertyInvestmentForm':
      return <AddInvestmentForm applicants={applicants} liability={option.liability} household={household} />;
    default:
      throw new Error('No mapping defined for this form type');
  }
});
