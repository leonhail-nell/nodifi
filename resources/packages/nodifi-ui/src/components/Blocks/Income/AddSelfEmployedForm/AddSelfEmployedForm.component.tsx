import {
  AddSelfEmployedFormBaseSalaryDetails,
  AddSelfEmployedFormBusinessDetails,
  DatePickerField,
  FieldWrapper,
  LayoutGrid,
} from '@/components';
import { DateFormat, SelfEmployedEmploymentJobStatusOptions } from '@/constants';
import { IndividualIncomeDetailsFormSchemaType, IndividualIncomeOverviewFormSchemaType } from '@/schemas';
import { NodifiEnumValuesIncomeSituation, TypeOfNodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

type AddSelfEmployedFormProps = {
  situation: TypeOfNodifiEnumValuesIncomeSituation;
};

export const AddSelfEmployedForm = ({ situation }: AddSelfEmployedFormProps) => {
  const {
    formState: { errors },
    control,
  } = useFormContext<IndividualIncomeOverviewFormSchemaType & IndividualIncomeDetailsFormSchemaType>();

  return (
    <Stack spacing={2}>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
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

        {situation === NodifiEnumValuesIncomeSituation.Previous && (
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

      <AddSelfEmployedFormBusinessDetails situation={situation} />

      {situation !== NodifiEnumValuesIncomeSituation.Previous && <AddSelfEmployedFormBaseSalaryDetails />}
    </Stack>
  );
};
