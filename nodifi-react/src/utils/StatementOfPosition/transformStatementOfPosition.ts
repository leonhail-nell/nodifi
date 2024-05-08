import { StatementOfPositionFormSchemaType } from '@/components';
import {
  CalculatorsStatementsOfPositionDataAssetCategory,
  CalculatorsStatementsOfPositionDataLiabilityCategory,
} from '@/types/enums';

export const transformStatementOfPosition = (data?: { input: StatementOfPositionFormSchemaType }) => {
  if (!data) return null;

  return {
    ...data.input,
    assets: [
      ...data.input.cash.map((item) => ({
        ...item.cashInBank,
        category: CalculatorsStatementsOfPositionDataAssetCategory.CashInBank,
      })),
      ...data.input.property.map((item) => ({
        ...item.property,
        category: CalculatorsStatementsOfPositionDataAssetCategory.Property,
      })),
      ...data.input.investment.map((item) => ({
        ...item.investmentsAndSuperannuation,
        category: CalculatorsStatementsOfPositionDataAssetCategory.InvestmentsAndSuper,
      })),
      ...data.input.vehicle.map((item) => ({
        ...item.vehiclesAndEquipment,
        category: CalculatorsStatementsOfPositionDataAssetCategory.VehiclesAndEquipment,
      })),
      ...data.input.business.map((item) => ({
        ...item.businessInvestments,
        category: CalculatorsStatementsOfPositionDataAssetCategory.BusinessInvestments,
      })),
      ...data.input.other.map((item) => ({
        ...item.otherAssets,
        category: CalculatorsStatementsOfPositionDataAssetCategory.OtherAssets,
      })),
    ].filter((item) => item.amount && item.description),
    liabilities: [
      ...data.input.cash.map((item) => ({
        ...item.creditCardsAndOverdrafts,
        category: CalculatorsStatementsOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts,
      })),
      ...data.input.property.map((item) => ({
        ...item.mortgages,
        category: CalculatorsStatementsOfPositionDataLiabilityCategory.Mortgages,
      })),
      ...data.input.investment.map((item) => ({
        ...item.investmentAndMarginLoans,
        category: CalculatorsStatementsOfPositionDataLiabilityCategory.InvesementAndMarginLoans,
      })),
      ...data.input.vehicle.map((item) => ({
        ...item.vehiclesAndEquipmentLoans,
        category: CalculatorsStatementsOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans,
      })),
      ...data.input.business.map((item) => ({
        ...item.businessLoans,
        category: CalculatorsStatementsOfPositionDataLiabilityCategory.BusinessLoans,
      })),
      ...data.input.other.map((item) => ({
        ...item.otherLoans,
        category: CalculatorsStatementsOfPositionDataLiabilityCategory.OtherLoans,
      })),
    ].filter((item) => item.amount && item.description),
  };
};
