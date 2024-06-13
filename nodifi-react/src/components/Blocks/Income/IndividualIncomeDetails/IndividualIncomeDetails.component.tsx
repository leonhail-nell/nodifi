import { CurrencyField, FieldWrapper, LayoutGrid } from '@/components';
import { IndividualIncomeDetailsFormSchemaType } from '@/schemas';
import {
  EnumsApplicationsNoIncomeReason,
  NodifiEnumKindsIncome,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesIncomeSituation,
  TypeOfNodifiEnumValuesIncomeSituation,
} from '@/types/enums';
import { itemDoesNotExist, itemExists } from '@/utils';
import { Autocomplete, Box, Stack, TextField, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

type IndividualIncomeDetailsProps = {
  kind: string;
  situation: Extract<TypeOfNodifiEnumValuesIncomeSituation, 'Current' | 'Previous'>;
};

export const IndividualIncomeDetails = ({ kind, situation }: IndividualIncomeDetailsProps) => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<IndividualIncomeDetailsFormSchemaType>();

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Details</Typography>

      <Box>
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
          {situation === NodifiEnumValuesIncomeSituation.Current &&
            itemDoesNotExist(
              [
                NodifiEnumKindsIncome.CompanyDirector,
                NodifiEnumKindsIncome.NoIncome,
                NodifiEnumKindsIncome.SelfEmployed,
                NodifiEnumKindsIncome.BusinessIncome,
              ],
              kind
            ) && (
              <FieldWrapper
                fieldId={'incomeAmount'}
                label={'Income Amount'}
                error={!!errors.individualIncomeDetails?.incomeAmount}
                errorMessage={errors.individualIncomeDetails?.incomeAmount?.message}
                renderField={() => (
                  <CurrencyField id={'incomeAmount'} control={control} name={'individualIncomeDetails.incomeAmount'} />
                )}
              />
            )}

          {situation === NodifiEnumValuesIncomeSituation.Current &&
            itemDoesNotExist(
              [
                NodifiEnumKindsIncome.CompanyDirector,
                NodifiEnumKindsIncome.NoIncome,
                NodifiEnumKindsIncome.SelfEmployed,
                NodifiEnumKindsIncome.BusinessIncome,
              ],
              kind
            ) && (
              <FieldWrapper
                fieldId={'incomePeriod'}
                label={'Income Period'}
                error={!!errors.individualIncomeDetails?.incomePeriod}
                errorMessage={errors.individualIncomeDetails?.incomePeriod?.message}
                renderField={(error) => (
                  <Controller
                    shouldUnregister
                    control={control}
                    name={'individualIncomeDetails.incomePeriod'}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={'incomePeriod'}
                        onChange={(_, data) => {
                          onChange(data ?? null);
                        }}
                        value={value ?? null}
                        isOptionEqualToValue={(option, value) => option === value}
                        options={Object.values(NodifiEnumValuesFrequency)}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            )}

          {itemExists([NodifiEnumKindsIncome.NoIncome], kind) && (
            <FieldWrapper
              fieldId={'noIncomeReason'}
              label={'No Income Reason'}
              error={!!errors.individualIncomeDetails?.noIncomeReason}
              errorMessage={errors.individualIncomeDetails?.noIncomeReason?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'individualIncomeDetails.noIncomeReason'}
                  shouldUnregister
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
          )}
        </LayoutGrid>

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
                  {...register('individualIncomeDetails.additionalComments', { shouldUnregister: true })}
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
                  {...register('individualIncomeDetails.otherBenefitDescription', { shouldUnregister: true })}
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
  );
};
