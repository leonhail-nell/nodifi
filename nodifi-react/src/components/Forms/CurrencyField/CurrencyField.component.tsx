import { CurrencyFieldProps } from '@/components';
import { isNumber } from '@/utils';
import { InputAdornment, TextField } from '@mui/material';
import { useCallback } from 'react';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatValues, NumericFormat } from 'react-number-format';

export const CurrencyField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  maxValue = 10000000,
  minValue,
  control,
  name,
  decimalScale = 0,
  placeholder = '0.00',
  thousandSeparator = ',',
  allowNegative = false,
  ...rest
}: CurrencyFieldProps<TFieldValues, TName>) => {
  const isAllowed = useCallback(
    (values: NumberFormatValues) => {
      const { floatValue } = values;
      const result = [];

      if (isNumber(maxValue) && typeof floatValue === 'number') {
        result.push(floatValue <= maxValue);
      }

      if (isNumber(minValue) && typeof floatValue === 'number') {
        result.push(floatValue >= minValue);
      }

      return result.every(Boolean);
    },
    [maxValue, minValue]
  );

  return (
    <Controller
      name={name}
      control={control}
      render={({ field: { ref, ...restField } }) => (
        <NumericFormat
          customInput={TextField}
          placeholder={placeholder}
          decimalScale={decimalScale}
          thousandSeparator={thousandSeparator}
          allowNegative={allowNegative}
          isAllowed={isAllowed}
          {...restField}
          InputProps={{
            startAdornment: <InputAdornment position="start">$</InputAdornment>,
            inputProps: { style: { textAlign: 'right' } },
            name,
            ref,
          }}
          {...rest}
        />
      )}
    />
  );
};
