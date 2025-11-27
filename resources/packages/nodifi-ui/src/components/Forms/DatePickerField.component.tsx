import { TextFieldProps } from '@mui/material';
import { DesktopDatePicker, DesktopDatePickerProps } from '@mui/x-date-pickers';
import { Control, Controller, FieldPath, FieldValues } from 'react-hook-form';

interface DatePickerFieldProps<
  TDate,
  TFieldValues extends FieldValues,
  TName extends FieldPath<TFieldValues>,
> extends DesktopDatePickerProps<TDate> {
  name: TName;
  control: Control<TFieldValues>;
  shouldUnregister?: boolean;
  textFieldProps?: TextFieldProps;
  id?: TextFieldProps['id'];
  error?: TextFieldProps['error'];
}

export const DatePickerField = <
  TDate,
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  shouldUnregister,
  textFieldProps,
  id,
  error,
  ...rest
}: DatePickerFieldProps<TDate, TFieldValues, TName>) => {
  return (
    <Controller
      name={name}
      control={control}
      shouldUnregister={shouldUnregister}
      render={({ field: { value, onBlur, ref, ...field } }) => (
        <DesktopDatePicker
          {...rest}
          {...field}
          inputRef={ref}
          value={value ?? null}
          slotProps={{
            textField: {
              id,
              error,
              ...textFieldProps,
              onBlur: (e) => {
                textFieldProps?.onBlur?.(e);
                onBlur();
              },
            },
          }}
        />
      )}
    />
  );
};
