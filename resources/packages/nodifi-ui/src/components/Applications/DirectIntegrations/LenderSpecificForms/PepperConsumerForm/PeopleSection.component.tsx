import PermIdentityOutlinedIcon from '@mui/icons-material/PermIdentityOutlined';
import { Avatar, Box, Divider, FormControlLabel, Stack, Typography } from '@mui/material';
import {
  LendersIntegrationsPepperEnumConsumerIndustryType,
  LendersIntegrationsPepperEnumOccupation,
  LendersIntegrationsPepperEnumResidencyStatus,
} from '@nodifi/types';
import { marked } from 'marked';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { AutocompleteField, CheckboxField, FieldWrapper, LayoutGrid, LayoutGridItem } from '../../../../../components';
import { PepperConsumerSchemaType } from '../../../../../schemas/LenderSpecificData.schema';

export const PeopleSection = () => {
  const { control } = useFormContext<PepperConsumerSchemaType>();
  const { fields } = useFieldArray({
    control,
    name: 'people',
  });

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
      <Stack spacing={2} maxWidth={230} width={'100%'}>
        <Typography variant="h3">People</Typography>
      </Stack>
      <Stack flexGrow={1} divider={<Divider />} spacing={3}>
        {fields.map((person, index) => (
          <Stack spacing={2} key={person.id}>
            <Stack direction="row" alignItems="start" spacing={1}>
              <Avatar variant="rounded" sx={{ backgroundColor: 'green.50' }}>
                <PermIdentityOutlinedIcon color="success" />
              </Avatar>
              <Stack>
                <Stack direction={'row'} spacing={2} alignItems={'center'}>
                  <Typography variant="body2">{person.name}</Typography>
                  <Typography variant="small">{person.role}</Typography>
                </Stack>
                <Typography variant="small">
                  {person.mobileNumber ?? '-'}
                  {person.mobileNumber && person.email && <> • </>}
                  {person.email}
                </Typography>
              </Stack>
            </Stack>
            <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 4 }} alignItems={'center'}>
              <FieldWrapper
                fieldId={`people.${index}.residencyStatus`}
                label={'Residency Status'}
                labelAdornment={
                  <Typography variant="small" fontStyle={'italic'}>
                    Required
                  </Typography>
                }
                renderField={(error, id) => (
                  <AutocompleteField
                    control={control}
                    disableClearable
                    name={`people.${index}.residencyStatus`}
                    options={Object.values(LendersIntegrationsPepperEnumResidencyStatus)}
                    id={id}
                    error={error}
                    fullWidth
                  />
                )}
              />
            </LayoutGrid>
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
                  />
                  <FieldWrapper
                    label={'Industry'}
                    fieldId={`people.${index}.incomes.${incomeIndex}.industry`}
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
                  />
                </LayoutGridItem>
              </LayoutGrid>
            ))}
            <Stack spacing={2}>
              <Typography variant="h5">Disclaimers</Typography>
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
            </Stack>
          </Stack>
        ))}
      </Stack>
    </Stack>
  );
};
