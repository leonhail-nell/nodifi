import { CheckboxField, FieldWrapper, TextEditorField } from '@/components';
import { CreditPaperWizardSchemaType } from '@/pages/CommercialLending/CreditPapers/CreditPaperWizard.schema';
import { FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

export const CreditPaperDocumentSetup = () => {
  const { register, control, watch } = useFormContext<CreditPaperWizardSchemaType>();

  const [introduction, businessBackground, managementExperience] = watch([
    'documentSetup.introduction.enabled',
    'documentSetup.businessBackground.enabled',
    'documentSetup.managementExperience.enabled',
  ]);

  return (
    <Stack spacing={2}>
      <FieldWrapper
        label={'Document Name'}
        fieldId={'documentName'}
        renderField={() => <TextField id={'documentName'} {...register('documentSetup.documentName')} />}
        disableHelperText
      />

      <Stack spacing={1}>
        <FormControlLabel
          label={<Typography variant={'h6'}>Introduction</Typography>}
          control={<CheckboxField control={control} name={'documentSetup.introduction.enabled'} />}
        />
        {introduction && (
          <Controller
            control={control}
            name={'documentSetup.introduction.text'}
            render={({ field }) => (
              <TextEditorField
                editable
                {...field}
                sx={(theme) => ({
                  minHeight: theme.spacing(25),
                })}
              />
            )}
          />
        )}

        <FormControlLabel
          label={<Typography variant={'h6'}>Business Background</Typography>}
          control={<CheckboxField control={control} name={'documentSetup.businessBackground.enabled'} />}
        />
        {businessBackground && (
          <Controller
            control={control}
            name={'documentSetup.businessBackground.text'}
            render={({ field }) => (
              <TextEditorField
                editable
                {...field}
                sx={(theme) => ({
                  minHeight: theme.spacing(25),
                })}
              />
            )}
          />
        )}

        <FormControlLabel
          label={<Typography variant={'h6'}>Management Experience</Typography>}
          control={<CheckboxField control={control} name={'documentSetup.managementExperience.enabled'} />}
        />
        {managementExperience && (
          <Controller
            control={control}
            name={'documentSetup.managementExperience.text'}
            render={({ field }) => (
              <TextEditorField
                editable
                {...field}
                sx={(theme) => ({
                  minHeight: theme.spacing(25),
                })}
              />
            )}
          />
        )}
      </Stack>
    </Stack>
  );
};
