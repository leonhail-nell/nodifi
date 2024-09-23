import { isNumber, removeNonNumeric } from '@/utils';
import { InputAdornment, TextField } from '@mui/material';
import { useCallback } from 'react';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatValues, NumericFormat } from 'react-number-format';
import { MaskedNumberFieldProps } from './MaskedNumberField.types';

export const MaskedNumberField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  maxValue,
  minValue,
  control,
  maxAllowedLength,
  name,
  suffix,
  decimalScale = 0,
  thousandSeparator = ',',
  allowNegative = false,
  allowLeadingZeros = false,
  leftAligned = false,
  ...rest
}: MaskedNumberFieldProps<TFieldValues, TName>) => {
  const isAllowed = useCallback(
    (values: NumberFormatValues) => {
      const { floatValue, value } = values;
      const result = [];

      if (isNumber(maxValue) && typeof floatValue === 'number') {
        result.push(floatValue <= maxValue);
      }

      if (isNumber(minValue) && typeof floatValue === 'number') {
        result.push(floatValue >= minValue);
      }

      if (isNumber(maxAllowedLength) && typeof floatValue === 'number') {
        result.push(value.length <= maxAllowedLength);
      }

      return result.every(Boolean);
    },
    [maxValue, minValue, maxAllowedLength]
  );

  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { ref, onChange, ...field } }) => (
        <NumericFormat
          customInput={TextField}
          decimalScale={decimalScale}
          thousandSeparator={thousandSeparator}
          allowNegative={allowNegative}
          isAllowed={isAllowed}
          allowLeadingZeros={allowLeadingZeros}
          {...field}
          inputProps={{ style: { textAlign: leftAligned ? 'left' : 'right' } }}
          InputProps={{
            ...(suffix && { endAdornment: <InputAdornment position={'end'}>{suffix}</InputAdornment> }),
            inputRef: ref,
          }}
          onChange={(e) => {
            onChange(removeNonNumeric(e.target.value));
          }}
          {...rest}
        />
      )}
    />
  );
};
