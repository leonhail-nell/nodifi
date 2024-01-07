import { TextFieldProps } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { NumericFormatProps } from 'react-number-format';

export interface ToggleButtonFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends NumericFormatProps<TextFieldProps> {
  name: TName;
  control: Control<TFieldValues>;
}
