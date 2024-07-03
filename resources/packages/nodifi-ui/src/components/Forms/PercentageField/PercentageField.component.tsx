import { PercentageFieldProps } from '@/components';
import { isNumber, removeNonNumeric } from '@/utils';
import { InputAdornment, TextField } from '@mui/material';
import { useCallback } from 'react';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatValues, NumericFormat } from 'react-number-format';

export const PercentageField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  shouldUnregister,
  onChange,
  maxValue = 100,
  decimalScale = 2,
  placeholder = '0.00',
  ...rest
}: PercentageFieldProps<TFieldValues, TName>) => {
  const isAllowed = useCallback(
    (values: NumberFormatValues) => {
      const { floatValue } = values;

      if (isNumber(maxValue) && typeof floatValue === 'number') {
        return floatValue <= maxValue;
      }

      return true;
    },
    [maxValue]
  );

  return (
    <Controller
      name={name}
      control={control}
      shouldUnregister={shouldUnregister}
      render={({ field: { ref, onChange: setFormState, ...restField } }) => (
        <NumericFormat
          customInput={TextField}
          placeholder={placeholder}
          decimalScale={decimalScale}
          allowNegative={false}
          isAllowed={isAllowed}
          onChange={(e) => {
            onChange?.(removeNonNumeric(e.target.value));
            setFormState(e.target.value);
          }}
          {...restField}
          InputProps={{
            endAdornment: <InputAdornment position="end">%</InputAdornment>,
            inputProps: { style: { textAlign: 'right' } },
            ref,
          }}
          {...rest}
        />
      )}
    />
  );
};
