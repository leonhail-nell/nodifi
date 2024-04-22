import {
  CommercialEntitySchemaType,
  DebtServicingExerciseTable,
  FieldWrapper,
  ServiceRatiosTable,
  ToggleButtonField,
} from '@/components';
import { EditScenarioSchemaType } from '@/pages/CommercialLending/Scenarios/EditScenario.schema';
import { EnumsCommercialLendingDebtServicingMethod } from '@/types/enums';
import { Autocomplete, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

interface DebtServicingRatiosProps {
  debtRatios?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.DebtServicingRatioOutput;
  scorecards?: CommercialEntitySchemaType[];
}

export const DebtServicingRatios = ({ debtRatios, scorecards = [] }: DebtServicingRatiosProps) => {
  const { control, watch } = useFormContext<EditScenarioSchemaType>();
  const debtServicingMethod = watch('debtServicingMethod');

  return (
    <Stack spacing={3}>
      <Stack spacing={1}>
        <Typography variant="h2">Debt Servicing Ratios</Typography>

        <FieldWrapper
          sx={{ maxWidth: 350 }}
          label={'Debt Servicing Method'}
          fieldId={'debtServicingMethod'}
          renderField={() => (
            <ToggleButtonField id={'debtServicingMethod'} name={'debtServicingMethod'} control={control} exclusive>
              {Object.values(EnumsCommercialLendingDebtServicingMethod).map((value) => (
                <ToggleButton key={value} value={value}>
                  {value}
                </ToggleButton>
              ))}
            </ToggleButtonField>
          )}
        />

        {debtServicingMethod === EnumsCommercialLendingDebtServicingMethod.SelectBusinesses && (
          <FieldWrapper
            fieldId={'debtServicingBusinesses'}
            label={'Select Servicing Scorecard'}
            helpText={'Servicing ratios will be calculated based on the scorecard selected.'}
            renderField={(error) => (
              <Controller
                control={control}
                name={'debtServicingBusinesses'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'debtServicingBusinesses'}
                    ChipProps={{ size: 'small' }}
                    onChange={(_, data) => {
                      onChange(data?.map((item) => item.id) ?? []);
                    }}
                    value={scorecards.filter((scorecard) => value.includes(scorecard.id))}
                    getOptionKey={(option) => option.id}
                    getOptionLabel={(option) => option.legalEntityName}
                    isOptionEqualToValue={(option, value) => option.id === value.id}
                    options={scorecards ?? []}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    multiple
                    selectOnFocus
                    clearOnBlur
                    limitTags={3}
                  />
                )}
              />
            )}
          />
        )}
      </Stack>

      <ServiceRatiosTable label={'Existing'} serviceRatio={debtRatios?.existingServicingRatios} />

      <DebtServicingExerciseTable
        availableServicing={debtRatios?.availableServicing}
        commitments={debtRatios?.commitments}
        surplusOrDeficit={debtRatios?.surplusOrDeficit}
      />

      <ServiceRatiosTable label={'Proposed'} serviceRatio={debtRatios?.proposedServicingRatios} />
    </Stack>
  );
};
