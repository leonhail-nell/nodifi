import { removeNonNumeric } from '@nodifi/utils';
import { z } from 'zod';
import { partySchema } from './Party.schema';

export const assetAndLiability = z.object({
  asset: z.object({
    description: z.string(),
    amount: z.string().transform(removeNonNumeric),
  }),
  liability: z.object({
    description: z.string(),
    amount: z.string().transform(removeNonNumeric),
  }),
});

export const statementOfPositionFormSchema = z.object({
  parties: z.array(partySchema),
  name: z.string(),
  description: z.string(),
  cash: z.array(assetAndLiability),
  property: z.array(assetAndLiability),
  investment: z.array(assetAndLiability),
  vehicle: z.array(assetAndLiability),
  business: z.array(assetAndLiability),
  other: z.array(assetAndLiability),
});

export type StatementOfPositionFormSchemaType = z.infer<typeof statementOfPositionFormSchema>;
export type AssetAndLiabilityType = z.infer<typeof assetAndLiability>;
