import { z } from 'zod';

export const editFinancialAnalysisSchema = z.object({
  id: z.string(),
  profitabilityCharts: z.object({
    revenueGrowth: z.boolean(),
    grossProfitMargin: z.boolean(),
    netProfitMargin: z.boolean(),
    ebitdao: z.boolean(),
    returnOnTotalAssets: z.boolean(),
    returnOnTotalEquity: z.boolean(),
  }),
  profitabilityComments: z.string(),
  cashFlowCharts: z.object({
    receivableDays: z.boolean(),
    inventoryDays: z.boolean(),
    payableDays: z.boolean(),
    workingCapitalDays: z.boolean(),
  }),
  cashFlowComments: z.string(),
  fundingAndServicingCharts: z.object({
    debtToAssets: z.boolean(),
    debtToEquity: z.boolean(),
    debtToEbitdao: z.boolean(),
    interestCover: z.boolean(),
  }),
  fundingAndServicingComments: z.string(),
  businessValue: z.string(),
  indicativeValuation: z.array(
    z.object({
      year: z.string(),
      ebitdaoMultiplier: z.string(),
      indicativeValuation: z.string(),
      indicativeValuationAverageEbitdao: z.string(),
    })
  ),
  industryAnalysis: z.string(),
  observations: z.string(),
});

export type EditFinancialAnalysisSchemaType = z.infer<typeof editFinancialAnalysisSchema>;
