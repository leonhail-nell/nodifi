import { Autocomplete, FormControlLabel, Stack, TextField } from '@mui/material';
import { useEffect, useMemo } from 'react';
import { Controller, useFormContext, useFormState } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { usePaginatedScenarios } from '../../../hooks';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContainedCheckbox } from '../../Forms/ContainedCheckBox.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ContentSection } from '../ContentSection.component';

export const ProposedScenarioForm = () => {
  const { application } = useParams();
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();
  const { data: scenarios } = usePaginatedScenarios(1, 0, application);
  const { errors } = useFormState({ control });

  const proposedScenario = watch('proposedScenario');

  const scenarioOptions = useMemo(
    () => scenarios?.data.map((scenario) => ({ label: scenario.name, value: scenario.id })),
    [scenarios?.data]
  );

  useEffect(() => {
    if (!proposedScenario.scenario && scenarioOptions && scenarioOptions.length > 0) {
      setValue('proposedScenario.scenario', scenarioOptions[0]?.value || '');
    }
  }, [setValue, scenarioOptions, proposedScenario.scenario]);

  return (
    <ContentSection
      heading={'Proposed Scenario'}
      subHeading={scenarios?.data?.find((scenario) => scenario.id === proposedScenario.scenario)?.name}
      pageBreak={proposedScenario.pageBreak}
      enabled={proposedScenario.enabled}
      expanded={proposedScenario.expanded}
      onEnabled={(enabled) => setValue('proposedScenario.enabled', enabled)}
      onExpanded={(expanded) => setValue('proposedScenario.expanded', expanded)}
    >
      <Stack spacing={2}>
        <FieldWrapper
          label={'Scenario'}
          fieldId={'proposedScenario.scenario'}
          error={!!errors.proposedScenario?.scenario}
          errorMessage={errors.proposedScenario?.scenario?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'proposedScenario.scenario'}
              render={({ field: { onChange, ref, value, ...field } }) => (
                <Autocomplete
                  {...field}
                  sx={{ maxWidth: 335 }}
                  size={'small'}
                  autoSelect
                  disableClearable
                  getOptionLabel={(option) => option?.label}
                  isOptionEqualToValue={(option, value) => option?.value === value.value}
                  options={scenarioOptions || []}
                  value={scenarioOptions?.find((option) => option.value === value) ?? { label: '', value: '' }}
                  onChange={(_, data) => onChange(data?.value)}
                  renderInput={(params) => (
                    <TextField {...params} id={'scenario'} size={'small'} inputRef={ref} error={error} />
                  )}
                />
              )}
            />
          )}
        />

        {scenarioOptions && scenarioOptions.length > 0 && (
          <LayoutGrid breakPoints={{ xs: 12, md: 6, lg: 4 }} spacing={2}>
            <ContainedCheckbox
              label={'Entity Summary'}
              control={control}
              name={'proposedScenario.entitySummary'}
              checked={proposedScenario.entitySummary}
            />

            <ContainedCheckbox
              label={'Source and Use of Funds'}
              control={control}
              name={'proposedScenario.sourceAndFunds'}
              checked={proposedScenario.sourceAndFunds}
            />

            <ContainedCheckbox
              label={'Debt Servicing Ratios'}
              control={control}
              name={'proposedScenario.debtServicingRatios'}
              checked={proposedScenario.debtServicingRatios}
            />

            <ContainedCheckbox
              label={'Commentary'}
              control={control}
              name={'proposedScenario.commentary'}
              checked={proposedScenario.commentary}
            />

            <ContainedCheckbox
              label={'Facilities Detailed Breakdown'}
              control={control}
              name={'proposedScenario.facilitiesDetailsBreakdown'}
              checked={proposedScenario.facilitiesDetailsBreakdown}
            />
          </LayoutGrid>
        )}

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Page break after content'}
          data-testid={'proposedScenario.pageBreak'}
          control={<CheckboxField control={control} name={'proposedScenario.pageBreak'} />}
        />
      </Stack>
    </ContentSection>
  );
};
