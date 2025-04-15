import { Autocomplete, TextField, ToggleButton } from '@mui/material';
import { NodifiEnumKindsIncome } from '@nodifi/types';
import { differenceInMonths } from 'date-fns';
import { Control, Controller, UseFormRegister, useFormState, useWatch } from 'react-hook-form';
import { DateFormat, EmploymentJobStatusOptions, IncomeSituationOptions } from '../../../constants';
import { EditIncomeFormSchemaType } from '../../../schemas';
import { itemExists } from '../../../utils';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

type IndividualIncomeOverviewProps = {
  kind: string;
  control: Control<EditIncomeFormSchemaType>;
  register: UseFormRegister<EditIncomeFormSchemaType>;
};

export const IndividualIncomeOverview = ({ kind, control, register }: IndividualIncomeOverviewProps) => {
  const { errors } = useFormState({ control });
  const startDate = useWatch({ control, name: 'individualIncome.startDate' });
  const isStartDateWithin6Months = startDate && differenceInMonths(new Date(), startDate) <= 6;

  return (
    <>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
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
