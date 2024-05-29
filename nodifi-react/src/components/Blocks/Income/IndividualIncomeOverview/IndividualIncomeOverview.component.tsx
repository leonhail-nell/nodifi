import { FieldWrapper, LayoutGrid, ToggleButtonField } from '@/components';
import { DateFormat, EmploymentJobStatusOptions } from '@/constants';
import { IndividualIncomeOverviewFormSchemaType } from '@/schemas/IndividualIncomeOverviewForm.schema';
import {
  NodifiEnumKindsIncome,
  NodifiEnumValuesIncomeSituation,
  TypeOfNodifiEnumValuesIncomeSituation,
} from '@/types/enums';
import { itemExists } from '@/utils';
import { Autocomplete, TextField, ToggleButton } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { differenceInMonths } from 'date-fns';
import { Controller, useFormContext } from 'react-hook-form';

type IndividualIncomeOverviewProps = {
  kind: string;
  situation: Extract<TypeOfNodifiEnumValuesIncomeSituation, 'Current' | 'Previous'>;
};

export const IndividualIncomeOverview = ({ kind, situation }: IndividualIncomeOverviewProps) => {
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
          renderField={() => (
            <Controller
              control={control}
              name="individualIncome.startDate"
              render={({ field }) => (
                <DesktopDatePicker
                  {...field}
                  disableFuture
                  format={DateFormat.DAY_MONTH_YEAR}
                  slotProps={{ textField: { error: !!errors.individualIncome?.startDate, id: 'startDate' } }}
                />
              )}
            />
          )}
        />

        {situation === NodifiEnumValuesIncomeSituation.Previous && (
          <FieldWrapper
            fieldId={'endDate'}
            label={'End Date'}
            error={!!errors.individualIncome?.endDate}
            errorMessage={errors.individualIncome?.endDate?.message}
            renderField={() => (
              <Controller
                control={control}
                name="individualIncome.endDate"
                render={({ field }) => (
                  <DesktopDatePicker
                    {...field}
                    format={DateFormat.DAY_MONTH_YEAR}
                    slotProps={{ textField: { error: !!errors.individualIncome?.endDate, id: 'endDate' } }}
                  />
                )}
              />
            )}
          />
        )}

        {situation === NodifiEnumValuesIncomeSituation.Current &&
          itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) &&
          isStartDateWithin6Months && (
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
  );
};
