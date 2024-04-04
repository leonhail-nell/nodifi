import { z } from 'zod';

export const individualCost = z.object({
  totalCost: z.string(),
  contribution: z.string(),
  bankFunding: z.string(),
  perUnit: z.string(),
});

export type IndividualCostSchemaType = z.infer<typeof individualCost>;

export const propertyDevelopmentFundingWorksheetFormSchema = z.object({
  businessId: z.string(),
  calculatorName: z.string(),
  address: z.string(),
  description: z.string(),
  properties: z.array(
    z.object({
      typeOfProperty: z.string(),
      units: z.string(),
      unitValue: z.string(),
      grossValue: z.string(),
    })
  ),
  developmentCosts: z.object({
    acquisition: z.object({
      landValuation: individualCost,
      acquisitionCosts: individualCost,
      developmentApprovalCosts: individualCost,
      other: individualCost,
      acquisitionSubtotal: individualCost,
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
      developmentSubtotal: individualCost,
    }),
    gst: individualCost,
    capitalisedInterest: individualCost,
    totalDevelopmentCosts: individualCost,
  }),
  sellingCosts: z.string(),
  totalPresales: z.string(),
});

export type PropertyDevelopmentFundingWorksheetSchemaType = z.infer<
  typeof propertyDevelopmentFundingWorksheetFormSchema
>;
