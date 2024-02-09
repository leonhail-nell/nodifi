import { FieldWrapper, MaskedNumberField, PageContainer, TextEditorField } from '@/components';
import { Grid } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { QuestionnaireBlockSchemaType } from './QuestionnaireBlock.schema';

export const QuestionnaireBlock = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<QuestionnaireBlockSchemaType>();

  return (
    <PageContainer>
      <Grid container>
        <FieldWrapper
          fieldId={'initialRequirements'}
          label={'Initial Requirements'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'initialRequirements'}
              render={({ field: { onChange, onBlur, ref, ...field } }) => (
                <TextEditorField
                  {...field}
                  ref={ref}
                  error={error}
                  editable={true}
                  onChange={onChange}
                  onBlur={onBlur}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'customerBackground'}
          label={'Customer Background'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'customerBackground'}
              render={({ field: { onChange, onBlur, ref, ...field } }) => (
                <TextEditorField
                  {...field}
                  ref={ref}
                  error={error}
                  editable={true}
                  onChange={onChange}
                  onBlur={onBlur}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'businessStrategy'}
          label={'Business Strategy'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'businessStrategy'}
              render={({ field: { onChange, onBlur, ref, ...field } }) => (
                <TextEditorField
                  {...field}
                  ref={ref}
                  error={error}
                  editable={true}
                  onChange={onChange}
                  onBlur={onBlur}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />

        <Grid item xs={4}>
          <FieldWrapper
            fieldId={'numberOfEmployees'}
            label={'Number of Employees'}
            error={!!errors?.numberOfEmployees}
            errorMessage={errors.numberOfEmployees?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'numberOfEmployees'}
                name={'numberOfEmployees'}
                control={control}
                error={error}
                sx={{ flexGrow: 1 }}
              />
            )}
          />
        </Grid>
      </Grid>
    </PageContainer>
  );
};
