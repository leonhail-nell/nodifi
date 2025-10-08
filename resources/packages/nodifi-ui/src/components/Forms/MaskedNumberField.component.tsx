import { InputAdornment, TextField, TextFieldProps } from '@mui/material';
import { removeNonNumeric } from '@nodifi/utils';
import { useCallback } from 'react';
import { Control, Controller, FieldPath, FieldValues, RegisterOptions } from 'react-hook-form';
import { NumberFormatValues, NumericFormat, NumericFormatProps } from 'react-number-format';
import { isNumber } from '../../utils';

interface MaskedNumberFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends NumericFormatProps<TextFieldProps> {
  leftAligned?: boolean;
  maxValue?: number;
  minValue?: number;
  maxAllowedLength?: number;
  name: TName;
  control: Control<TFieldValues>;
  rules?: Omit<RegisterOptions<TFieldValues, TName>, 'valueAsNumber' | 'valueAsDate' | 'setValueAs' | 'disabled'>;
}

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
          slotProps={{
            htmlInput: {
              style: { textAlign: leftAligned ? 'left' : 'right' },
              inputMode: decimalScale > 0 ? 'decimal' : 'numeric',
            },
            input: {
              ref,
              ...(suffix && { endAdornment: <InputAdornment position={'end'}>{suffix}</InputAdornment> }),
            },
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
