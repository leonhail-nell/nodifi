import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@nodifi/types';
import { useIsFetching } from '@tanstack/react-query';
import { memo, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EditAssetForm,
  EditAssetsAndLiabilitiesForm,
  EditInvestmentForm,
  EditLiabilityForm,
  EditOwnerOccupiedForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../components';
import { subtitleMap } from '../../../constants';
import { useApplicants, useNode } from '../../../hooks';

type EditAssetsAndLiabilitiesProps = {
  isCommercial?: boolean;
  backButtonProps: {
    to: string;
  };
};

export const EditAssetsAndLiabilities = ({ isCommercial = false, backButtonProps }: EditAssetsAndLiabilitiesProps) => {
  const { application, kind, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const { data: dataApplicants, isSuccess } = useApplicants(application);
  const navigate = useNavigate();
  const isAssetFetching = Boolean(
    useIsFetching({ queryKey: ['applications', application, 'forms', 'assets-liabilities', 'assets'] })
  );
  const isLiabilityFetching = Boolean(
    useIsFetching({ queryKey: ['applications', application, 'forms', 'assets-liabilities', 'liabilities'] })
  );
  const isAssetWithLiabilityFetching = Boolean(
    useIsFetching({ queryKey: ['applications', application, 'forms', 'assets-liabilities', 'assets'] })
  );

  if (!kind) {
    throw new Error('Kind is required');
  }

  const applicants = useMemo(() => {
    if (isCommercial && node) {
      return [node];
    }

    return dataApplicants ?? [];
  }, [isCommercial, dataApplicants, node]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack buttonProps={{ onClick: () => navigate(backButtonProps.to) }} label="Assets & Liabilities" />

        <PageTitle title={'Edit Record'} subtitle={subtitleMap(kind)} />
      </PageHeader>

      <PageContent pb={0} isLoading={isAssetFetching || isLiabilityFetching || isAssetWithLiabilityFetching}>
        {isSuccess && kind ? (
          <ComponentMapper kind={kind} applicants={applicants} backButtonProps={backButtonProps} />
        ) : (
          <PageLoader isLoading />
        )}
      </PageContent>
    </PageContainer>
  );
};

type ComponentMapperProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  backButtonProps: {
    to: string;
  };
};

const ComponentMapper = memo(({ kind, applicants, backButtonProps }: ComponentMapperProps) => {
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
      return <EditAssetForm kind={kind} applicants={applicants} backButtonProps={backButtonProps} />;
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
      return <EditAssetsAndLiabilitiesForm kind={kind} applicants={applicants} backButtonProps={backButtonProps} />;
    case NodifiEnumKindsLiability.MortgageInvestment:
    case NodifiEnumKindsLiability.MortgageOwnerOccupied:
    case NodifiEnumKindsLiability.LineOfCreditSecured:
    case NodifiEnumKindsLiability.CarLoan:
    case NodifiEnumKindsLiability.NovatedLease:
    case NodifiEnumKindsLiability.OtherAssetLoan:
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
      return <EditLiabilityForm kind={kind} applicants={applicants} backButtonProps={backButtonProps} />;
    case NodifiEnumKindsAsset.PropertyOwnerOccupied:
    case NodifiEnumKindsAsset.OwnerOccupied:
      return <EditOwnerOccupiedForm applicants={applicants} backButtonProps={backButtonProps} />;
    case NodifiEnumKindsAsset.PropertyInvestment:
    case NodifiEnumKindsAsset.InvestmentProperty:
      return <EditInvestmentForm applicants={applicants} backButtonProps={backButtonProps} />;
    default:
      throw new Error(`No mapping defined kind: ${kind}`);
  }
});
