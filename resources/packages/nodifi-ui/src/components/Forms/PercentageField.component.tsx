import { InputAdornment, TextField, TextFieldProps } from '@mui/material';
import { removeNonNumeric } from '@nodifi/utils';
import { useCallback } from 'react';
import { Control, Controller, ControllerProps, FieldPath, FieldValues, RegisterOptions } from 'react-hook-form';
import { NumberFormatValues, NumericFormat, NumericFormatProps } from 'react-number-format';
import { isNumber } from '../../utils';

interface PercentageFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<NumericFormatProps<TextFieldProps>, 'onChange'> {
  maxValue?: number;
  name: TName;
  control: Control<TFieldValues>;
  onChange?: (value: string) => void;
  shouldUnregister?: ControllerProps['shouldUnregister'];
  rules?: Omit<RegisterOptions<TFieldValues, TName>, 'valueAsNumber' | 'valueAsDate' | 'setValueAs' | 'disabled'>;
}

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
          slotProps={{
            htmlInput: { style: { textAlign: 'right' }, inputMode: decimalScale ? 'decimal' : 'numeric' },
            input: {
              ref,
              endAdornment: <InputAdornment position="end">%</InputAdornment>,
            },
          }}
          {...rest}
        />
      )}
    />
  );
};
