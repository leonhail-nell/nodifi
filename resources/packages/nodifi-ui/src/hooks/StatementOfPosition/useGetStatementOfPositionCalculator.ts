import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { defaultStatementOfPositionItem } from '../../constants';
import { useHttpClientContext } from '../../providers';
import { StatementOfPositionCalculatorFormSchemaType } from '../../schemas';
import { BaseCalculatorInput } from '../../types';

export const transformStatementOfPositionCalculator = (
  data: App.Calculators.Data.CalculatorData & {
    input: BaseCalculatorInput & App.Calculators.StatementsOfPosition.Data.Input;
  }
): StatementOfPositionCalculatorFormSchemaType => {
  return {
    type: CalculatorsEnumsCalculatorType.StatementOfPosition,
    parties: data.parties || [],
    input: {
      parties: data.parties || [],
      name: data.input.name || data?.parties?.map((party) => party.name)?.join(', ') || '',
      description: data.input.description || '',
      cash: data.input.cash.map(statementOfPositionMap) || [defaultStatementOfPositionItem],
      investment: data.input.investment.map(statementOfPositionMap) || [defaultStatementOfPositionItem],
      property: data.input.property.map(statementOfPositionMap) || [defaultStatementOfPositionItem],
      vehicle: data.input.vehicle.map(statementOfPositionMap) || [defaultStatementOfPositionItem],
      business: data.input.business.map(statementOfPositionMap) || [defaultStatementOfPositionItem],
      other: data.input.other.map(statementOfPositionMap) || [defaultStatementOfPositionItem],
    },
  };
};

export const statementOfPositionMap = (item: App.Calculators.StatementsOfPosition.Data.AssetLiability) => ({
  asset: {
    description: item?.asset?.description || '',
    amount: item?.asset?.amount?.currency || '',
  },
  liability: {
    description: item?.liability?.description || '',
    amount: item?.liability?.amount?.currency || '',
  },
});

export const useGetStatementOfPositionCalculator = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', calculator],
    queryFn: (): Promise<
      App.Calculators.Data.CalculatorData & {
        input: BaseCalculatorInput & App.Calculators.StatementsOfPosition.Data.Input;
      }
    > => client.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
    select: transformStatementOfPositionCalculator,
  });
};
