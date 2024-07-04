import {
  AccordionSelectorItem,
  AssetForm,
  AssetsAndLiabilitiesTypeSelector,
  LiabilityForm,
  MortgageOwnerOccupiedForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AssetAndLiabilityForm } from '@/components/Blocks/AssetsAndLiabilities/AssetAndLiabilityForm/AssetAndLiabilityForm.component';
import { PropertyInvestmentForm } from '@/components/Blocks/AssetsAndLiabilities/PropertyInvestmentForm/PropertyInvestmentForm.component';
import { AssetsAndLiabilitiesTypeSelectorValue } from '@/constants';
import { useApplicant } from '@/hooks';
import { memo, useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';

type AddAssetsAndLiabilitiesProps = {
  household?: boolean;
};

export const AddAssetsAndLiabilities = ({ household = false }: AddAssetsAndLiabilitiesProps) => {
  const { application, person } = useParams();
  const { data: applicant } = useApplicant(application, person, { useErrorBoundary: true });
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
          <ComponentMapper option={currentValue.value} household={household} />
        ) : (
          <AssetsAndLiabilitiesTypeSelector onSelected={handleTypeSelected} noChildren={noChildren} />
        )}
      </PageContent>
    </PageContainer>
  );
};

type ComponentMapperProps = {
  option: AssetsAndLiabilitiesTypeSelectorValue;
  household: boolean;
};

export const ComponentMapper = memo(({ option, household }: ComponentMapperProps) => {
  switch (option.type) {
    case 'AssetForm':
      return <AssetForm kind={option.kind} household={household} />;
    case 'LiabilityForm':
      return <LiabilityForm kind={option.kind} household={household} />;
    case 'AssetAndLiabilityForm':
      return <AssetAndLiabilityForm kind={option.kind} liability={option.liability} household={household} />;
    case 'MortgageOwnerOccupiedForm':
      return <MortgageOwnerOccupiedForm kind={option.kind} liability={option.liability} household={household} />;
    case 'PropertyInvestmentForm':
      return <PropertyInvestmentForm kind={option.kind} liability={option.liability} household={household} />;
    default:
      throw new Error('No mapping defined for this form type');
  }
});
