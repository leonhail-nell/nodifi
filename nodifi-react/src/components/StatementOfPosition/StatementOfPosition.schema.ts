import {
  CalculatorsStatementOfPositionDataAssetCategory,
  CalculatorsStatementOfPositionDataLiabilityCategory,
} from '@/types/enums';
import { z } from 'zod';

export const statementOfPositionFormSchema = z.object({
  nameOfApplicant: z.string(),
  description: z.string(),
  assets: z.object({
    cashInBank: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.CashInBank),
        description: z.string(),
        amount: z.string(),
      })
    ),
    property: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.Property),
        description: z.string(),
        amount: z.string(),
      })
    ),
    investmentsAndSuperannuation: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.InvestmentsAndSuper),
        description: z.string(),
        amount: z.string(),
      })
    ),
    vehiclesAndEquipment: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.VehiclesAndEquipment),
        description: z.string(),
        amount: z.string(),
      })
    ),
    businessInvestments: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.BusinessInvestments),
        description: z.string(),
        amount: z.string(),
      })
    ),
    otherAssets: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.OtherAssets),
        description: z.string(),
        amount: z.string(),
      })
    ),
  }),
  liabilities: z.object({
    creditCardsAndOverdrafts: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts),
        description: z.string(),
        amount: z.string(),
      })
    ),
    mortgages: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.Mortgages),
        description: z.string(),
        amount: z.string(),
      })
    ),
    investmentAndMarginLoans: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.InvesementAndMarginLoans),
        description: z.string(),
        amount: z.string(),
      })
    ),
    vehicleAndEquipmentLoans: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans),
        description: z.string(),
        amount: z.string(),
      })
    ),
    businessLoans: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.BusinessLoans),
        description: z.string(),
        amount: z.string(),
      })
    ),
    otherLoans: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.OtherLoans),
        description: z.string(),
        amount: z.string(),
      })
    ),
  }),
});

export type StatementOfPositionFormSchemaType = z.infer<typeof statementOfPositionFormSchema>;
