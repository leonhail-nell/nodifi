import {
  AccordionSelectorItem,
  AssetForm,
  AssetsAndLiabilitiesTypeSelector,
  LiabilityForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AssetsAndLiabilitiesTypeSelectorValue } from '@/constants';
import { useApplicant } from '@/hooks';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@/types/enums';
import { t } from 'i18next';
import { useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';

type AddAssetsAndLiabilitiesProps = {
  household?: boolean;
};

export const AddAssetsAndLiabilities = ({ household = false }: AddAssetsAndLiabilitiesProps) => {
  const { application, person } = useParams();
  const { data: applicant } = useApplicant(application, person, { useErrorBoundary: true });
  const [showSelector, setShowSelector] = useState(true);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();
  const [selected, setSelected] = useState<AssetsAndLiabilitiesTypeSelectorValue>({
    category: '',
    kind: '',
    parentKind: '',
  });

  const handleTypeSelected = useCallback((item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
    if (!item.value) return;

    setShowSelector(!!item.children);
    setCurrentValue(item);

    if (!item.children) {
      setSelected(item.value);
    }
  }, []);

  const noChildren = useMemo(
    () => selected.category === '' || !currentValue?.children?.find((child) => child?.children),
    [currentValue?.children, selected.category]
  );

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

    const { parentKind, kind } = selected;

    switch (kind) {
      case NodifiEnumKindsAsset.PropertyOwnerOccupied:
      case NodifiEnumKindsAsset.HomeContents:
      case NodifiEnumKindsAsset.VehicleMotor:
        return t(`kinds:${kind}`);
      default:
        return `${t(`kinds:${parentKind}`)} - ${t(`kinds:${kind}`)}`;
    }
  }, [applicant?.name, household, selected, showSelector]);

  return (
    <PageContainer size={showSelector ? 'xs' : 'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={'../'} label="Assets & Liabilities" />

        <PageTitle title={pageTitle} subtitle={subTitle} />
      </PageHeader>

      <PageContent pb={0}>
        {showSelector ? (
          <AssetsAndLiabilitiesTypeSelector onSelected={handleTypeSelected} noChildren={noChildren} />
        ) : (
          <AssetsAndLiabilitiesFormMapper household={household} category={selected.category} kind={selected.kind} />
        )}
      </PageContent>
    </PageContainer>
  );
};

type AssetsAndLiabilitiesFormMapper = {
  category: string;
  kind: string;
  household?: boolean;
};

const AssetsAndLiabilitiesFormMapper = ({ household, category, kind }: AssetsAndLiabilitiesFormMapper) => {
  if (
    category === NodifiEnumKindsAsset.Asset &&
    (
      [
        NodifiEnumKindsAsset.BusinessAccount,
        NodifiEnumKindsAsset.PersonalAccount,
        NodifiEnumKindsAsset.TermDeposit,
        NodifiEnumKindsAsset.HomeContents,
        NodifiEnumKindsAsset.BusinessEquity,
        NodifiEnumKindsAsset.GoodwillOfBusiness,
        NodifiEnumKindsAsset.ManagedFunds,
        NodifiEnumKindsAsset.Shares,
        NodifiEnumKindsAsset.Superannuation,
        NodifiEnumKindsAsset.PropertyOwnerOccupied,
        NodifiEnumKindsAsset.Equipment,
        NodifiEnumKindsAsset.Stock,
        NodifiEnumKindsAsset.ToolsOfTrade,
        // TODO: These will be added in a following PR
        // NodifiEnumKindsAsset.PropertyInvestment,
        // NodifiEnumKindsAsset.Machinery,
        // NodifiEnumKindsAsset.VehicleMotor,
      ] as string[]
    ).includes(kind)
  ) {
    return <AssetForm household={household} kind={kind} />;
  }

  if (
    category === NodifiEnumKindsLiability.Liability &&
    (
      [
        NodifiEnumKindsLiability.CreditCard,
        NodifiEnumKindsLiability.FuelCard,
        NodifiEnumKindsLiability.LineOfCreditUnsecured,
        NodifiEnumKindsLiability.Overdraft,
        NodifiEnumKindsLiability.StoreCard,
        NodifiEnumKindsLiability.InterestFreeNoncard,
        NodifiEnumKindsLiability.LoanAsGuarantor,
        NodifiEnumKindsLiability.PayDayLoan,
        NodifiEnumKindsLiability.UnsecuredPersonalLoan,
        NodifiEnumKindsLiability.OtherLoan,
        NodifiEnumKindsLiability.OtherLiability,
        NodifiEnumKindsLiability.HECSHELP,
        NodifiEnumKindsLiability.OutstandingTaxation,
      ] as string[]
    ).includes(kind)
  ) {
    return <LiabilityForm />;
  }

  throw new Error('Invalid category or kind');
};
