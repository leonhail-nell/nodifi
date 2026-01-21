import { Stack, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { format } from 'date-fns';
import { Control, Controller, FieldValues, Path, useWatch } from 'react-hook-form';
import { DateFormat } from '../../../constants';
import { DateRangeFilterFieldConfig } from '../../../types';

interface FilterDateRangeProps<TFieldValues extends FieldValues = FieldValues> {
  field: DateRangeFilterFieldConfig<Path<TFieldValues>>;
  control: Control<TFieldValues>;
}

export const FilterDateRange = <TFieldValues extends FieldValues = FieldValues>({
  field,
  control,
}: FilterDateRangeProps<TFieldValues>) => {
  const dateFrom = useWatch({ control, name: field.fromId });
  const dateTo = useWatch({ control, name: field.toId });

  return (
    <Stack spacing={0.5}>
      <Typography variant="body2" color="text.secondary">
        {field.label}
      </Typography>

      <Stack direction="row" spacing={1} alignItems="center">
        <Controller
          name={field.fromId}
          control={control}
          render={({ field: { value, onChange, onBlur } }) => (
            <DesktopDatePicker
              value={value ? new Date(value) : null}
              onChange={(date) => {
                onChange(date ? format(date, 'yyyy-MM-dd') : '');
              }}
              onClose={onBlur}
              format={DateFormat.DAY_MONTH_YEAR}
              maxDate={dateTo ? new Date(dateTo) : field.maxDate || new Date()}
              slotProps={{
                textField: {
                  sx: { flex: 1 },
                },
              }}
            />
          )}
        />

        <Typography variant="body1" color="text.secondary">
          -
        </Typography>

        <Controller
          name={field.toId}
          control={control}
          render={({ field: { value, onChange, onBlur } }) => (
            <DesktopDatePicker
              value={value ? new Date(value) : null}
              onChange={(date) => {
                onChange(date ? format(date, 'yyyy-MM-dd') : '');
              }}
              onClose={onBlur}
              format={DateFormat.DAY_MONTH_YEAR}
              minDate={dateFrom ? new Date(dateFrom) : undefined}
              maxDate={field.maxDate || new Date()}
              slotProps={{
                textField: {
                  sx: { flex: 1 },
                },
              }}
            />
          )}
        />
      </Stack>
    </Stack>
  );
};
