import { isNumber } from '@/utils';
import Add from '@mui/icons-material/Add';
import Remove from '@mui/icons-material/Remove';
import { IconButton, TextField } from '@mui/material';
import { useCallback } from 'react';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatValues, NumericFormat } from 'react-number-format';
import { IncrementorFieldProps } from './IncrementorField.types';

export const IncrementorField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  maxValue = 5,
  minValue = 0,
  control,
  name,
  ...rest
}: IncrementorFieldProps<TFieldValues, TName>) => {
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
      control={control}
      name={name}
      render={({ field: { ref, value, onChange, ...field } }) => (
        <NumericFormat
          customInput={TextField}
          isAllowed={isAllowed}
          value={value}
          onValueChange={(values) => {
            onChange(values.floatValue !== undefined ? values.floatValue.toString() : '');
          }}
          {...field}
          inputProps={{ style: { textAlign: 'left' } }}
          InputProps={{
            startAdornment: (
              <IconButton
                aria-label="Decrement"
                sx={{ p: 0, marginRight: 1 }}
                onClick={() => {
                  const numericValue = parseInt(value ?? '0');
                  if (numericValue > minValue) {
                    onChange((numericValue - 1).toString());
                  }
                }}
              >
                <Remove />
              </IconButton>
            ),
            endAdornment: (
              <IconButton
                aria-label="Increment"
                sx={{ p: 0 }}
                onClick={() => {
                  const numericValue = parseInt(value ?? '0');
                  if (numericValue < maxValue) {
                    onChange((numericValue + 1).toString());
                  }
                }}
              >
                <Add />
              </IconButton>
            ),
            ref,
          }}
          {...rest}
        />
      )}
    />
  );
};
