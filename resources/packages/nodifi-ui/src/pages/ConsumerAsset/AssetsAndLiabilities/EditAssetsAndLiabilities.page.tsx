import {
  EditAssetAndLiabilitiesForm,
  EditAssetForm,
  EditLiabilityForm,
  EditOwnerOccupiedForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { EditInvestmentForm } from '@/components/Blocks/AssetsAndLiabilities/EditInvestmentForm.component';
import { subtitleMap } from '@/constants';
import { useApplicants } from '@/hooks';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@/types/enums';
import { useIsFetching } from '@tanstack/react-query';
import { memo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const EditAssetsAndLiabilities = () => {
  const { application, kind } = useParams();
  const { data: applicants, isSuccess } = useApplicants(application);
  const navigate = useNavigate();
  const isAssetFetching = Boolean(useIsFetching({ queryKey: ['useAsset'] }));
  const isLiabilityFetching = Boolean(useIsFetching({ queryKey: ['useLiability'] }));
  const isAssetWithLiabilityFetching = Boolean(useIsFetching({ queryKey: ['useAssetWithLiability'] }));

  if (!kind) {
    throw new Error('Kind is required');
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack buttonProps={{ onClick: () => navigate('../../..') }} label="Assets & Liabilities" />

        <PageTitle title={'Edit Record'} subtitle={subtitleMap(kind)} />
      </PageHeader>

      <PageContent pb={0} isLoading={isAssetFetching || isLiabilityFetching || isAssetWithLiabilityFetching}>
        {isSuccess && kind ? <ComponentMapper kind={kind} applicants={applicants} /> : <PageLoader isLoading />}
      </PageContent>
    </PageContainer>
  );
};

type ComponentMapperProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
};

const ComponentMapper = memo(({ kind, applicants }: ComponentMapperProps) => {
  switch (kind) {
    case NodifiEnumKindsAsset.BusinessAccount:
    case NodifiEnumKindsAsset.PersonalAccount:
    case NodifiEnumKindsAsset.TermDeposit:
    case NodifiEnumKindsAsset.HomeContents:
    case NodifiEnumKindsAsset.BusinessEquity:
    case NodifiEnumKindsAsset.GoodwillOfBusiness:
    case NodifiEnumKindsAsset.ManagedFunds:
    case NodifiEnumKindsAsset.Shares:
    case NodifiEnumKindsAsset.Superannuation:
    case NodifiEnumKindsAsset.Stock:
    case NodifiEnumKindsAsset.ToolsOfTrade:
      return <EditAssetForm kind={kind} applicants={applicants} />;
    case NodifiEnumKindsAsset.MotorVehicle:
    case NodifiEnumKindsAsset.Boat:
    case NodifiEnumKindsAsset.CamperTrailer:
    case NodifiEnumKindsAsset.Caravan:
    case NodifiEnumKindsAsset.MotorBike:
    case NodifiEnumKindsAsset.OtherVehicle:
    case NodifiEnumKindsAsset.Jetski:
    case NodifiEnumKindsAsset.MotorHome:
    case NodifiEnumKindsAsset.LightTrailer:
    case NodifiEnumKindsAsset.HorseFloat:
    case NodifiEnumKindsAsset.AgriculturalMachinery:
    case NodifiEnumKindsAsset.YellowGoods:
    case NodifiEnumKindsAsset.IndustrialPlantLathesEtc:
    case NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc:
    case NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc:
    case NodifiEnumKindsAsset.ComputerHardware:
    case NodifiEnumKindsAsset.POSSystems:
    case NodifiEnumKindsAsset.SolarEquipment:
    case NodifiEnumKindsAsset.OtherNotListed:
    case NodifiEnumKindsAsset.PrimeMover:
    case NodifiEnumKindsAsset.RigidTruck45t:
    case NodifiEnumKindsAsset.TrailerTruck:
    case NodifiEnumKindsAsset.Bus:
    case NodifiEnumKindsAsset.Crane:
    case NodifiEnumKindsLiability.NovatedLease:
      return <EditAssetAndLiabilitiesForm kind={kind} applicants={applicants} />;
    case NodifiEnumKindsLiability.CreditCard:
    case NodifiEnumKindsLiability.FuelCard:
    case NodifiEnumKindsLiability.LineOfCreditUnsecured:
    case NodifiEnumKindsLiability.Overdraft:
    case NodifiEnumKindsLiability.StoreCard:
    case NodifiEnumKindsLiability.InterestFreeNoncard:
    case NodifiEnumKindsLiability.LoanAsGuarantor:
    case NodifiEnumKindsLiability.OtherLoan:
    case NodifiEnumKindsLiability.PayDayLoan:
    case NodifiEnumKindsLiability.UnsecuredPersonalLoan:
    case NodifiEnumKindsLiability.HECSHELP:
    case NodifiEnumKindsLiability.OutstandingTaxation:
    case NodifiEnumKindsLiability.OtherLiability:
      return <EditLiabilityForm kind={kind} applicants={applicants} />;
    case NodifiEnumKindsAsset.PropertyOwnerOccupied:
    case NodifiEnumKindsAsset.OwnerOccupied:
      return <EditOwnerOccupiedForm applicants={applicants} />;
    case NodifiEnumKindsAsset.PropertyInvestment:
    case NodifiEnumKindsAsset.InvestmentProperty:
      return <EditInvestmentForm applicants={applicants} />;
    default:
      throw new Error(`No mapping defined kind: ${kind}`);
  }
});
