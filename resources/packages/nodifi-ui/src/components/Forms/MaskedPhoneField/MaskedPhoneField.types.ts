import { TextFieldProps } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatBaseProps } from 'react-number-format';

export interface MaskedPhoneFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends NumberFormatBaseProps<TextFieldProps> {
  name: TName;
  control: Control<TFieldValues>;
}

export const AustraliaPhonePatterns = {
  mobileDefault: '#### ### ###', // 04XX XXX XXX
  landlineDefault: '## #### ####', // 0X XXXX XXXX
  mobileCountryCode: '+##### ### ###', // +614XX XXX XXX
  landlineCountryCode: '+### #### ####', // +61X XXXX XXXX
  noFormatting: '###############', // +614XXXXXXXX
};
