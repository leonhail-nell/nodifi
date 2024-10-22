import { useHttpClientContext } from '@/providers';
import { EditFinancialAnalysisSchemaType } from '@/schemas';
import {
  CalculatorsFinancialScorecardsEnumsCashFlowChart,
  CalculatorsFinancialScorecardsEnumsFundingAndServicingChart,
  CalculatorsFinancialScorecardsEnumsProfitabilityChart,
} from '@/types/enums';
import { useQuery } from '@tanstack/react-query';

type FinancialAnalysisData = {
  profitabilityData: App.Calculators.Data.FinancialAnalysisData['profitability']['data'];
  cashFlowData: App.Calculators.Data.FinancialAnalysisData['cashFlow']['cashFlowData'];
  cashRatioData: App.Calculators.Data.FinancialAnalysisData['cashFlow']['cashRatioData'];
  fundingAndServicingData: App.Calculators.Data.FinancialAnalysisData['fundingAndServicing']['data'];
  businessValueData: App.Calculators.Data.FinancialAnalysisData['businessValue']['data'];
};

const transformResponse = (
  data: App.Calculators.Data.FinancialAnalysisData
): EditFinancialAnalysisSchemaType & FinancialAnalysisData => {
  return {
    id: data.id,
    profitabilityCharts: {
      revenueGrowth: data.profitability.charts.includes(
        CalculatorsFinancialScorecardsEnumsProfitabilityChart.RevenueGrowthPercentage
      ),
      grossProfitMargin: data.profitability.charts.includes(
        CalculatorsFinancialScorecardsEnumsProfitabilityChart.GrossProfitMarginPercentage
      ),
      netProfitMargin: data.profitability.charts.includes(
        CalculatorsFinancialScorecardsEnumsProfitabilityChart.NetProfitMarginPercentage
      ),
      ebitdao: data.profitability.charts.includes(CalculatorsFinancialScorecardsEnumsProfitabilityChart.Ebitdao),
      returnOnTotalAssets: data.profitability.charts.includes(
        CalculatorsFinancialScorecardsEnumsProfitabilityChart.ReturnOnTotalAssetsPercentage
      ),
      returnOnTotalEquity: data.profitability.charts.includes(
        CalculatorsFinancialScorecardsEnumsProfitabilityChart.ReturnOnTotalEquity
      ),
    },
    profitabilityData: data.profitability.data,
    profitabilityComments: data.profitability.comments,
    cashFlowCharts: {
      receivableDays: data.cashFlow.charts.includes(CalculatorsFinancialScorecardsEnumsCashFlowChart.ReceivableDays),
      inventoryDays: data.cashFlow.charts.includes(CalculatorsFinancialScorecardsEnumsCashFlowChart.InventoryDays),
      payableDays: data.cashFlow.charts.includes(CalculatorsFinancialScorecardsEnumsCashFlowChart.PayablesDays),
      workingCapitalDays: data.cashFlow.charts.includes(
        CalculatorsFinancialScorecardsEnumsCashFlowChart.WorkingCapitalDays
      ),
    },
    cashFlowData: data.cashFlow.cashFlowData,
    cashRatioData: data.cashFlow.cashRatioData,
    cashFlowComments: data.cashFlow.comments,
    fundingAndServicingCharts: {
      debtToAssets: data.fundingAndServicing.charts.includes(
        CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToAssets
      ),
      debtToEquity: data.fundingAndServicing.charts.includes(
        CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToEquity
      ),
      debtToEbitdao: data.fundingAndServicing.charts.includes(
        CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToEbitdao
      ),
      interestCover: data.fundingAndServicing.charts.includes(
        CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.InterestCover
      ),
    },
    fundingAndServicingData: data.fundingAndServicing.data,
    fundingAndServicingComments: data.fundingAndServicing.comments,
    businessValueData: data.businessValue.data,
    businessValue: data.businessValue.comments,
    indicativeValuation: data.businessValue.data.map((period) => ({
      year: period.year,
      ebitdaoMultiplier: String(period.ebitdaoMultiplier),
      indicativeValuation: period.indicativeValuation.value,
      indicativeValuationAverageEbitdao: data.businessValue.indicativeValuationAveEbitdao.value,
    })),
    industryAnalysis: data.industryAnalysis,
    observations: data.observations,
  };
};

export const useFinancialAnalysis = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: [
      'applications',
      application,
      'forms',
      'discovery',
      'financial-scorecard',
      calculator,
      'financial-analysis',
    ],
    queryFn: () => {
      return client.get<App.Calculators.Data.FinancialAnalysisData, []>(
        `applications/${application}/forms/discovery/financial-scorecard/${calculator}/financial-analysis`
      );
    },
    enabled: !!application && !!calculator,
    select: transformResponse,
  });
};
