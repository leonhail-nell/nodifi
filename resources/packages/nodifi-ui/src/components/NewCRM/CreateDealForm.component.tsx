import { Autocomplete, Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { EnumsApplicationsApplicationFormType, TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useState } from 'react';
import { productTypeOptionsForApplication } from '../../constants';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../Forms/TextEditorField/TextEditorField.component';
import { ApplicantForm } from './ApplicantForm.component';

export const CreateDealForm = () => {
  const [applicantType, setApplicantType] = useState<TypeOfEnumsApplicationsApplicationFormType>(
    EnumsApplicationsApplicationFormType.Individual
  );
  const [isBusiness, setIsBusiness] = useState<boolean>(false);

  return (
    <Stack spacing={3}>
      <LayoutGrid container spacing={2}>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId={'assignTo'}
            label={'Assign To'}
            renderField={(error, id) => (
              <Autocomplete
                id={id}
                noOptionsText={'No assignees found'}
                getOptionLabel={(option) => option || ''}
                value={'John Ultimo (Me)'}
                options={['John Ultimo (Me)', 'Jane Doe', 'Alice Smith']}
                renderInput={(params) => <TextField error={error} {...params} />}
              />
            )}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
          <FieldWrapper
            fieldId={'applicationType'}
            label={'Application Type'}
            renderField={(_, id) => (
              <ToggleButtonGroup
                id={id}
                fullWidth
                value={applicantType}
                onChange={(_, value) => setApplicantType(value)}
                exclusive
              >
                <ToggleButton value={EnumsApplicationsApplicationFormType.Individual}>Individual</ToggleButton>
                <ToggleButton value={EnumsApplicationsApplicationFormType.Business}>Business</ToggleButton>
                <ToggleButton value={EnumsApplicationsApplicationFormType.Commercial}>Commercial</ToggleButton>
              </ToggleButtonGroup>
            )}
          />
        </LayoutGridItem>

        {applicantType === EnumsApplicationsApplicationFormType.Individual && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId={'isBusinessUse'}
              label={'Is this for at least 50% business use?'}
              renderField={(_, id) => (
                <ToggleButtonGroup
                  id={id}
                  fullWidth
                  value={isBusiness}
                  onChange={(_, value) => setIsBusiness(value)}
                  exclusive
                >
                  <ToggleButton value={false}>No</ToggleButton>
                  <ToggleButton value={true}>Yes</ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          </LayoutGridItem>
        )}
        {applicantType === EnumsApplicationsApplicationFormType.Business && (
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'productType'}
              label={'Product Type'}
              renderField={(error, id) => (
                <Autocomplete
                  id={id}
                  disableClearable
                  value={{ value: 'Individual', label: 'Individual' }}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={productTypeOptionsForApplication(EnumsApplicationsApplicationFormType.Individual, false)}
                  renderInput={(params) => <TextField error={error} {...params} />}
                />
              )}
            />
          </LayoutGridItem>
        )}
      </LayoutGrid>

      <ApplicantForm applicantType={applicantType} />

      <Typography variant={'h3'}>Lead Information</Typography>
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId={'source'}
          label={'Source'}
          renderField={(error, id) => (
            <Autocomplete
              id={id}
              getOptionLabel={(option) => option || ''}
              value={'John Ultimo (Me)'}
              options={['John Ultimo (Me)', 'Jane Doe', 'Alice Smith']}
              renderInput={(params) => <TextField error={error} {...params} />}
            />
          )}
        />
        <FieldWrapper
          fieldId={'amount'}
          label={'Amount'}
          renderField={(error, id) => <TextField id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'purpose'}
          label={'Purpose'}
          renderField={(error, id) => (
            <Autocomplete
              id={id}
              getOptionLabel={(option) => option || ''}
              value={'John Ultimo (Me)'}
              options={['John Ultimo (Me)', 'Jane Doe', 'Alice Smith']}
              renderInput={(params) => <TextField error={error} {...params} />}
            />
          )}
        />
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'introducerOrganisation'}
            label={'Introducer Organisation'}
            renderField={(error, id) => (
              <Autocomplete
                id={id}
                getOptionLabel={(option) => option || ''}
                value={'John Ultimo (Me)'}
                options={['John Ultimo (Me)', 'Jane Doe', 'Alice Smith']}
                renderInput={(params) => <TextField error={error} {...params} />}
              />
            )}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'introducerContact'}
            label={'Introducer Contact'}
            renderField={(error, id) => (
              <Autocomplete
                id={id}
                getOptionLabel={(option) => option || ''}
                value={'John Ultimo (Me)'}
                options={['John Ultimo (Me)', 'Jane Doe', 'Alice Smith']}
                renderInput={(params) => <TextField error={error} {...params} />}
              />
            )}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            label="Notes"
            fieldId={'lenderNotes'}
            sx={{
              height: '100%',
            }}
            renderField={(error) => (
              <TextEditorField
                error={error}
                editable={true}
                height={'100%'}
                sx={(theme) => ({
                  minHeight: theme.spacing(25),
                })}
              />
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
