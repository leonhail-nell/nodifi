import { clientApi } from '@nodifi/client-api';
import {
  CalculatorsFinancialScorecardsEnumsCashFlowChart,
  CalculatorsFinancialScorecardsEnumsFundingAndServicingChart,
  CalculatorsFinancialScorecardsEnumsProfitabilityChart,
} from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';

type FinancialAnalysisData = {
  profitabilityData: App.Calculators.Data.FinancialAnalysisData['profitability']['data'];
  profitabilityCanGenerateCommentary: boolean;
  cashFlowData: App.Calculators.Data.FinancialAnalysisData['cashFlow']['cashFlowData'];
  cashRatioData: App.Calculators.Data.FinancialAnalysisData['cashFlow']['cashRatioData'];
  cashFlowCanGenerateCommentary: boolean;
  fundingAndServicingData: App.Calculators.Data.FinancialAnalysisData['fundingAndServicing']['data'];
  fundingAndServicingCanGenerateCommentary: boolean;
  businessValueData: App.Calculators.Data.FinancialAnalysisData['businessValue']['data'];
  businessValueCanGenerateCommentary: boolean;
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
      ebitda: data.profitability.charts.includes(CalculatorsFinancialScorecardsEnumsProfitabilityChart.Ebitda),
      returnOnTotalAssets: data.profitability.charts.includes(
        CalculatorsFinancialScorecardsEnumsProfitabilityChart.ReturnOnTotalAssetsPercentage
      ),
      returnOnTotalEquity: data.profitability.charts.includes(
        CalculatorsFinancialScorecardsEnumsProfitabilityChart.ReturnOnTotalEquity
      ),
    },
    profitabilityData: data.profitability.data,
    profitabilityCanGenerateCommentary: data.profitability.canGenerateCommentary,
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
    cashFlowCanGenerateCommentary: data.cashFlow.canGenerateCommentary,
    cashFlowComments: data.cashFlow.comments,
    fundingAndServicingCharts: {
      debtToAssets: data.fundingAndServicing.charts.includes(
        CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToAssets
      ),
      debtToEquity: data.fundingAndServicing.charts.includes(
        CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToEquity
      ),
      debtToEbitda: data.fundingAndServicing.charts.includes(
        CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.DebtToEbitda
      ),
      interestCover: data.fundingAndServicing.charts.includes(
        CalculatorsFinancialScorecardsEnumsFundingAndServicingChart.InterestCover
      ),
    },
    fundingAndServicingData: data.fundingAndServicing.data,
    fundingAndServicingCanGenerateCommentary: data.fundingAndServicing.canGenerateCommentary,
    fundingAndServicingComments: data.fundingAndServicing.comments,
    businessValueData: data.businessValue.data,
    businessValueCanGenerateCommentary: data.businessValue.canGenerateCommentary,
    businessValue: data.businessValue.comments,
    indicativeValuation: data.businessValue.data.map((period) => ({
      year: period.year,
      ebitdaMultiplier: String(period.ebitdaMultiplier),
      indicativeValuation: period.indicativeValuation.value,
      indicativeValuationAverageEbitda: data.businessValue.indicativeValuationAveEbitda.value,
    })),
    industryAnalysis: data.industryAnalysis,
    observations: data.observations,
  };
};

export const useFinancialAnalysis = (application?: string, calculator?: string) => {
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
      return clientApi.get<App.Calculators.Data.FinancialAnalysisData, []>(
        `applications/${application}/forms/discovery/financial-scorecard/${calculator}/financial-analysis`
      );
    },
    enabled: !!application && !!calculator,
    select: transformResponse,
  });
};
