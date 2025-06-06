import { BankStatementsEnumsRequestType, BankStatementsEnumsStatementPeriod } from '@nodifi/types';
import { z } from 'zod';

export const sendBankStatementRequestSchema = z.object({
  recipient: z.string().nullable(),
  sendToPhone: z.boolean(),
  privacyConsent: z.boolean().nullable(),
  statementPeriod: z.nativeEnum(BankStatementsEnumsStatementPeriod),
  requestType: z.nativeEnum(BankStatementsEnumsRequestType),
  individuals: z.array(z.string()),
  business: z.string().nullable(),
});

export type SendBankStatementRequestSchemaType = z.infer<typeof sendBankStatementRequestSchema>;
