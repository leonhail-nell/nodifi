import { Stack, ToggleButton, Typography } from '@mui/material';
import { EnumsApplicationsBankruptcyClaimed } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { BankruptcyPart9Options, BankruptcyStatusOptions, CreditDefaultOptions, DateFormat } from '../../../constants';
import { CreditInformationSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

export type CustomerCreditInformation = {
  creditInformation: CreditInformationSchemaType;
};

export const CustomerCreditInformation = () => {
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
      <Typography variant={'h3'}>Credit Information</Typography>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <FieldWrapper
          fieldId={'creditDefaults'}
          label={'Have you had any credit defaults in the past?'}
          error={!!errors.creditInformation?.creditDefaults}
          errorMessage={errors.creditInformation?.creditDefaults?.message}
          renderField={(_, id) => (
            <ToggleButtonField id={id} name={'creditInformation.creditDefaults'} control={control}>
              {CreditDefaultOptions.map((option, idx) => (
                <ToggleButton key={idx} value={option.value}>
                  {option.label}
                </ToggleButton>
              ))}
            </ToggleButtonField>
          )}
        />
        <FieldWrapper
          fieldId={'bankruptcyClaimed'}
          label={'Have you claimed Bankruptcy in the past'}
          error={!!errors.creditInformation?.bankruptcyClaimed}
          errorMessage={errors.creditInformation?.bankruptcyClaimed?.message}
          renderField={(_, id) => (
            <ToggleButtonField
              id={id}
              name={`creditInformation.bankruptcyClaimed`}
              control={control}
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
      </LayoutGrid>

      {showBankruptcyFields && (
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId={'bankruptcyPart9'}
            label={'Was it a Part 9 Bankruptcy?'}
            error={!!errors.creditInformation?.bankruptcyPart9}
            errorMessage={errors.creditInformation?.bankruptcyPart9?.message}
            renderField={(_, id) => (
              <ToggleButtonField id={id} name="creditInformation.bankruptcyPart9" control={control} clearable>
                {BankruptcyPart9Options.map((option, idx) => (
                  <ToggleButton key={idx} value={option.value}>
                    {option.label}
                  </ToggleButton>
                ))}
              </ToggleButtonField>
            )}
          />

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
          {bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Discharged && (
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
          )}
        </LayoutGrid>
      )}
    </Stack>
  );
};
