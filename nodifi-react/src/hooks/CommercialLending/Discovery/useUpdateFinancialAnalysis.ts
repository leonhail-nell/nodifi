import { EditFinancialAnalysisSchemaType } from '@/components/Blocks/CommercialLending/Discovery/FinancialAnalysis/Profitability/EditFinancialAnalysis.schema';
import { useHttpClientContext } from '@/providers';
import {
  CalculatorsFinancialScorecardsEnumsCashFlowChart,
  CalculatorsFinancialScorecardsEnumsFundingAndServicingChart,
  CalculatorsFinancialScorecardsEnumsProfitabilityChart,
} from '@/types/enums';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
  earningsMultiple: { year: string; ebitdaoMultiplier: string }[];
};

const transformRequest = (data: EditFinancialAnalysisSchemaType): UpdateFinancialAnalysisRequest => {
  const profitabilityChartMap: Record<string, string> = {
    revenueGrowth: CalculatorsFinancialScorecardsEnumsProfitabilityChart.RevenueGrowthPercentage,
    grossProfitMargin: CalculatorsFinancialScorecardsEnumsProfitabilityChart.GrossProfitMarginPercentage,
    netProfitMargin: CalculatorsFinancialScorecardsEnumsProfitabilityChart.NetProfitMarginPercentage,
    ebitdao: CalculatorsFinancialScorecardsEnumsProfitabilityChart.Ebitdao,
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
    debtToEbitdao: CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToEbitdao,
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
    earningsMultiple: data.indicativeValuation.map(({ year, ebitdaoMultiplier }) => ({
      year,
      ebitdaoMultiplier,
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
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useFinancialAnalysis'] }),
  });
};
