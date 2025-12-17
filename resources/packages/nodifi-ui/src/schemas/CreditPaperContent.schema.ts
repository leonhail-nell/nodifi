import { z } from 'zod';

export const creditPaperContentSchema = z.object({
  name: z.string(),
  coverPage: z.object({
    enabled: z.boolean(),
    expanded: z.boolean(),
    title: z.string(),
    subtitle: z.string(),
    documentColour: z
      .string()
      .regex(/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/, 'Invalid hex color.')
      .min(4)
      .max(7),
  }),
  tableOfContents: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
  }),
  brokerContactDetails: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    people: z
      .array(
        z.object({
          id: z.string(),
          name: z.string(),
          phone: z.string(),
          email: z.string(),
        })
      )
      .nullable(), // TODO: remove nullable
    group: z
      .object({
        id: z.string(),
        name: z.string(),
        phone: z.string().nullable(),
        email: z.string().nullable(),
        address: z.string().nullable(),
        abn: z.string().nullable(),
      })
      .nullable(),
  }),
  purpose: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    content: z.string().nullable(), // TODO: remove nullable
  }),
  clientOverview: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    showPrimaryBorrowerDetails: z.boolean(),
    showBusinessBackground: z.boolean(),
    showBusinessStrategy: z.boolean().nullable(),
    showManagementExperience: z.boolean(),
    businessBackground: z.string(),
    businessStrategy: z.string(),
    managementExperience: z.string(),
  }),
  consolidatedGroup: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    financialScorecard: z.boolean(),
    profitability: z.boolean(),
    cashFlow: z.boolean(),
    fundingAndDebtServicing: z.boolean(),
    businessValue: z.boolean(),
    industryAnalysis: z.boolean(),
    observations: z.boolean(),
  }),
  businessStructureTree: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    structures: z.array(
      z.object({
        id: z.string(),
        name: z.string(),
        enabled: z.boolean(),
      })
    ),
    personStructures: z.array(
      z.object({
        id: z.string(),
        name: z.string(),
        enabled: z.boolean(),
      })
    ),
  }),
  proposedScenario: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    scenario: z.string().nullable(),
    entitySummary: z.boolean(),
    sourceAndFunds: z.boolean(),
    debtServicingRatios: z.boolean(),
    commentary: z.boolean(),
    facilitiesDetailsBreakdown: z.boolean(),
  }),
  businessDetails: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    businesses: z.array(
      z.object({
        id: z.string(),
        name: z.string(),
        details: z.boolean(),
        financialScorecard: z.boolean(),
        financialAnalysis: z.boolean(),
      })
    ),
    people: z.array(
      z.object({
        id: z.string(),
        name: z.string(),
        details: z.boolean(),
        financialScorecard: z.boolean(),
        financialAnalysis: z.boolean(),
      })
    ),
  }),
  feasibility: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    businesses: z
      .array(
        z.object({
          id: z.string(),
          name: z.string(),
          tools: z.array(
            z.object({
              id: z.string(),
              name: z.string(),
              description: z.string(),
              createdAt: z.string(),
              enabled: z.boolean(),
            })
          ),
          pageBreak: z.boolean(),
        })
      )
      .nullable(), // TODO: remove nullable
    people: z
      .array(
        z.object({
          id: z.string(),
          name: z.string(),
          tools: z.array(
            z.object({
              id: z.string(),
              name: z.string(),
              description: z.string(),
              createdAt: z.string(),
              enabled: z.boolean(),
            })
          ),
          pageBreak: z.boolean(),
        })
      )
      .nullable(), // TODO: remove nullable
  }),
  peopleDetails: z.object({
    enabled: z.boolean(),
    pageBreak: z.boolean(),
    expanded: z.boolean(),
    people: z
      .array(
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
      )
      .nullable(), // TODO: remove nullable
  }),
  formulas: z.object({
    enabled: z.boolean(),
    expanded: z.boolean(),
  }),
});

export type CreditPaperContentSchemaType = z.infer<typeof creditPaperContentSchema>;
