import { TextFieldProps } from '@mui/material';
import { ReactNode } from 'react';
import { Control, ControllerProps, FieldPath, FieldValues, RegisterOptions } from 'react-hook-form';
import { NumericFormatProps } from 'react-number-format';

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
