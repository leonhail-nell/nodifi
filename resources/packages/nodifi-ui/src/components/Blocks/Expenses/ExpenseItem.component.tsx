import { Stack, Typography } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { formatCurrency } from '../../../utils';
import { CurrencyField } from '../../Forms/CurrencyField.component';

export interface ExpenseItemProps<T extends FieldValues> {
  title: string;
  control: Control<T>;
  name: FieldPath<T>;
  value?: string;
  readonly?: boolean;
  indent?: boolean;
}

export const ExpenseItem = <T extends FieldValues>({
  title,
  name,
  control,
  value,
  indent = false,
  readonly = false,
}: ExpenseItemProps<T>) => {
  return (
    <Stack
      direction={'row'}
      spacing={3}
      justifyContent={'space-between'}
      alignItems={'center'}
      paddingY={1.5}
      paddingLeft={indent ? 4 : 2}
      paddingRight={2}
    >
      <Typography variant={'body1'}>{title}</Typography>

      <Stack minWidth={144} maxWidth={144}>
        {readonly ? (
          <Typography variant={'body1'}>{formatCurrency(value)}</Typography>
        ) : (
          <CurrencyField control={control} name={name} sx={{ width: '100%' }} placeholder={'0'} />
        )}
      </Stack>
    </Stack>
  );
};
