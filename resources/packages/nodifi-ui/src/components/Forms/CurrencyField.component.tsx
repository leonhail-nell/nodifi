import { InputAdornment, TextField, TextFieldProps } from '@mui/material';
import { removeNonNumeric } from '@nodifi/utils';
import { ReactNode, useCallback } from 'react';
import { Control, Controller, ControllerProps, FieldPath, FieldValues, RegisterOptions } from 'react-hook-form';
import { NumberFormatValues, NumericFormat, NumericFormatProps } from 'react-number-format';
import { MAX_CURRENCY_VALUE, MIN_CURRENCY_VALUE } from '../../constants';
import { isNumber } from '../../utils';

export interface CurrencyFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<NumericFormatProps<TextFieldProps>, 'onChange'> {
  maxValue?: number;
  minValue?: number;
  allowNegative?: boolean;
  name: TName;
  endAdornment?: ReactNode;
  onChange?: (value: string) => void;
  control: Control<TFieldValues>;
  shouldUnregister?: ControllerProps['shouldUnregister'];
  rules?: Omit<RegisterOptions<TFieldValues, TName>, 'valueAsNumber' | 'valueAsDate' | 'setValueAs' | 'disabled'>;
}

export interface CurrencyOptions {
  min?: number;
  max?: number;
  precision?: number;
  thousandSeparator?: string;
}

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
  endAdornment,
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
              inputMode: decimalScale > 0 ? 'decimal' : 'numeric',
            },
            input: {
              name,
              endAdornment,
              startAdornment: <InputAdornment position="start">$</InputAdornment>,
            },
          }}
          {...rest}
        />
      )}
    />
  );
};
