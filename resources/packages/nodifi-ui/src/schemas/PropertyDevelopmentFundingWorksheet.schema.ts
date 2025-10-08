import { emptyStringToZero } from '@nodifi/utils';
import { z } from 'zod';
import { removeNonNumeric } from '../utils';
import { partySchema } from './Party.schema';

export const individualCost = z.object({
  totalCost: z.string().transform(removeNonNumeric).transform(emptyStringToZero),
  contributions: z.string().transform(removeNonNumeric).transform(emptyStringToZero),
});

export const propertyDevelopmentFundingWorksheetFormSchema = z.object({
  selectedBusiness: partySchema.optional(),
  calculatorName: z.string(),
  address: z.string(),
  description: z.string(),
  properties: z
    .array(
      z.object({
        typeOfProperty: z.string().or(z.null()),
        units: z.string().transform(removeNonNumeric).or(z.null()),
        unitValue: z.string().transform(removeNonNumeric).or(z.null()),
      })
    )
    .min(1),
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
  sellingPercentage: z.string().transform(emptyStringToZero),
  totalPresales: z.string().transform(removeNonNumeric).transform(emptyStringToZero),
});

export type IndividualCostSchemaType = z.infer<typeof individualCost>;

export type PropertyDevelopmentFundingWorksheetSchemaType = z.infer<
  typeof propertyDevelopmentFundingWorksheetFormSchema
>;
