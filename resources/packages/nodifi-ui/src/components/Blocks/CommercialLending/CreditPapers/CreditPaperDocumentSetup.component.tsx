import { FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { CreditPaperWizardSchemaType } from '../../../../schemas';
import { CheckboxField } from '../../../Forms/CheckboxField.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../../Forms/TextEditorField/TextEditorField.component';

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
          label={<Typography variant={'h6'}>Purpose</Typography>}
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
          label={<Typography variant={'h6'}>Customer Background</Typography>}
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
