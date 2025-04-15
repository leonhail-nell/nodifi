import {
  CalculatorsFinancialScorecardsEnumsCashFlowChart,
  CalculatorsFinancialScorecardsEnumsFundingAndServicingChart,
  CalculatorsFinancialScorecardsEnumsProfitabilityChart,
} from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';

type UpdateFinancialAnalysisRequest = {
  profitabilityCharts: string[];
  profitabilityComments: string;
  cashFlowCharts: string[];
  cashFlowComments: string;
  fundingAndServicingCharts: string[];
  fundingAndServicingComments: string;
  businessValue: string;
  industryAnalysis: string;
  observations: string;
  earningsMultiple: { year: string; ebitdaMultiplier: string }[];
};

const transformRequest = (data: EditFinancialAnalysisSchemaType): UpdateFinancialAnalysisRequest => {
  const profitabilityChartMap: Record<string, string> = {
    revenueGrowth: CalculatorsFinancialScorecardsEnumsProfitabilityChart.RevenueGrowthPercentage,
    grossProfitMargin: CalculatorsFinancialScorecardsEnumsProfitabilityChart.GrossProfitMarginPercentage,
    netProfitMargin: CalculatorsFinancialScorecardsEnumsProfitabilityChart.NetProfitMarginPercentage,
    ebitda: CalculatorsFinancialScorecardsEnumsProfitabilityChart.Ebitda,
    returnOnTotalAssets: CalculatorsFinancialScorecardsEnumsProfitabilityChart.ReturnOnTotalAssetsPercentage,
    returnOnTotalEquity: CalculatorsFinancialScorecardsEnumsProfitabilityChart.ReturnOnTotalEquity,
  };

  const cashFlowChartsMap: Record<string, string> = {
    receivableDays: CalculatorsFinancialScorecardsEnumsCashFlowChart.ReceivableDays,
    inventoryDays: CalculatorsFinancialScorecardsEnumsCashFlowChart.InventoryDays,
    payableDays: CalculatorsFinancialScorecardsEnumsCashFlowChart.PayablesDays,
    workingCapitalDays: CalculatorsFinancialScorecardsEnumsCashFlowChart.WorkingCapitalDays,
  };

  const fundingAndServicingCharts: Record<string, string> = {
    debtToAssets: CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToAssets,
    debtToEquity: CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToEquity,
    debtToEbitda: CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToEbitda,
    interestCover: CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.InterestCover,
  };

  return {
    profitabilityCharts: Object.entries(data.profitabilityCharts)
      .map(([key, value]) => (value ? profitabilityChartMap[key] : undefined))
      .filter((value) => !!value) as string[],
    profitabilityComments: data.profitabilityComments,
    cashFlowCharts: Object.entries(data.cashFlowCharts)
      .map(([key, value]) => (value ? cashFlowChartsMap[key] : undefined))
      .filter((value) => !!value) as string[],
    cashFlowComments: data.cashFlowComments,
    fundingAndServicingCharts: Object.entries(data.fundingAndServicingCharts)
      .map(([key, value]) => (value ? fundingAndServicingCharts[key] : undefined))
      .filter((value) => !!value) as string[],
    fundingAndServicingComments: data.fundingAndServicingComments,
    businessValue: data.businessValue,
    industryAnalysis: data.industryAnalysis,
    observations: data.observations,
    earningsMultiple: data.indicativeValuation.map(({ year, ebitdaMultiplier }) => ({
      year,
      ebitdaMultiplier,
    })),
  };
};

export const useUpdateFinancialAnalysis = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator?: string;
      data: EditFinancialAnalysisSchemaType;
    }) =>
      client.patch(
        `applications/${application}/forms/discovery/financial-scorecard/${calculator}/financial-analysis`,
        transformRequest(data)
      ),
    onSuccess: (_, { application, calculator }) => {
      queryClient.invalidateQueries({
        queryKey: [
          'applications',
          application,
          'forms',
          'discovery',
          'financial-scorecard',
          calculator,
          'financial-analysis',
        ],
      });
    },
  });
};
