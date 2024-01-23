import { CurrencyField, ExpenseItemProps } from '@/components';
import { formatCurrency } from '@/utils';
import { Stack, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../Expenses.schema';

export const ExpenseItem = ({ title, name, value, indent = false, readonly = false }: ExpenseItemProps) => {
  const { control } = useFormContext<ExpensesSchemaType>();

  return (
    <Stack
      direction={{ xs: 'column', sm: 'row' }}
      spacing={{ xs: 1, sm: 0 }}
      justifyContent={'space-between'}
      alignItems={{ xs: 'left', sm: 'center' }}
      paddingY={1.5}
      paddingLeft={indent ? 6 : 2}
      paddingRight={2}
    >
      <Typography variant="body1">{title}</Typography>

      {readonly ? (
        <Typography variant="body1">{formatCurrency(value)}</Typography>
      ) : (
        <CurrencyField
          control={control}
          name={name}
          sx={{ width: { xs: '100%', sm: 'auto' } }}
          placeholder={'0'}
          decimalScale={0}
        />
      )}
    </Stack>
  );
};
