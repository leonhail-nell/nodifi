import { TextFieldProps } from '@mui/material';
import { Control, FieldPath, FieldValues, RegisterOptions } from 'react-hook-form';
import { NumericFormatProps } from 'react-number-format';

export interface MaskedNumberFieldProps<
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
