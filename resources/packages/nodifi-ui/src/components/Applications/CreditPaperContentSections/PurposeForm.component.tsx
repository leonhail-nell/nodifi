import { CheckboxField, CreditPaperContentSection, FieldWrapper, TextEditorField } from '@/components';
import { CreditPaperContentSchemaType } from '@/schemas';
import { FormControlLabel } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

export const PurposeForm = () => {
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const purpose = watch('purpose');

  return (
    <CreditPaperContentSection
      heading={'Purpose'}
      pageBreak={purpose.pageBreak}
      enabled={purpose.enabled}
      expanded={purpose.expanded}
      onEnabled={(enabled) => setValue('purpose.enabled', enabled)}
      onExpanded={(expanded) => setValue('purpose.expanded', expanded)}
    >
      <FieldWrapper
        fieldId={'purpose.content'}
        label={'Content'}
        renderField={() => (
          <Controller
            control={control}
            name={'purpose.content'}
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
      />

      <FormControlLabel
        sx={{ marginRight: 3, marginLeft: 0 }}
        label={'Page break after content'}
        data-testid={'purpose.pageBreak'}
        control={<CheckboxField control={control} name={'purpose.pageBreak'} />}
      />
    </CreditPaperContentSection>
  );
};
