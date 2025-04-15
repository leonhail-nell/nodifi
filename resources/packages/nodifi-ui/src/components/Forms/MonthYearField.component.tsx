import { DesktopDatePicker } from '@mui/x-date-pickers';
import { DesktopOnlyPickerProps } from '@mui/x-date-pickers/internals';
import { setDate } from 'date-fns';
import { ComponentPropsWithoutRef } from 'react';
import { Control, Controller, FieldPath, FieldValues } from 'react-hook-form';
import { DateFormat } from '../../constants';

interface MonthYearFieldProps<
  TDate,
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends ComponentPropsWithoutRef<typeof DesktopDatePicker>,
    DesktopOnlyPickerProps<TDate> {
  name: TName;
  control: Control<TFieldValues>;
  error?: boolean;
  id?: string;
  isCard?: boolean;
}

export const MonthYearField = <
  TDate,
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  id,
  control,
  name,
  error = false,
  isCard = false,
  ...rest
}: MonthYearFieldProps<TDate, TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      disabled={rest.disabled}
      render={({ field: { value, onBlur, ...field } }) => (
        <DesktopDatePicker
          format={isCard ? DateFormat.MONTH_YEAR_FOR_CARD : DateFormat.MONTH_YEAR}
          views={['year', 'month']}
          value={value ? setDate(new Date(value), new Date().getDate()) : null}
          slotProps={{ textField: { error, id, onBlur } }}
          {...rest}
          {...field}
        />
      )}
    />
  );
};
