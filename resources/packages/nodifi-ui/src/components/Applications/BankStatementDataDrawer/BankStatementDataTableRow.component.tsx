import { Stack, TableCell, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useCallback } from 'react';
import { Control, Controller, FieldPath, FieldValue, FieldValues, useFormContext } from 'react-hook-form';
import { CurrencyField, StyledTableRow } from '../../../components';
import { BankStatementToggleOptions } from '../../../constants';
interface BankStatementDataTableRowProps<T extends FieldValues> {
  title: string;
  control: Control<T>;
  name: FieldPath<T>;
  toggleName: FieldPath<T>;
  currentValue: FieldValue<T>;
  bankStatementValue?: FieldValue<T>;
}

export const BankStatementDataTableRow = <T extends FieldValues>({
  title,
  control,
  name,
  toggleName,
  currentValue,
  bankStatementValue,
}: BankStatementDataTableRowProps<T>) => {
  const { setValue, watch } = useFormContext<T>();

  const toggleValue = watch(toggleName);

  const handleChangeToggle = useCallback(
    (value: string) => {
      const fieldValue =
        value === BankStatementToggleOptions.current
          ? currentValue // Apply current value prop (existing living expense) if selected toggle is current
          : value === BankStatementToggleOptions.bankStatement && bankStatementValue
            ? bankStatementValue // Apply bank statement value prop if selected toggle is bank statement
            : ('' as FieldValue<T>);

      // Update currency field based of selected toggle value
      setValue(name, fieldValue, { shouldDirty: true });
    },
    [setValue, name, bankStatementValue, currentValue]
  );

  return (
    <StyledTableRow noCursor noHover>
      <TableCell>
        <Stack paddingLeft={6}>{title}</Stack>
      </TableCell>
      <TableCell align={'right'}>
        <Controller
          control={control}
          name={toggleName}
          render={({ field: { onChange, ...field } }) => (
            <ToggleButtonGroup
              fullWidth
              exclusive
              size="small"
              onChange={(_, value) => {
                if (value === null) return;
                onChange(value);
                handleChangeToggle(value);
              }}
              {...field}
            >
              {Object.values(BankStatementToggleOptions).map((option) => (
                <ToggleButton
                  key={option}
                  value={option}
                  disabled={option === BankStatementToggleOptions.bankStatement && !bankStatementValue}
                  sx={(theme) => ({
                    '&.Mui-selected': {
                      backgroundColor: theme.palette.primary.light,
                    },
                    '&.Mui-selected:hover': {
                      backgroundColor: theme.palette.primary.light,
                    },
                  })}
                >
                  {option === BankStatementToggleOptions.current && (
                    <Stack alignItems={'center'} justifyContent={'center'}>
                      <Typography variant={'small'} sx={{ fontSize: '10px', lineHeight: '12px' }}>
                        {option}
                      </Typography>
                      <Typography whiteSpace={'nowrap'}>{formatCurrency(currentValue, 0)}</Typography>
                    </Stack>
                  )}

                  {option === BankStatementToggleOptions.bankStatement && (
                    <Stack alignItems={'center'} justifyContent={'center'}>
                      <Typography variant={'small'} whiteSpace={'nowrap'} sx={{ fontSize: '10px', lineHeight: '12px' }}>
                        {option}
                      </Typography>
                      <Typography whiteSpace={'nowrap'}>
                        {bankStatementValue ? formatCurrency(bankStatementValue, 0) : '-'}
                      </Typography>
                    </Stack>
                  )}

                  {option === BankStatementToggleOptions.custom && <Typography>{option}</Typography>}
                </ToggleButton>
              ))}
            </ToggleButtonGroup>
          )}
        />
      </TableCell>
      <TableCell sx={{ pr: 3 }} align={'right'} width={'20%'}>
        <CurrencyField
          control={control}
          name={name}
          placeholder={'0'}
          disabled={toggleValue !== BankStatementToggleOptions.custom}
        />
      </TableCell>
    </StyledTableRow>
  );
};
