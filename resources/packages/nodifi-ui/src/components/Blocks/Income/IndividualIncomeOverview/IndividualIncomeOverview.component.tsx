import { DatePickerField, FieldWrapper, LayoutGrid, ToggleButtonField } from '@/components';
import { DateFormat, EmploymentJobStatusOptions } from '@/constants';
import { IndividualIncomeOverviewFormSchemaType } from '@/schemas';
import { NodifiEnumKindsIncome } from '@/types/enums';
import { itemExists } from '@/utils';
import { Autocomplete, TextField, ToggleButton } from '@mui/material';
import { differenceInMonths } from 'date-fns';
import { Controller, useFormContext } from 'react-hook-form';

type IndividualIncomeOverviewProps = {
  kind: string;
};

export const IndividualIncomeOverview = ({ kind }: IndividualIncomeOverviewProps) => {
  const {
    formState: { errors },
    register,
    control,
    watch,
  } = useFormContext<IndividualIncomeOverviewFormSchemaType>();

  const startDate = watch('individualIncome.startDate');

  const isStartDateWithin6Months = startDate && differenceInMonths(new Date(), startDate) <= 6;

  return (
    <>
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

        {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && isStartDateWithin6Months && (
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
      </LayoutGrid>

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment, NodifiEnumKindsIncome.SelfEmployed], kind) && (
        <>
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            {itemExists([NodifiEnumKindsIncome.PAYGEmployment, NodifiEnumKindsIncome.SelfEmployed], kind) && (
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
            )}

            {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && (
              <FieldWrapper
                fieldId={'jobTitle'}
                label={'Job Title'}
                error={!!errors.individualIncome?.jobTitle}
                errorMessage={errors.individualIncome?.jobTitle?.message}
                renderField={(error) => (
                  <TextField id={'jobTitle'} {...register('individualIncome.jobTitle')} error={error} />
                )}
              />
            )}
          </LayoutGrid>
        </>
      )}
    </>
  );
};
