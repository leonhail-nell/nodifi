import { Autocomplete, Stack, TextField } from '@mui/material';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat, IncomeSituationOptions, SelfEmployedEmploymentJobStatusOptions } from '../../../constants';
import { EditIncomeFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AddSelfEmployedFormBaseSalaryDetails } from './AddSelfEmployedFormBaseSalaryDetails.component';
import { AddSelfEmployedFormBusinessDetails } from './AddSelfEmployedFormBusinessDetails.component';

export const AddSelfEmployedForm = () => {
  const {
    formState: { errors },
    control,
    setValue,
    watch,
  } = useFormContext<EditIncomeFormSchemaType>();
  const incomeSituation = watch('situation');

  return (
    <Stack spacing={2}>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        f
        <FieldWrapper
          fieldId={'situation'}
          label={'Income Situation'}
          error={!!errors.situation}
          errorMessage={errors.situation?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'situation'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    if (data?.value !== NodifiEnumValuesIncomeSituation.Previous) {
                      setValue('individualIncome.endDate', null);
                    }

                    if (data?.value !== NodifiEnumValuesIncomeSituation.Current) {
                      setValue('individualIncomeBusinessDetails.gstRegistered', null);
                    }

                    onChange(data?.value ?? null);
                  }}
                  value={IncomeSituationOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={IncomeSituationOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
        <FieldWrapper
          fieldId={'startDate'}
          label={'Start Date'}
          error={!!errors.individualIncome?.startDate}
          errorMessage={errors.individualIncome?.startDate?.message}
          renderField={(error) => (
            <DatePickerField
              id="startDate"
              control={control}
              name="individualIncome.startDate"
              disableFuture
              format={DateFormat.DAY_MONTH_YEAR}
              error={error}
            />
          )}
        />
        {incomeSituation === NodifiEnumValuesIncomeSituation.Previous && (
          <FieldWrapper
            fieldId={'endDate'}
            label={'End Date'}
            error={!!errors.individualIncome?.endDate}
            errorMessage={errors.individualIncome?.endDate?.message}
            renderField={(error) => (
              <DatePickerField
                id="endDate"
                control={control}
                name="individualIncome.endDate"
                disableFuture
                format={DateFormat.DAY_MONTH_YEAR}
                error={error}
              />
            )}
          />
        )}
      </LayoutGrid>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          fieldId={'employmentStatus'}
          label={'Employment Status'}
          error={!!errors.individualIncome?.employmentStatus}
          errorMessage={errors.individualIncome?.employmentStatus?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'individualIncome.employmentStatus'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'employmentStatus'}
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={SelfEmployedEmploymentJobStatusOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={SelfEmployedEmploymentJobStatusOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </LayoutGrid>

      <AddSelfEmployedFormBusinessDetails situation={incomeSituation} />

      {incomeSituation !== NodifiEnumValuesIncomeSituation.Previous && <AddSelfEmployedFormBaseSalaryDetails />}
    </Stack>
  );
};
