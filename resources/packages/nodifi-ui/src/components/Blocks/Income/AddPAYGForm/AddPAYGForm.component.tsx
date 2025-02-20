import {
  AddPAYGFormAdditionalPackageElements,
  AddPAYGFormBaseSalaryDetails,
  AddPAYGFormEmployerDetails,
  DatePickerField,
  FieldWrapper,
  LayoutGrid,
  ToggleButtonField,
} from '@/components';
import { DateFormat, EmploymentJobStatusOptions } from '@/constants';
import { IndividualIncomeDetailsFormSchemaType, IndividualIncomeOverviewFormSchemaType } from '@/schemas';
import { NodifiEnumValuesIncomeSituation, TypeOfNodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Autocomplete, Stack, TextField, ToggleButton } from '@mui/material';
import { differenceInMonths } from 'date-fns';
import { Controller, useFormContext } from 'react-hook-form';

type AddPAYGFormProps = {
  situation: TypeOfNodifiEnumValuesIncomeSituation;
};

export const AddPAYGForm = ({ situation }: AddPAYGFormProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
  } = useFormContext<IndividualIncomeOverviewFormSchemaType & IndividualIncomeDetailsFormSchemaType>();

  const startDate = watch('individualIncome.startDate');

  const isStartDateWithin6Months = startDate && differenceInMonths(new Date(), startDate) <= 6;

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

        {situation !== NodifiEnumValuesIncomeSituation.Previous && isStartDateWithin6Months && (
          <FieldWrapper
            fieldId={'onProbation'}
            label={'On Probation'}
            error={!!errors.individualIncome?.onProbation}
            errorMessage={errors.individualIncome?.onProbation?.message}
            renderField={() => (
              <ToggleButtonField
                id={'onProbation'}
                name={'individualIncome.onProbation'}
                control={control}
                shouldUnregister
                exclusive
                clearable
              >
                <ToggleButton value={true}>Yes</ToggleButton>
                <ToggleButton value={false}>No</ToggleButton>
              </ToggleButtonField>
            )}
          />
        )}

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
                  value={EmploymentJobStatusOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={EmploymentJobStatusOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'jobTitle'}
          label={'Job Title'}
          error={!!errors.individualIncome?.jobTitle}
          errorMessage={errors.individualIncome?.jobTitle?.message}
          renderField={(error) => (
            <TextField id={'jobTitle'} {...register('individualIncome.jobTitle')} error={error} />
          )}
        />
      </LayoutGrid>

      <AddPAYGFormEmployerDetails situation={situation} />

      {situation !== NodifiEnumValuesIncomeSituation.Previous && <AddPAYGFormBaseSalaryDetails />}

      {situation !== NodifiEnumValuesIncomeSituation.Previous && <AddPAYGFormAdditionalPackageElements />}
    </Stack>
  );
};
