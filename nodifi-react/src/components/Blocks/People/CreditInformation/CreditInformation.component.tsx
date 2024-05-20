import { FieldWrapper, LayoutGrid, MaskedNumberField, ToggleButtonField } from '@/components';
import {
  BankruptcyPart9Options,
  BankruptcyStatusOptions,
  CreditDefaultOptions,
  DateFormat,
  MinMaxCreditScoreValues,
} from '@/constants';
import { CreditInformationSchemaType } from '@/schemas';
import { EnumsApplicationsBankruptcyClaimed } from '@/types/enums';
import { Box, Stack, ToggleButton, Typography } from '@mui/material';
import Grid2 from '@mui/material/Unstable_Grid2/Grid2';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export type CreditInformation = {
  creditInformation: CreditInformationSchemaType;
};

export const CreditInformation = () => {
  const {
    formState: { errors },
    control,
    watch,
    setValue,
  } = useFormContext<{ creditInformation: CreditInformationSchemaType }>();

  const bankruptcyClaimed = watch('creditInformation.bankruptcyClaimed');
  const bankruptcyDeclaredDate = watch('creditInformation.bankruptcyDeclaredDate');

  const showBankruptcyFields = useMemo(
    () =>
      bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Current ||
      bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Discharged,
    [bankruptcyClaimed]
  );

  const handleChangeBankruptcyClaimed = useCallback(() => {
    if (bankruptcyClaimed === null || bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Never) {
      setValue('creditInformation.bankruptcyPart9', null);
      setValue('creditInformation.bankruptcyDeclaredDate', null);
      setValue('creditInformation.bankruptcyDischargedDate', null);
    } else if (bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Current) {
      setValue('creditInformation.bankruptcyDischargedDate', null);
    }
  }, [bankruptcyClaimed, setValue]);

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Credit Information</Typography>

      <Box>
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
          <FieldWrapper
            fieldId={'comprehensiveCreditScore'}
            label={'Equifax - Comprehensive Credit Score'}
            error={!!errors.creditInformation?.comprehensiveCreditScore}
            errorMessage={errors.creditInformation?.comprehensiveCreditScore?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'comprehensiveCreditScore'}
                control={control}
                name={'creditInformation.comprehensiveCreditScore'}
                error={error}
                allowNegative
                {...MinMaxCreditScoreValues}
              />
            )}
          />

          <FieldWrapper
            fieldId={'oneScore'}
            label={'Equifax - One Score'}
            error={!!errors.creditInformation?.oneScore}
            errorMessage={errors.creditInformation?.oneScore?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'oneScore'}
                control={control}
                name={'creditInformation.oneScore'}
                error={error}
                allowNegative
                {...MinMaxCreditScoreValues}
              />
            )}
          />

          <FieldWrapper
            fieldId={'negativeDataScore'}
            label={'Equifax - Negative Data Score'}
            error={!!errors.creditInformation?.negativeDataScore}
            errorMessage={errors.creditInformation?.negativeDataScore?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'negativeDataScore'}
                control={control}
                name={'creditInformation.negativeDataScore'}
                error={error}
                allowNegative
                {...MinMaxCreditScoreValues}
              />
            )}
          />

          <FieldWrapper
            fieldId={'oneToOneScore'}
            label={'Equifax - 1.1 Score'}
            error={!!errors.creditInformation?.oneToOneScore}
            errorMessage={errors.creditInformation?.oneToOneScore?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'oneToOneScore'}
                control={control}
                name={'creditInformation.oneToOneScore'}
                error={error}
                allowNegative
                {...MinMaxCreditScoreValues}
              />
            )}
          />
        </LayoutGrid>

        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
          <FieldWrapper
            fieldId={'creditDefaults'}
            label={'Credit Defaults'}
            error={!!errors.creditInformation?.creditDefaults}
            errorMessage={errors.creditInformation?.creditDefaults?.message}
            renderField={() => (
              <ToggleButtonField
                id="creditDefaults"
                name="creditInformation.creditDefaults"
                control={control}
                clearable
              >
                {CreditDefaultOptions.map((option, idx) => (
                  <ToggleButton key={idx} value={option.value}>
                    {option.label}
                  </ToggleButton>
                ))}
              </ToggleButtonField>
            )}
          />
        </LayoutGrid>

        <Grid2 container columnSpacing={3}>
          <Grid2 xs={12} sm={6} md={3}>
            <FieldWrapper
              fieldId={'bankruptcyClaimed'}
              label={'Bankruptcy Claimed In Past'}
              error={!!errors.creditInformation?.bankruptcyClaimed}
              errorMessage={errors.creditInformation?.bankruptcyClaimed?.message}
              renderField={() => (
                <ToggleButtonField
                  id="gender"
                  name="creditInformation.bankruptcyClaimed"
                  control={control}
                  clearable
                  onChange={handleChangeBankruptcyClaimed}
                >
                  {BankruptcyStatusOptions.map((option, idx) => (
                    <ToggleButton key={idx} value={option.value}>
                      {option.label}
                    </ToggleButton>
                  ))}
                </ToggleButtonField>
              )}
            />
          </Grid2>

          {showBankruptcyFields && (
            <>
              <Grid2 xs={12} sm={6} md={3}>
                <FieldWrapper
                  fieldId={'bankruptcyPart9'}
                  label={'Was it a Part 9 Bankruptcy?'}
                  error={!!errors.creditInformation?.bankruptcyPart9}
                  errorMessage={errors.creditInformation?.bankruptcyPart9?.message}
                  renderField={() => (
                    <ToggleButtonField id="gender" name="creditInformation.bankruptcyPart9" control={control} clearable>
                      {BankruptcyPart9Options.map((option, idx) => (
                        <ToggleButton key={idx} value={option.value}>
                          {option.label}
                        </ToggleButton>
                      ))}
                    </ToggleButtonField>
                  )}
                />
              </Grid2>

              <Grid2 xs={12} sm={6} md={3}>
                <FieldWrapper
                  fieldId="bankruptcyDeclaredDate"
                  label="Bankruptcy Declared Date"
                  error={!!errors.creditInformation?.bankruptcyDeclaredDate}
                  errorMessage={errors.creditInformation?.bankruptcyDeclaredDate?.message}
                  renderField={(error) => (
                    <Controller
                      control={control}
                      name="creditInformation.bankruptcyDeclaredDate"
                      render={({ field: { value, onChange, ...field } }) => (
                        <DesktopDatePicker
                          format={DateFormat.DAY_MONTH_YEAR}
                          value={value ?? null}
                          onChange={(value) => {
                            onChange(value);
                          }}
                          maxDate={new Date()}
                          {...field}
                          slotProps={{
                            textField: {
                              error,
                              id: 'bankruptcyDeclaredDate',
                            },
                          }}
                        />
                      )}
                    />
                  )}
                />
              </Grid2>

              {bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Discharged && (
                <Grid2 xs={12} sm={6} md={3}>
                  <FieldWrapper
                    fieldId="bankruptcyDischargedDate"
                    label="Bankruptcy Discharged Date"
                    error={!!errors.creditInformation?.bankruptcyDischargedDate}
                    errorMessage={errors.creditInformation?.bankruptcyDischargedDate?.message}
                    renderField={(error) => (
                      <Controller
                        control={control}
                        name="creditInformation.bankruptcyDischargedDate"
                        render={({ field: { value, onChange, ...field } }) => (
                          <DesktopDatePicker
                            format={DateFormat.DAY_MONTH_YEAR}
                            value={value ?? null}
                            onChange={(value) => {
                              onChange(value);
                            }}
                            minDate={bankruptcyDeclaredDate}
                            {...field}
                            slotProps={{ textField: { error, id: 'bankruptcyDischargedDate' } }}
                          />
                        )}
                      />
                    )}
                  />
                </Grid2>
              )}
            </>
          )}
        </Grid2>
      </Box>
    </Stack>
  );
};
