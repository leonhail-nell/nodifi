import { Autocomplete, Box, Stack, TextField, Typography } from '@mui/material';
import { EnumsApplicationsNoIncomeReason, NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat, IncomeSituationOptions } from '../../../constants';
import { EditIncomeFormSchemaType } from '../../../schemas';
import { itemExists } from '../../../utils';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

type AddEmploymentFormProps = {
  kind: string;
};

export const AddEmploymentForm = ({ kind }: AddEmploymentFormProps) => {
  const {
    formState: { errors },
    control,
    register,
    setValue,
  } = useFormContext<EditIncomeFormSchemaType>();

  return (
    <Stack spacing={2}>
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
                    if (data?.value !== NodifiEnumValuesIncomeSituation.Previous) {
                      setValue('individualIncome.endDate', null);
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
      </LayoutGrid>

      {itemExists(
        [
          NodifiEnumKindsIncome.NoIncome,
          NodifiEnumKindsIncome.OtherInvestment,
          NodifiEnumKindsIncome.IncomeProtectionPayment,
          NodifiEnumKindsIncome.OtherIncome,
          NodifiEnumKindsIncome.WorkersCompensation,
          NodifiEnumKindsIncome.OtherBenefits,
        ],
        kind
      ) && (
        <Stack spacing={2}>
          <Typography variant={'h4'}>Details</Typography>

          <Box>
            {itemExists([NodifiEnumKindsIncome.NoIncome], kind) && (
              <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
                <FieldWrapper
                  fieldId={'noIncomeReason'}
                  label={'No Income Reason'}
                  error={!!errors.individualIncomeDetails?.noIncomeReason}
                  errorMessage={errors.individualIncomeDetails?.noIncomeReason?.message}
                  renderField={(error) => (
                    <Controller
                      control={control}
                      name={'individualIncomeDetails.noIncomeReason'}
                      render={({ field: { ref, onChange, value, ...field } }) => (
                        <Autocomplete
                          id={'noIncomeReason'}
                          onChange={(_, data) => {
                            onChange(data ?? null);
                          }}
                          value={value ?? null}
                          isOptionEqualToValue={(option, value) => option === value}
                          options={Object.values(EnumsApplicationsNoIncomeReason)}
                          renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                        />
                      )}
                    />
                  )}
                />
              </LayoutGrid>
            )}

            <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12 }}>
              {itemExists(
                [
                  NodifiEnumKindsIncome.OtherInvestment,
                  NodifiEnumKindsIncome.NoIncome,
                  NodifiEnumKindsIncome.IncomeProtectionPayment,
                  NodifiEnumKindsIncome.OtherIncome,
                  NodifiEnumKindsIncome.WorkersCompensation,
                ],
                kind
              ) && (
                <FieldWrapper
                  fieldId={'additionalComments'}
                  label={'Additional Comments'}
                  error={!!errors.individualIncomeDetails?.additionalComments}
                  errorMessage={errors.individualIncomeDetails?.additionalComments?.message}
                  renderField={(error) => (
                    <TextField
                      id={'additionalComments'}
                      {...register('individualIncomeDetails.additionalComments')}
                      rows={4}
                      multiline
                      error={error}
                    />
                  )}
                />
              )}

              {itemExists([NodifiEnumKindsIncome.OtherBenefits], kind) && (
                <FieldWrapper
                  fieldId={'otherBenefitDescription'}
                  label={'Other Benefit Description'}
                  error={!!errors.individualIncomeDetails?.otherBenefitDescription}
                  errorMessage={errors.individualIncomeDetails?.otherBenefitDescription?.message}
                  renderField={(error) => (
                    <TextField
                      id={'otherBenefitDescription'}
                      {...register('individualIncomeDetails.otherBenefitDescription')}
                      rows={4}
                      multiline
                      error={error}
                    />
                  )}
                />
              )}
            </LayoutGrid>
          </Box>
        </Stack>
      )}

      {itemExists([NodifiEnumKindsIncome.RentalIncome], kind) && (
        <Stack spacing={2}>
          <Typography variant={'h4'}>Property Address</Typography>

          <LayoutGrid container breakPoints={{ xs: 12 }}>
            <AddressField name={'propertyAddress'} fieldId={'address'} label={'Address'} />
          </LayoutGrid>
        </Stack>
      )}
    </Stack>
  );
};
