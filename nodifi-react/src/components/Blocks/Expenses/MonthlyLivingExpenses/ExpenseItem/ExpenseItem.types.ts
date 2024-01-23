import { FieldPath } from 'react-hook-form';
import { ExpensesSchemaType } from '../../Expenses.schema';

export interface ExpenseItemProps {
  title: string;
  name: FieldPath<ExpensesSchemaType>;
  value?: string;
  readonly?: boolean;
  indent?: boolean;
}
