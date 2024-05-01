import { partySchema } from '@/schemas';
import { removeNonNumeric } from '@/utils';
import { z } from 'zod';

export const statementOfPositionFormSchema = z.object({
  parties: z.array(partySchema),
  name: z.string(),
  description: z.string(),
  cash: z.array(
    z.object({
      cashInBank: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
      creditCardsAndOverdrafts: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
    })
  ),
  property: z.array(
    z.object({
      property: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
      mortgages: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
    })
  ),
  investment: z.array(
    z.object({
      investmentsAndSuperannuation: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
      investmentAndMarginLoans: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
    })
  ),
  vehicle: z.array(
    z.object({
      vehiclesAndEquipment: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
      vehiclesAndEquipmentLoans: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
    })
  ),
  business: z.array(
    z.object({
      businessInvestments: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
      businessLoans: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
    })
  ),
  other: z.array(
    z.object({
      otherAssets: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
      otherLoans: z.object({
        description: z.string(),
        amount: z.string().transform(removeNonNumeric),
      }),
    })
  ),
});

export type StatementOfPositionFormSchemaType = z.infer<typeof statementOfPositionFormSchema>;
