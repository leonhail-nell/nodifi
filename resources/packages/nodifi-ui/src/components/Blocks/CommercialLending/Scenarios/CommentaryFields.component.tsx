import { Stack, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { ScenarioSchemaType } from '../../../../schemas';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../../Forms/TextEditorField/TextEditorField.component';

export const CommentaryFields = () => {
  const { control } = useFormContext<ScenarioSchemaType>();

  return (
    <Stack spacing={2}>
      <Typography variant="h2">Commentary</Typography>

      <Stack spacing={1}>
        <FieldWrapper
          fieldId={'securityComments'}
          label={'Security Comments'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'securityComments'}
              render={({ field }) => (
                <TextEditorField
                  {...field}
                  id={'securityComments'}
                  error={error}
                  editable={true}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          label={'Credit Conditions Proposed'}
          fieldId={'creditConditionsProposed'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'proposedCreditConditions'}
              render={({ field }) => (
                <TextEditorField
                  {...field}
                  id={'creditConditionsProposed'}
                  error={error}
                  editable={true}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          label={'Pricing Proposed'}
          fieldId={'pricingProposed'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'proposedPricing'}
              render={({ field }) => (
                <TextEditorField
                  {...field}
                  id={'pricingProposed'}
                  error={error}
                  editable={true}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          label={'Recommendation'}
          fieldId={'recommendation'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'recommendations'}
              render={({ field }) => (
                <TextEditorField
                  {...field}
                  id={'recommendation'}
                  error={error}
                  editable={true}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />
      </Stack>
    </Stack>
  );
};
