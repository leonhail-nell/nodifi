import { TextField, TextFieldProps } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { Control, Controller, FieldPath, FieldValues } from 'react-hook-form';
import { NumberFormatBase, NumberFormatBaseProps } from 'react-number-format';
import { removeNonNumeric } from '../../utils';

interface MaskedPhoneFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<NumberFormatBaseProps<TextFieldProps>, 'onChange'> {
  name: TName;
  control: Control<TFieldValues>;
  onChange?: (value: string) => void;
}

export const MaskedPhoneField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  onChange,
  ...rest
}: MaskedPhoneFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { ref, onChange: setFormState, ...field } }) => (
        <NumberFormatBase
          customInput={TextField}
          format={formatPhoneWithPattern}
          inputRef={ref}
          onChange={(e) => {
            onChange?.(removeNonNumeric(e.target.value));
            setFormState(removeNonNumeric(e.target.value));
          }}
          slotProps={{
            htmlInput: {
              inputMode: 'tel',
            },
          }}
          {...field}
          {...rest}
        />
      )}
    />
  );
};
