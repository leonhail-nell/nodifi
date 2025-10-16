import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@nodifi/types';
import { ComponentMapperProps } from '../../../types';
import { EditAssetForm } from './EditAssetForm.component';
import { EditAssetsAndLiabilitiesForm } from './EditAssetsAndLiabilitiesForm.component';
import { EditInvestmentForm } from './EditInvestmentForm.component';
import { EditLiabilityForm } from './EditLiabilityForm.component';
import { EditOwnerOccupiedForm } from './EditOwnerOccupiedForm.component';

export type EditAssetsAndLiabilitiesComponentMapperFormProps = { kind: string } & Pick<
  ComponentMapperProps,
  'applicants' | 'backButtonProps'
>;

export const EditAssetsAndLiabilitiesComponentMapperForm = ({
  kind,
  applicants,
  backButtonProps,
}: EditAssetsAndLiabilitiesComponentMapperFormProps) => {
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
    case NodifiEnumKindsLiability.BuyNowPayLater:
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
};
