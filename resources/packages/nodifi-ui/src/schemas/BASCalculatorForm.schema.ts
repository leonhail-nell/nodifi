import { removeNonNumeric } from '@nodifi/utils';
import z from 'zod';
import { partySchema } from './Party.schema';

export const businessActivityStatementQuarterSchema = z.object({
  endDate: z.string(),
  totalSalesExGst: z.string().transform((val) => removeNonNumeric(val) || '0'),
  gstOnSales: z.string().transform((val) => removeNonNumeric(val) || '0'),
  totalPurchasesExGst: z.string().transform((val) => removeNonNumeric(val) || '0'),
  gstOnPurchases: z.string().transform((val) => removeNonNumeric(val) || '0'),
  adjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
  salariesAndWages: z.string().transform((val) => removeNonNumeric(val) || '0'),
});

export const businessActivityStatementFormSchema = z.object({
  selectedBusiness: partySchema?.optional(),
  name: z.string({
    required_error: 'Name Required',
  }),
  description: z.string({
    required_error: 'Description Required',
  }),
  fiscalQuarters: z.array(businessActivityStatementQuarterSchema),
});

export type BusinessActivityStatementFormSchemaType = z.infer<typeof businessActivityStatementFormSchema>;
export type BusinessActivityStatementQuarterSchemaType = z.infer<typeof businessActivityStatementQuarterSchema>;
