import { Controller, useFormContext } from 'react-hook-form';
import { QuestionnaireBlockSchemaType } from '../../../../schemas';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../../common/LayoutGrid/LayoutGridItem';
import { PageContainer } from '../../../common/Page/PageContainer.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../../../Forms/MaskedNumberField.component';
import { TextEditorField } from '../../../Forms/TextEditorField/TextEditorField.component';

export type QuestionnaireBlock = {
  questionBlock: QuestionnaireBlockSchemaType;
};

export const QuestionnaireBlock = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<{ questionBlock: QuestionnaireBlockSchemaType }>();

  return (
    <PageContainer>
      <LayoutGrid container breakPoints={{ xs: 12 }}>
        <FieldWrapper
          data-testid={'questionnaire-initial-requirements'}
          fieldId={'initialRequirements'}
          label={'Purpose'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'questionBlock.initialRequirements'}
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
          data-testid={'questionnaire-customer-background'}
          fieldId={'customerBackground'}
          label={'Customer Background'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'questionBlock.customerBackground'}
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
          data-testid={'questionnaire-business-strategy'}
          fieldId={'businessStrategy'}
          label={'Business Strategy'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'questionBlock.businessStrategy'}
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
          data-testid={'questionnaire-management-experience'}
          fieldId={'managementExperience'}
          label={'Management Experience'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'questionBlock.managementExperience'}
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

        <LayoutGridItem breakPoints={{ xs: 4 }}>
          <FieldWrapper
            data-testid={'questionnaire-number-of-employees'}
            fieldId={'numberOfEmployees'}
            label={'Number of Employees'}
            error={!!errors?.questionBlock?.numberOfEmployees}
            errorMessage={errors?.questionBlock?.numberOfEmployees?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'numberOfEmployees'}
                name={'questionBlock.numberOfEmployees'}
                control={control}
                error={error}
                maxValue={10000000}
              />
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </PageContainer>
  );
};
