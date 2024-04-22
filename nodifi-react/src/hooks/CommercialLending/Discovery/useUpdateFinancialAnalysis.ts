import { EditFinancialAnalysisSchemaType } from '@/components/Blocks/CommercialLending/Discovery/FinancialAnalysis/Profitability/EditFinancialAnalysis.schema';
import { useHttpClientContext } from '@/providers';
import {
  CalculatorsEnumFinancialAnalysisCashFlowChart,
  CalculatorsEnumFinancialAnalysisFundingAndServicingChart,
  CalculatorsEnumFinancialAnalysisProfitabilityChart,
} from '@/types/enums';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateFinancialAnalysisRequest = {
  profitability_charts: string[];
  profitability_comments: string;
  cash_flow_charts: string[];
  cash_flow_comments: string;
  funding_and_servicing_charts: string[];
  funding_and_servicing_comments: string;
  business_value: string;
  industry_analysis: string;
  observations: string;
};

const transformRequest = (data: EditFinancialAnalysisSchemaType): UpdateFinancialAnalysisRequest => {
  const profitabilityChartMap: Record<string, string> = {
    revenueGrowth: CalculatorsEnumFinancialAnalysisProfitabilityChart.RevenueGrowthPercentage,
    grossProfitMargin: CalculatorsEnumFinancialAnalysisProfitabilityChart.GrossProfitMarginPercentage,
    netProfitMargin: CalculatorsEnumFinancialAnalysisProfitabilityChart.NetProfitMarginPercentage,
    ebitdao: CalculatorsEnumFinancialAnalysisProfitabilityChart.Ebitdao,
    returnOnTotalAssets: CalculatorsEnumFinancialAnalysisProfitabilityChart.ReturnOnTotalAssetsPercentage,
    returnOnTotalEquity: CalculatorsEnumFinancialAnalysisProfitabilityChart.ReturnOnTotalEquity,
  };

  const cashFlowChartsMap: Record<string, string> = {
    receivableDays: CalculatorsEnumFinancialAnalysisCashFlowChart.ReceivableDays,
    inventoryDays: CalculatorsEnumFinancialAnalysisCashFlowChart.InventoryDays,
    payableDays: CalculatorsEnumFinancialAnalysisCashFlowChart.PayablesDays,
    workingCapitalDays: CalculatorsEnumFinancialAnalysisCashFlowChart.WorkingCapitalDays,
  };

  const fundingAndServicingCharts: Record<string, string> = {
    debtToAssets: CalculatorsEnumFinancialAnalysisFundingAndServicingChart.DebtToAssets,
    debtToEquity: CalculatorsEnumFinancialAnalysisFundingAndServicingChart.DebtToEquity,
    debtToEbitdao: CalculatorsEnumFinancialAnalysisFundingAndServicingChart.DebtToEbitdao,
    interestCover: CalculatorsEnumFinancialAnalysisFundingAndServicingChart.InterestCover,
  };

  return {
    profitability_charts: Object.entries(data.profitabilityCharts)
      .map(([key, value]) => (value ? profitabilityChartMap[key] : undefined))
      .filter((value) => !!value) as string[],
    profitability_comments: data.profitabilityComments,
    cash_flow_charts: Object.entries(data.cashFlowCharts)
      .map(([key, value]) => (value ? cashFlowChartsMap[key] : undefined))
      .filter((value) => !!value) as string[],
    cash_flow_comments: data.cashFlowComments,
    funding_and_servicing_charts: Object.entries(data.fundingAndServicingCharts)
      .map(([key, value]) => (value ? fundingAndServicingCharts[key] : undefined))
      .filter((value) => !!value) as string[],
    funding_and_servicing_comments: data.fundingAndServicingComments,
    business_value: data.businessValue,
    industry_analysis: data.industryAnalysis,
    observations: data.observations,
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
