import {
  CalculatorsStatementOfPositionDataAssetCategory,
  CalculatorsStatementOfPositionDataLiabilityCategory,
} from '@/types/enums';
import { removeNonNumeric } from '@/utils';
import { z } from 'zod';

export const statementOfPositionFormSchema = z.object({
  applicants: z.array(
    z.object({
      identifier: z.number().nullable(),
      name: z.string(),
      applicantType: z.string(),
    })
  ),
  nameOfApplicant: z.string(),
  description: z.string(),
  assets: z.object({
    cashInBank: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.CashInBank),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    property: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.Property),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    investmentsAndSuperannuation: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.InvestmentsAndSuper),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    vehiclesAndEquipment: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.VehiclesAndEquipment),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    businessInvestments: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.BusinessInvestments),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    otherAssets: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataAssetCategory.OtherAssets),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
  }),
  liabilities: z.object({
    creditCardsAndOverdrafts: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.CreditCardsAndOverdrafts),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    mortgages: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.Mortgages),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    investmentAndMarginLoans: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.InvesementAndMarginLoans),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    vehicleAndEquipmentLoans: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.VehicleAndEquipmentLoans),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    businessLoans: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.BusinessLoans),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
    otherLoans: z.array(
      z.object({
        category: z.literal(CalculatorsStatementOfPositionDataLiabilityCategory.OtherLoans),
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      })
    ),
  }),
});

export type StatementOfPositionFormSchemaType = z.infer<typeof statementOfPositionFormSchema>;
