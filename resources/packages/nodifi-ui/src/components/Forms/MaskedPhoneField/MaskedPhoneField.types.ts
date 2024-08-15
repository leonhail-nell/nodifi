import { TextFieldProps } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatBaseProps } from 'react-number-format';

export interface MaskedPhoneFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<NumberFormatBaseProps<TextFieldProps>, 'onChange'> {
  name: TName;
  control: Control<TFieldValues>;
  onChange?: (value: string) => void;
}
