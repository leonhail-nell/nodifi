import { TextFieldProps } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { PatternFormatProps } from 'react-number-format';

export interface MaskedFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends PatternFormatProps<TextFieldProps> {
  name: TName;
  control: Control<TFieldValues>;
}
