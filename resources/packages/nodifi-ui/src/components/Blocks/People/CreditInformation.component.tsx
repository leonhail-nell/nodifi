import { Box, Stack, ToggleButton, Typography } from '@mui/material';
import Grid2 from '@mui/material/Grid2';
import { NodifiInsights } from '@nodifi/insights';
import { EnumsApplicationsBankruptcyClaimed, InsightsEnumsInsightType } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import {
  BankruptcyPart9Options,
  BankruptcyStatusOptions,
  CreditDefaultOptions,
  DateFormat,
  MinMaxCreditScoreValues,
} from '../../../constants';
import { useFeatureAccess } from '../../../hooks';
import { CreditInformationSchemaType } from '../../../schemas';
import { InsightsThemeProvider } from '../../../themes';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../../Forms/MaskedNumberField.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

export type CreditInformation = {
  creditInformation: CreditInformationSchemaType;
};

export const CreditInformation = () => {
  const { application, person } = useParams();
  const { isAccessible } = useFeatureAccess();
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

      {isAccessible('applicationInsights') && (
        <InsightsThemeProvider>
          <NodifiInsights
            application={application}
            filter={(insight) => insight?.forId === person}
            config={[
              {
                type: InsightsEnumsInsightType.CreditScore,
                label: 'Credit score data has automatically been applied from the latest Equifax Apply Report',
                items: [
                  {
                    fieldId: 'type',
                  },
                  {
                    fieldId: 'score',
                  },
                ],
              },
            ]}
          />
        </InsightsThemeProvider>
      )}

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
          <Grid2 size={{ xs: 12, sm: 6, md: 3 }}>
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
              <Grid2 size={{ xs: 12, sm: 6, md: 3 }}>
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

              <Grid2 size={{ xs: 12, sm: 6, md: 3 }}>
                <FieldWrapper
                  fieldId="bankruptcyDeclaredDate"
                  label="Bankruptcy Declared Date"
                  error={!!errors.creditInformation?.bankruptcyDeclaredDate}
                  errorMessage={errors.creditInformation?.bankruptcyDeclaredDate?.message}
                  renderField={(error) => (
                    <DatePickerField
                      id="bankruptcyDeclaredDate"
                      control={control}
                      name="creditInformation.bankruptcyDeclaredDate"
                      maxDate={new Date()}
                      error={error}
                      format={DateFormat.DAY_MONTH_YEAR}
                    />
                  )}
                />
              </Grid2>

              {bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Discharged && (
                <Grid2 size={{ xs: 12, sm: 6, md: 3 }}>
                  <FieldWrapper
                    fieldId="bankruptcyDischargedDate"
                    label="Bankruptcy Discharged Date"
                    error={!!errors.creditInformation?.bankruptcyDischargedDate}
                    errorMessage={errors.creditInformation?.bankruptcyDischargedDate?.message}
                    renderField={(error) => (
                      <DatePickerField
                        id="bankruptcyDischargedDate"
                        control={control}
                        error={error}
                        name="creditInformation.bankruptcyDischargedDate"
                        minDate={bankruptcyDeclaredDate}
                        format={DateFormat.DAY_MONTH_YEAR}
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
