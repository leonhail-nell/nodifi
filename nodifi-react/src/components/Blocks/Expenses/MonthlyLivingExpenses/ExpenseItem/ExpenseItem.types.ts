import { ExpensesSchemaType } from '@/schemas';
import { FieldPath } from 'react-hook-form';

export interface ExpenseItemProps {
  title: string;
  name: FieldPath<ExpensesSchemaType>;
  value?: string;
  readonly?: boolean;
  indent?: boolean;
}
