import { CheckboxField, FieldWrapper } from '@/components';
import { useScenarios } from '@/hooks';
import { CreditPaperWizardSchemaType } from '@/pages/CommercialLending/CreditPapers/CreditPaperWizard.schema';
import { Autocomplete, Divider, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const CreditPaperBusinessAndFacilityDetails = () => {
  const {
    watch,
    control,
    formState: { errors },
  } = useFormContext<CreditPaperWizardSchemaType>();
  const { application } = useParams();
  const scenarios = useScenarios(application);

  const { fields: businessFields } = useFieldArray({
    control,
    name: 'businessAndFacilityDetails.businessDetails',
  });

  const includeScenario = watch('businessAndFacilityDetails.includeScenario');

  const consolidatedGroup = watch('businessAndFacilityDetails.consolidatedGroup');

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Structure</Typography>

      {consolidatedGroup && (
        <>
          <Typography variant={'h4'}>Consolidated Group</Typography>

          <Stack spacing={2} direction={'row'} flexWrap={'wrap'}>
            <FormControlLabel
              label={'Scorecard'}
              control={
                <CheckboxField control={control} name={'businessAndFacilityDetails.consolidatedGroup.scorecard'} />
              }
            />

            <FormControlLabel
              label={'Annualised data comments'}
              control={
                <CheckboxField
                  control={control}
                  name={'businessAndFacilityDetails.consolidatedGroup.annualisedDataComments'}
                />
              }
            />

            <FormControlLabel
              label={'Financial Analysis'}
              control={
                <CheckboxField
                  control={control}
                  name={'businessAndFacilityDetails.consolidatedGroup.financialAnalysis'}
                />
              }
            />
          </Stack>

          <Divider />
        </>
      )}

      <Stack spacing={1}>
        <FormControlLabel
          label={<Typography variant={'h6'}>Business Structure Tree</Typography>}
          control={<CheckboxField control={control} name={'businessAndFacilityDetails.roleTree'} />}
          sx={{ width: 'fit-content' }}
        />
      </Stack>

      <Typography variant={'h4'}>Business Details</Typography>

      {businessFields.map((business, index) => (
        <Stack spacing={2} key={business.id}>
          <Typography variant={'h5'}>{business.name}</Typography>

          <Stack spacing={2} direction={'row'} flexWrap={'wrap'} bgcolor={grey[100]} paddingX={2} paddingY={1}>
            <FormControlLabel
              label={'Details'}
              control={
                <CheckboxField control={control} name={`businessAndFacilityDetails.businessDetails.${index}.details`} />
              }
            />

            <FormControlLabel
              label={'Financial Scorecard'}
              control={
                <CheckboxField
                  control={control}
                  name={`businessAndFacilityDetails.businessDetails.${index}.financialScorecard`}
                />
              }
            />

            <FormControlLabel
              label={'Financial Analysis'}
              control={
                <CheckboxField
                  control={control}
                  name={`businessAndFacilityDetails.businessDetails.${index}.financialAnalysis`}
                />
              }
            />
          </Stack>

          <Divider />
        </Stack>
      ))}

      <Typography variant={'h4'}>Proposed Scenario</Typography>

      <Stack spacing={1}>
        <FormControlLabel
          label={<Typography variant={'h6'}>Include Scenario</Typography>}
          control={<CheckboxField control={control} name={'businessAndFacilityDetails.includeScenario'} />}
          sx={{ width: 'fit-content' }}
        />

        {includeScenario && (
          <Stack marginLeft={4}>
            <FieldWrapper
              label={'Scenario'}
              fieldId={'scenario'}
              error={!!errors.businessAndFacilityDetails?.scenario}
              errorMessage={errors.businessAndFacilityDetails?.scenario?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'businessAndFacilityDetails.scenario'}
                  render={({ field: { onChange, ref, value, ...field } }) => (
                    <Autocomplete
                      {...field}
                      sx={{ maxWidth: 335 }}
                      size={'small'}
                      getOptionLabel={(option) => option.name}
                      isOptionEqualToValue={(option, value) => option.id === value.id}
                      options={scenarios.data || []}
                      value={scenarios.data?.find((scenario) => scenario.id === value) || null}
                      onChange={(_, data) => onChange(data?.id || '')}
                      renderInput={(params) => (
                        <TextField {...params} id={'scenario'} size={'small'} inputRef={ref} error={error} />
                      )}
                    />
                  )}
                />
              )}
            />

            <Stack direction={'row'} spacing={3} alignItems={'center'}>
              <Typography variant={'h6'}>Options</Typography>

              <FormControlLabel
                label={<Typography>Servicing</Typography>}
                control={<CheckboxField control={control} name={'businessAndFacilityDetails.servicing'} />}
              />

              <FormControlLabel
                label={<Typography>Commentary</Typography>}
                control={<CheckboxField control={control} name={'businessAndFacilityDetails.commentary'} />}
              />
            </Stack>
          </Stack>
        )}
      </Stack>
    </Stack>
  );
};
