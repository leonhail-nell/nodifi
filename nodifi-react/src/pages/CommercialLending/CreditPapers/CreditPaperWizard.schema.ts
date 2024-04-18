import { z } from 'zod';

export const creditPaperWizardSchema = z.object({
  documentSetup: z.object({
    documentName: z.string(),
    introduction: z.object({
      enabled: z.boolean(),
      text: z.string(),
    }),
    businessBackground: z.object({
      enabled: z.boolean(),
      text: z.string(),
    }),
    managementExperience: z.object({
      enabled: z.boolean(),
      text: z.string(),
    }),
  }),
  businessAndFacilityDetails: z.object({
    consolidatedGroup: z
      .object({
        scorecard: z.boolean(),
        annualisedDataComments: z.boolean(),
        financialAnalysis: z.boolean(),
      })
      .nullable(),
    roleTree: z.boolean(),
    businessDetails: z.array(
      z.object({
        name: z.string(),
        details: z.boolean(),
        financialScorecard: z.boolean(),
        financialAnalysis: z.boolean(),
      })
    ),
    includeScenario: z.boolean(),
    scenario: z.string().nullable(),
    servicing: z.boolean(),
    commentary: z.boolean(),
  }),
  annexures: z.object({
    businessFeasibilities: z.array(z.string()),
    personFeasibilities: z.array(z.string()),
    peopleDetails: z.array(
      z.object({
        name: z.string(),
        personalDetails: z.boolean(),
        idInformation: z.boolean(),
        creditInformation: z.boolean(),
        addressHistory: z.boolean(),
        assetsAndLiabilities: z.boolean(),
        generalExpenses: z.boolean(),
      })
    ),
  }),
});

export type CreditPaperWizardSchemaType = z.infer<typeof creditPaperWizardSchema>;
