import { BankStatementsEnumsRequestType, BankStatementsEnumsStatementPeriod } from '@nodifi/types';
import z from 'zod';
import { subjectsDocumentRequestFormSchema } from './DocumentCollectionRequestsForm.schema';

export const bankStatementSubjectSchema = z.object({
  id: z.string(),
  name: z.string(),
  type: z.nativeEnum(BankStatementsEnumsRequestType),
});

export const bankStatementRequestRowSchema = z.object({
  id: z.string(),
  statementPeriod: z.nativeEnum(BankStatementsEnumsStatementPeriod),
  subjects: z.array(bankStatementSubjectSchema),
  isCompleted: z.boolean().optional(),
  updateRevokeStatus: z.boolean().optional(),
});

export const clientPortalConfigurationSchema = z.object({
  factFindEnabled: z.array(z.string()),
  documentCollectionEnabled: z.array(z.string()),
  subjects: z.array(subjectsDocumentRequestFormSchema),
  bankStatementRequests: z.array(bankStatementRequestRowSchema),
});

export type ClientPortalConfigurationSchemaType = z.infer<typeof clientPortalConfigurationSchema>;
export type BankStatementRequestRowSchemaType = z.infer<typeof bankStatementRequestRowSchema>;
export type BankStatementSubjectSchemaType = z.infer<typeof bankStatementSubjectSchema>;
