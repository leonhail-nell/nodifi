import { StatementOfPositionCalculatorFormSchemaType } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { BaseCalculatorInput } from '@/types';
import {
  CalculatorsEnumsCalculatorType,
  CalculatorsStatementsOfPositionDataAssetCategory,
  CalculatorsStatementsOfPositionDataLiabilityCategory,
} from '@/types/enums';
import { useQuery } from '@tanstack/react-query';
import { zipWith } from 'lodash';

type Form = {
  cash: { cashInBank: LineItem; creditCardsAndOverdrafts: LineItem }[];
  property: { property: LineItem; mortgages: LineItem }[];
  investment: { investmentsAndSuperannuation: LineItem; investmentAndMarginLoans: LineItem }[];
  vehicle: { vehiclesAndEquipment: LineItem; vehiclesAndEquipmentLoans: LineItem }[];
  business: { businessInvestments: LineItem; businessLoans: LineItem }[];
  other: { otherAssets: LineItem; otherLoans: LineItem }[];
};

type LineItem = {
  category: string;
  description: string;
  amount: string;
};

type AssetOrLiability =
  | App.Calculators.StatementsOfPosition.Data.Asset
  | App.Calculators.StatementsOfPosition.Data.Liability
  | undefined;

export const transformStatementOfPositionCalculator = (
  data: App.Calculators.Data.CalculatorData & {
    input: BaseCalculatorInput & App.Calculators.StatementsOfPosition.Data.Output;
  }
): StatementOfPositionCalculatorFormSchemaType => {
  const cash = zipWith<AssetOrLiability, Form['cash'][number]>(
    data.input.assets.filter((a) => a.category === CalculatorsStatementsOfPositionDataAssetCategory.CashInBank),
    data.input.liabilities.filter(
      (a) => a.category === CalculatorsStatementsOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts
    ),
    (asset, liability) => ({
      cashInBank: {
        description: asset?.description ?? '',
        amount: asset?.amount.value ?? '',
        category: asset?.category ?? '',
      },
      creditCardsAndOverdrafts: {
        description: liability?.description ?? '',
        amount: liability?.amount.value ?? '',
        category: liability?.category ?? '',
      },
    })
  );

  const vehicle = zipWith<AssetOrLiability, Form['vehicle'][number]>(
    data.input.assets.filter(
      (a) => a.category === CalculatorsStatementsOfPositionDataAssetCategory.VehiclesAndEquipment
    ),
    data.input.liabilities.filter(
      (a) => a.category === CalculatorsStatementsOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans
    ),
    (asset, liability) => ({
      vehiclesAndEquipment: {
        description: asset?.description ?? '',
        amount: asset?.amount.value ?? '',
        category: asset?.category ?? '',
      },
      vehiclesAndEquipmentLoans: {
        description: liability?.description ?? '',
        amount: liability?.amount.value ?? '',
        category: liability?.category ?? '',
      },
    })
  );

  const property = zipWith<AssetOrLiability, Form['property'][number]>(
    data.input.assets.filter((a) => a.category === CalculatorsStatementsOfPositionDataAssetCategory.Property),
    data.input.liabilities.filter((a) => a.category === CalculatorsStatementsOfPositionDataLiabilityCategory.Mortgages),
    (asset, liability) => ({
      property: {
        description: asset?.description ?? '',
        amount: asset?.amount.value ?? '',
        category: asset?.category ?? '',
      },
      mortgages: {
        description: liability?.description ?? '',
        amount: liability?.amount.value ?? '',
        category: liability?.category ?? '',
      },
    })
  );

  const business = zipWith<AssetOrLiability, Form['business'][number]>(
    data.input.assets.filter(
      (a) => a.category === CalculatorsStatementsOfPositionDataAssetCategory.BusinessInvestments
    ),
    data.input.liabilities.filter(
      (a) => a.category === CalculatorsStatementsOfPositionDataLiabilityCategory.BusinessLoans
    ),
    (asset, liability) => ({
      businessInvestments: {
        description: asset?.description ?? '',
        amount: asset?.amount.value ?? '',
        category: asset?.category ?? '',
      },
      businessLoans: {
        description: liability?.description ?? '',
        amount: liability?.amount.value ?? '',
        category: liability?.category ?? '',
      },
    })
  );

  const investment = zipWith<AssetOrLiability, Form['investment'][number]>(
    data.input.assets.filter(
      (a) => a.category === CalculatorsStatementsOfPositionDataAssetCategory.InvestmentsAndSuper
    ),
    data.input.liabilities.filter(
      (a) => a.category === CalculatorsStatementsOfPositionDataLiabilityCategory.InvesementAndMarginLoans
    ),
    (asset, liability) => ({
      investmentsAndSuperannuation: {
        description: asset?.description ?? '',
        amount: asset?.amount.value ?? '',
        category: asset?.category ?? '',
      },
      investmentAndMarginLoans: {
        description: liability?.description ?? '',
        amount: liability?.amount.value ?? '',
        category: liability?.category ?? '',
      },
    })
  );

  const other = zipWith<AssetOrLiability, Form['other'][number]>(
    data.input.assets.filter((a) => a.category === CalculatorsStatementsOfPositionDataAssetCategory.OtherAssets),
    data.input.liabilities.filter(
      (a) => a.category === CalculatorsStatementsOfPositionDataLiabilityCategory.OtherLoans
    ),
    (asset, liability) => ({
      otherAssets: {
        description: asset?.description ?? '',
        amount: asset?.amount.value ?? '',
        category: asset?.category ?? '',
      },
      otherLoans: {
        description: liability?.description ?? '',
        amount: liability?.amount.value ?? '',
        category: liability?.category ?? '',
      },
    })
  );

  return {
    type: CalculatorsEnumsCalculatorType.StatementOfPosition,
    parties: data?.parties || [],
    input: {
      parties: data?.parties || [],
      name: data.input?.name ?? data?.parties?.map((party) => party.name).join() ?? '',
      description: data.input?.description,
      cash: cash.length
        ? cash
        : [
            {
              cashInBank: { description: '', amount: '' },
              creditCardsAndOverdrafts: { description: '', amount: '' },
            },
          ],
      property: property.length
        ? property
        : [
            {
              property: { description: '', amount: '' },
              mortgages: { description: '', amount: '' },
            },
          ],
      investment: investment.length
        ? investment
        : [
            {
              investmentsAndSuperannuation: { description: '', amount: '' },
              investmentAndMarginLoans: { description: '', amount: '' },
            },
          ],
      vehicle: vehicle.length
        ? vehicle
        : [
            {
              vehiclesAndEquipment: { description: '', amount: '' },
              vehiclesAndEquipmentLoans: { description: '', amount: '' },
            },
          ],
      business: business.length
        ? business
        : [
            {
              businessInvestments: { description: '', amount: '' },
              businessLoans: { description: '', amount: '' },
            },
          ],
      other: other.length
        ? other
        : [
            {
              otherAssets: { description: '', amount: '' },
              otherLoans: { description: '', amount: '' },
            },
          ],
    },
  };
};

export const useGetStatementOfPositionCalculator = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['getCalculators', application, calculator],
    queryFn: (): Promise<
      App.Calculators.Data.CalculatorData & {
        input: BaseCalculatorInput & App.Calculators.StatementsOfPosition.Data.Output;
      }
    > => client.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
    select: transformStatementOfPositionCalculator,
  });
};
