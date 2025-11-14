import { Box, Divider, FormControlLabel, Stack, Typography } from '@mui/material';
import {
  EnablementDirectIntegrationsEnumsLenderSpecificForm,
  LendersIntegrationsPepperEnumConsumerIndustryType,
  LendersIntegrationsPepperEnumOccupation,
  LendersIntegrationsPepperEnumResidencyStatus,
} from '@nodifi/types';
import { marked } from 'marked';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { AutocompleteField, CheckboxField, FieldWrapper, LayoutGrid, LayoutGridItem } from '../../../../../components';
import { useLenderSpecificForm } from '../../../../../hooks';
import { PepperConsumerSchemaType } from '../../../../../schemas';
import { IndividualDetails } from '../../IndividualDetails.component';

export const PeopleSection = () => {
  const { control } = useFormContext<PepperConsumerSchemaType>();

  const { fields } = useFieldArray({
    control,
    name: 'people',
  });

  const { getValidation } = useLenderSpecificForm(EnablementDirectIntegrationsEnumsLenderSpecificForm.PepperConsumer);

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
      <Stack spacing={2} maxWidth={230} width={'100%'}>
        <Typography variant="h3">People</Typography>
      </Stack>
      <Stack flexGrow={1} divider={<Divider />} spacing={3}>
        {fields.map((person, index) => (
          <Stack spacing={2} key={person.id}>
            <IndividualDetails
              name={person.name}
              role={person.role}
              email={person.email}
              mobileNumber={person.mobileNumber}
            />
            {person.displayResidencyStatus && (
              <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 4 }} alignItems={'center'}>
                <FieldWrapper
                  fieldId={`people.${index}.residencyStatus`}
                  label={'Residency Status'}
                  error={!!getValidation('Residency Status', person.personId)}
                  errorMessage={getValidation('Residency Status', person.personId)}
                  labelAdornment={
                    <Typography variant="small" fontStyle={'italic'}>
                      Required
                    </Typography>
                  }
                  renderField={(error) => (
                    <AutocompleteField
                      error={error}
                      control={control}
                      disableClearable
                      name={`people.${index}.residencyStatus`}
                      options={Object.values(LendersIntegrationsPepperEnumResidencyStatus)}
                      fullWidth
                    />
                  )}
                />
              </LayoutGrid>
            )}
            {person.incomes.map((income, incomeIndex) => (
              <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 4 }} key={income.id}>
                <LayoutGridItem size={{ xs: 12, md: 4 }}>
                  <Typography variant="h6">{income.jobTitle || 'Unnamed Occupation'}</Typography>
                  <Typography variant="body2" color="text.secondary">
                    {income.employerName || 'Unnamed Employer'}
                  </Typography>
                </LayoutGridItem>
                <LayoutGridItem size={{ xs: 12, md: 8 }}>
                  <FieldWrapper
                    label={'Occupation'}
                    fieldId={`people.${index}.incomes.${incomeIndex}.occupation`}
                    error={!!getValidation('Occupation', income.id)}
                    errorMessage={getValidation('Occupation', income.id)}
                    renderField={(error, id) => (
                      <AutocompleteField
                        control={control}
                        disableClearable
                        name={`people.${index}.incomes.${incomeIndex}.occupation`}
                        options={Object.values(LendersIntegrationsPepperEnumOccupation)}
                        id={id}
                        error={error}
                        fullWidth
                      />
                    )}
                    labelAdornment={
                      <Typography variant="small" fontStyle={'italic'}>
                        Required
                      </Typography>
                    }
                  />
                  <FieldWrapper
                    label={'Industry'}
                    fieldId={`people.${index}.incomes.${incomeIndex}.industry`}
                    error={!!getValidation('Industry', income.id)}
                    errorMessage={getValidation('Industry', income.id)}
                    renderField={(error, id) => (
                      <AutocompleteField
                        control={control}
                        disableClearable
                        name={`people.${index}.incomes.${incomeIndex}.industry`}
                        options={Object.values(LendersIntegrationsPepperEnumConsumerIndustryType)}
                        id={id}
                        error={error}
                        fullWidth
                      />
                    )}
                    labelAdornment={
                      <Typography variant="small" fontStyle={'italic'}>
                        Required
                      </Typography>
                    }
                  />
                </LayoutGridItem>
              </LayoutGrid>
            ))}
            <Stack spacing={2}>
              <Typography variant="h5">Disclaimers</Typography>
              <FieldWrapper
                label=""
                fieldId="hasAcceptedTerms"
                error={!!getValidation('Privacy Declaration', person.personId)}
                errorMessage={getValidation('Privacy Declaration', person.personId)}
                renderField={() => (
                  <FormControlLabel
                    label={
                      <Box
                        dangerouslySetInnerHTML={{ __html: marked.parse(person.terms ?? '') }}
                        sx={{
                          whiteSpace: 'break-spaces',
                          '& > p:first-of-type': {
                            marginTop: 0,
                          },
                        }}
                      />
                    }
                    data-testid={`people.${index}.hasAcceptedTerms`}
                    control={
                      <CheckboxField
                        control={control}
                        name={`people.${index}.hasAcceptedTerms`}
                        sx={{ alignSelf: 'start' }}
                      />
                    }
                  />
                )}
              />
            </Stack>
          </Stack>
        ))}
      </Stack>
    </Stack>
  );
};
