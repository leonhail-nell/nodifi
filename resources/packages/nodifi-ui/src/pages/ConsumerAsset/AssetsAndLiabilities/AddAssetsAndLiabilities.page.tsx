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
import { AssetAndLiabilityForm } from '@/components/Blocks/AssetsAndLiabilities/AssetAndLiabilityForm/AssetAndLiabilityForm.component';
import { PropertyInvestmentForm } from '@/components/Blocks/AssetsAndLiabilities/PropertyInvestmentForm/PropertyInvestmentForm.component';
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
    return <LiabilityForm household={household} kind={kind} />;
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
    return <LiabilityForm household={household} kind={kind} />;
  }

  if (
    category === NodifiEnumKindsLiability.Liability &&
    (
      [
        NodifiEnumKindsAsset.Boat,
        NodifiEnumKindsAsset.CamperTrailer,
        NodifiEnumKindsAsset.Caravan,
        NodifiEnumKindsAsset.MotorBike,
        NodifiEnumKindsAsset.VehicleOther,
        NodifiEnumKindsAsset.Jetski,
        NodifiEnumKindsAsset.MotorHome,
        NodifiEnumKindsAsset.LightTrailer,
        NodifiEnumKindsAsset.HorseFloat,
        NodifiEnumKindsAsset.Equipment,
        NodifiEnumKindsAsset.Machinery,
        NodifiEnumKindsAsset.Stock,
        NodifiEnumKindsAsset.ToolsOfTrade,
        NodifiEnumKindsAsset.AgriculturalMachinery,
        NodifiEnumKindsAsset.YellowGoods,
        NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
        NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
        NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
        NodifiEnumKindsAsset.ComputerHardware,
        NodifiEnumKindsAsset.POSSystems,
        NodifiEnumKindsAsset.SolarEquipment,
        NodifiEnumKindsAsset.OtherNotListed,
        NodifiEnumKindsAsset.PrimeMover,
        NodifiEnumKindsAsset.RigidTruck45t,
        NodifiEnumKindsAsset.TrailerTruck,
        NodifiEnumKindsAsset.Bus,
        NodifiEnumKindsAsset.Crane,
      ] as string[]
    ).includes(kind)
  ) {
    return (
      <AssetAndLiabilityForm household={household} kind={kind} liability={NodifiEnumKindsLiability.OtherAssetLoan} />
    );
  }

  if (
    category === NodifiEnumKindsAsset.Asset &&
    (
      [
        NodifiEnumKindsAsset.Boat,
        NodifiEnumKindsAsset.CamperTrailer,
        NodifiEnumKindsAsset.Caravan,
        NodifiEnumKindsAsset.MotorBike,
        NodifiEnumKindsAsset.OtherVehicle,
        NodifiEnumKindsAsset.Jetski,
        NodifiEnumKindsAsset.MotorHome,
        NodifiEnumKindsAsset.LightTrailer,
        NodifiEnumKindsAsset.HorseFloat,
        NodifiEnumKindsAsset.Machinery,
        NodifiEnumKindsAsset.VehicleMotor,
        NodifiEnumKindsAsset.AgriculturalMachinery,
        NodifiEnumKindsAsset.YellowGoods,
        NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
        NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
        NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
        NodifiEnumKindsAsset.ComputerHardware,
        NodifiEnumKindsAsset.POSSystems,
        NodifiEnumKindsAsset.SolarEquipment,
        NodifiEnumKindsAsset.OtherNotListed,
        NodifiEnumKindsAsset.PrimeMover,
        NodifiEnumKindsAsset.RigidTruck45t,
        NodifiEnumKindsAsset.TrailerTruck,
        NodifiEnumKindsAsset.Bus,
        NodifiEnumKindsAsset.Crane,
      ] as string[]
    ).includes(kind)
  ) {
    return <AssetAndLiabilityForm household={household} kind={kind} />;
  }

  if (
    category === NodifiEnumKindsLiability.Liability &&
    ([NodifiEnumKindsLiability.NovatedLease, NodifiEnumKindsLiability.CarLoan] as string[]).includes(kind)
  ) {
    return (
      <AssetAndLiabilityForm
        household={household}
        kind={NodifiEnumKindsAsset.VehicleMotor}
        liability={
          kind === NodifiEnumKindsLiability.CarLoan
            ? NodifiEnumKindsLiability.CarLoan
            : NodifiEnumKindsLiability.NovatedLease
        }
      />
    );
  }

  if (
    category === NodifiEnumKindsAsset.Asset &&
    ([NodifiEnumKindsAsset.PropertyInvestment] as string[]).includes(kind)
  ) {
    return <PropertyInvestmentForm household={household} kind={kind} />;
  }

  if (
    category === NodifiEnumKindsLiability.Liability &&
    ([NodifiEnumKindsLiability.MortgageInvestment, NodifiEnumKindsAsset.PropertyInvestment] as string[]).includes(kind)
  ) {
    return (
      <PropertyInvestmentForm
        household={household}
        kind={kind}
        liability={NodifiEnumKindsLiability.MortgageInvestment}
      />
    );
  }

  console.error('Invalid category or kind', category, kind);
  throw new Error();
};
