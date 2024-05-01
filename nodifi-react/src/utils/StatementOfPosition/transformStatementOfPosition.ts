import { StatementOfPositionFormSchemaType } from '@/components';
import {
  CalculatorsStatementOfPositionDataAssetCategory,
  CalculatorsStatementOfPositionDataLiabilityCategory,
} from '@/types/enums';

export const transformStatementOfPosition = (data?: { input: StatementOfPositionFormSchemaType }) => {
  if (!data) return null;

  return {
    ...data.input,
    assets: [
      ...data.input.cash.map((item) => ({
        ...item.cashInBank,
        category: CalculatorsStatementOfPositionDataAssetCategory.CashInBank,
      })),
      ...data.input.property.map((item) => ({
        ...item.property,
        category: CalculatorsStatementOfPositionDataAssetCategory.Property,
      })),
      ...data.input.investment.map((item) => ({
        ...item.investmentsAndSuperannuation,
        category: CalculatorsStatementOfPositionDataAssetCategory.InvestmentsAndSuper,
      })),
      ...data.input.vehicle.map((item) => ({
        ...item.vehiclesAndEquipment,
        category: CalculatorsStatementOfPositionDataAssetCategory.VehiclesAndEquipment,
      })),
      ...data.input.business.map((item) => ({
        ...item.businessInvestments,
        category: CalculatorsStatementOfPositionDataAssetCategory.BusinessInvestments,
      })),
      ...data.input.other.map((item) => ({
        ...item.otherAssets,
        category: CalculatorsStatementOfPositionDataAssetCategory.OtherAssets,
      })),
    ].filter((item) => item.amount && item.description),
    liabilities: [
      ...data.input.cash.map((item) => ({
        ...item.creditCardsAndOverdrafts,
        category: CalculatorsStatementOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts,
      })),
      ...data.input.property.map((item) => ({
        ...item.mortgages,
        category: CalculatorsStatementOfPositionDataLiabilityCategory.Mortgages,
      })),
      ...data.input.investment.map((item) => ({
        ...item.investmentAndMarginLoans,
        category: CalculatorsStatementOfPositionDataLiabilityCategory.InvesementAndMarginLoans,
      })),
      ...data.input.vehicle.map((item) => ({
        ...item.vehiclesAndEquipmentLoans,
        category: CalculatorsStatementOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans,
      })),
      ...data.input.business.map((item) => ({
        ...item.businessLoans,
        category: CalculatorsStatementOfPositionDataLiabilityCategory.BusinessLoans,
      })),
      ...data.input.other.map((item) => ({
        ...item.otherLoans,
        category: CalculatorsStatementOfPositionDataLiabilityCategory.OtherLoans,
      })),
    ].filter((item) => item.amount && item.description),
  };
};
