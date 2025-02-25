import { z } from 'zod';

export const creditPaperWizardSchema = z.object({
  isDraft: z.boolean(),
  reportUrl: z.string().optional(),
  group: z.object({
    id: z.string(),
    name: z.string(),
    phone: z.string().nullable(),
    email: z.string().nullable(),
    address: z.string().nullable(),
    abn: z.string().nullable(),
  }),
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
        financialAnalysis: z.boolean(),
      })
      .nullable(),
    roleTree: z.boolean(),
    businessDetails: z.array(
      z.object({
        id: z.string(),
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
    businessFeasibilities: z.array(
      z.object({
        id: z.string(),
        name: z.string(),
        calculators: z.array(
          z.object({
            id: z.string(),
            name: z.string(),
            description: z.string(),
            createdAt: z.string(),
            enabled: z.boolean(),
          })
        ),
      })
    ),
    personFeasibilities: z.array(
      z.object({
        id: z.string(),
        name: z.string(),
        calculators: z.array(
          z.object({
            id: z.string(),
            name: z.string(),
            description: z.string(),
            createdAt: z.string(),
            enabled: z.boolean(),
          })
        ),
      })
    ),
    peopleDetails: z.array(
      z.object({
        id: z.string(),
        name: z.string(),
        personalDetails: z.boolean(),
        idInformation: z.boolean(),
        creditInformation: z.boolean(),
        addressHistory: z.boolean(),
        assetsAndLiabilities: z.boolean(),
        incomes: z.boolean(),
        generalExpenses: z.boolean(),
      })
    ),
    includeFormulas: z.boolean(),
  }),
});

export type CreditPaperWizardSchemaType = z.infer<typeof creditPaperWizardSchema>;
