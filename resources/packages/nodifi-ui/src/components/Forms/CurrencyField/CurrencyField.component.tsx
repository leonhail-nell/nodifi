import { CurrencyFieldProps } from '@/components';
import { MAX_CURRENCY_VALUE, MIN_CURRENCY_VALUE } from '@/constants';
import { isNumber, removeNonNumeric } from '@/utils';
import { InputAdornment, TextField } from '@mui/material';
import { useCallback } from 'react';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatValues, NumericFormat } from 'react-number-format';

export const CurrencyField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  maxValue = MAX_CURRENCY_VALUE,
  minValue = MIN_CURRENCY_VALUE,
  control,
  name,
  shouldUnregister,
  onChange,
  onBlur,
  decimalScale = 0,
  placeholder = '0',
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
      shouldUnregister={shouldUnregister}
      render={({ field: { ref, onChange: setFormState, onBlur: formBlur, ...restField } }) => (
        <NumericFormat
          customInput={TextField}
          placeholder={placeholder}
          decimalScale={decimalScale}
          thousandSeparator={thousandSeparator}
          allowNegative={allowNegative}
          isAllowed={isAllowed}
          onBlur={(e) => {
            onBlur?.(e);
            formBlur();
          }}
          onChange={(e) => {
            onChange?.(removeNonNumeric(e.target.value));
            setFormState(removeNonNumeric(e.target.value));
          }}
          {...restField}
          inputRef={ref}
          slotProps={{
            htmlInput: {
              style: { textAlign: 'right' },
            },
            input: {
              name,
              startAdornment: <InputAdornment position="start">$</InputAdornment>,
            },
          }}
          {...rest}
        />
      )}
    />
  );
};
