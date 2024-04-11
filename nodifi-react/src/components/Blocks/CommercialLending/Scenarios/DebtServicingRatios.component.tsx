import {
  DebtServicingExerciseTable,
  ExistingServiceRatiosTable,
  FieldWrapper,
  ProposedServicingRatiosTable,
  ToggleButtonField,
} from '@/components';
import { ScenarioSchemaType } from '@/pages/CommercialLending/Scenarios/EditScenario.schema';
import { Autocomplete, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

interface DebtServicingRatiosProps {
  scorecards?: number[];
}

export const DebtServicingRatios = ({ scorecards = [] }: DebtServicingRatiosProps) => {
  const { control } = useFormContext<ScenarioSchemaType>();

  return (
    <Stack spacing={3}>
      <Stack spacing={1}>
        <Typography variant="h2">Debt Servicing Ratios</Typography>

        <FieldWrapper
          sx={{ maxWidth: 350 }}
          fieldId={'debtServicingMethod'}
          label={'Debt Servicing Method'}
          renderField={() => (
            <ToggleButtonField id={'debtServicingMethod'} name={'debtServicingMethod'} control={control} exclusive>
              <ToggleButton value={'consolidated-group'}>Consolidated Group</ToggleButton>
              <ToggleButton value={'businesses'}>Select Businesses</ToggleButton>
            </ToggleButtonField>
          )}
        />

        <FieldWrapper
          fieldId={'selectServicingScorecard'}
          label={'Select Servicing Scorecard'}
          helpText={'Servicing ratios will be calculated based on the scorecard selected.'}
          renderField={(error) => (
            <Autocomplete
              options={scorecards}
              multiple
              renderInput={(params) => <TextField error={error} {...params} />}
            />
          )}
        />
      </Stack>

      <ExistingServiceRatiosTable />

      <DebtServicingExerciseTable />

      <ProposedServicingRatiosTable />
    </Stack>
  );
};
