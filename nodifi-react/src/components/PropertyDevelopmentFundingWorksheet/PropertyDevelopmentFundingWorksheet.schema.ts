import { removeNonNumeric } from '@/utils';
import { z } from 'zod';

export const partyData = z
  .object({
    id: z.string(),
    kind: z.object({
      id: z.string(),
      name: z.string(),
    }),
    name: z.string(),
  })
  .optional();

export const individualCost = z.object({
  totalCost: z.string().transform(removeNonNumeric),
  contributions: z.string().transform(removeNonNumeric),
});

export const propertyDevelopmentFundingWorksheetFormSchema = z.object({
  selectedBusiness: partyData,
  calculatorName: z.string(),
  address: z.string(),
  description: z.string(),
  properties: z
    .array(
      z.object({
        typeOfProperty: z.string(),
        units: z.string(),
        unitValue: z.string().transform(removeNonNumeric),
      })
    )
    .min(2),
  developmentCosts: z.object({
    acquisition: z.object({
      landValuation: individualCost,
      acquisitionCosts: individualCost,
      approvalCosts: individualCost,
      otherCosts: individualCost,
    }),
    development: z.object({
      constructionCosts: individualCost,
      contingency: individualCost,
      councilFees: individualCost,
      statutoryCosts: individualCost,
      consultants: individualCost,
      strataCosts: individualCost,
      managementFees: individualCost,
      marketing: individualCost,
      sellingCosts: individualCost,
      financingCosts: individualCost,
      openSpaceFees: individualCost,
    }),
    gst: individualCost,
    capitalisedInterest: individualCost,
  }),
  sellingPercentage: z.string(),
  totalPresales: z.string().transform(removeNonNumeric),
});

export type IndividualCostSchemaType = z.infer<typeof individualCost>;

export type PropertyDevelopmentFundingWorksheetSchemaType = z.infer<
  typeof propertyDevelopmentFundingWorksheetFormSchema
>;
