import { TextFieldProps } from '@mui/material';
import { Control, ControllerProps, FieldPath, FieldValues, RegisterOptions } from 'react-hook-form';
import { NumericFormatProps } from 'react-number-format';

export interface PercentageFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends NumericFormatProps<TextFieldProps> {
  maxValue?: number;
  name: TName;
  control: Control<TFieldValues>;
  shouldUnregister?: ControllerProps['shouldUnregister'];
  rules?: Omit<RegisterOptions<TFieldValues, TName>, 'valueAsNumber' | 'valueAsDate' | 'setValueAs' | 'disabled'>;
}
