import { useHttpClientContext } from '@/providers';
import { BaseCalculatorInput } from '@/types';
import {
  CalculatorsEnumsCalculatorType,
  CalculatorsStatementOfPositionDataAssetCategory,
  CalculatorsStatementOfPositionDataLiabilityCategory,
} from '@/types/enums';
import { useQuery } from '@tanstack/react-query';
import { StatementOfPositionCalculatorFormSchemaType } from './useStatementOfPositionForm';

export const transformStatementOfPositionCalculator = (
  data: App.Calculators.CalculatorData & {
    input: BaseCalculatorInput & App.Calculators.StatementOfPosition.Data.Output;
  }
): StatementOfPositionCalculatorFormSchemaType => {
  return {
    type: CalculatorsEnumsCalculatorType.StatementOfPosition,
    people: data.people || [],
    businesses: data.businesses || [],
    input: {
      applicants: data.input?.applicants || [],
      nameOfApplicant: data.input?.applicants?.[0] ? data.input?.applicants?.[0]?.name : '',
      description: data.input?.description,
      assets: {
        cashInBank: data.input?.assets
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.CashInBank)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataAssetCategory.CashInBank,
            description: item.description,
            amount: item.amount.currency,
          })),
        property: data.input?.assets
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.Property)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataAssetCategory.Property,
            description: item.description,
            amount: item.amount.currency,
          })),
        investmentsAndSuperannuation: data.input?.assets
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.InvestmentsAndSuper)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataAssetCategory.InvestmentsAndSuper,
            description: item.description,
            amount: item.amount.currency,
          })),
        vehiclesAndEquipment: data.input?.assets
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.VehiclesAndEquipment)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataAssetCategory.VehiclesAndEquipment,
            description: item.description,
            amount: item.amount.currency,
          })),
        businessInvestments: data.input?.assets
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.BusinessInvestments)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataAssetCategory.BusinessInvestments,
            description: item.description,
            amount: item.amount.currency,
          })),
        otherAssets: data.input?.assets
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataAssetCategory.OtherAssets)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataAssetCategory.OtherAssets,
            description: item.description,
            amount: item.amount.currency,
          })),
      },
      liabilities: {
        creditCardsAndOverdrafts: data.input?.liabilities
          ?.filter(
            (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts
          )
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts,
            description: item.description,
            amount: item.amount.currency,
          })),
        mortgages: data.input?.liabilities
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.Mortgages)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataLiabilityCategory.Mortgages,
            description: item.description,
            amount: item.amount.currency,
          })),
        investmentAndMarginLoans: data.input?.liabilities
          ?.filter(
            (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.InvesementAndMarginLoans
          )
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataLiabilityCategory.InvesementAndMarginLoans,
            description: item.description,
            amount: item.amount.currency,
          })),
        vehicleAndEquipmentLoans: data.input?.liabilities
          ?.filter(
            (item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans
          )
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans,
            description: item.description,
            amount: item.amount.currency,
          })),
        businessLoans: data.input?.liabilities
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.BusinessLoans)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataLiabilityCategory.BusinessLoans,
            description: item.description,
            amount: item.amount.currency,
          })),
        otherLoans: data.input?.liabilities
          ?.filter((item) => item.category === CalculatorsStatementOfPositionDataLiabilityCategory.OtherLoans)
          .map((item) => ({
            category: CalculatorsStatementOfPositionDataLiabilityCategory.OtherLoans,
            description: item.description,
            amount: item.amount.currency,
          })),
      },
    },
  };
};

export const useGetStatementOfPositionCalculator = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['getCalculators', application, calculator],
    queryFn: (): Promise<
      App.Calculators.CalculatorData & { input: BaseCalculatorInput & App.Calculators.StatementOfPosition.Data.Output }
    > => client.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
    select: transformStatementOfPositionCalculator,
  });
};
