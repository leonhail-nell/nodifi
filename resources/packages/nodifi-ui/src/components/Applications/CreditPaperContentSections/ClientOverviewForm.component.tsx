import { FormControlLabel, Stack } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContainedCheckbox } from '../../Forms/ContainedCheckBox.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';
import { ContentSection } from '../ContentSection.component';

export const ClientOverviewForm = () => {
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const clientOverview = watch('clientOverview');

  const clientOverviewSubHeading = [
    clientOverview.showPrimaryBorrowerDetails && 'Primary borrower details',
    clientOverview.showBusinessBackground && 'Customer background',
    clientOverview.showBusinessStrategy && 'Business strategy',
    clientOverview.showManagementExperience && 'Management experience',
  ]
    .filter(Boolean)
    .join(' • ');

  return (
    <ContentSection
      heading={'Client Overview'}
      subHeading={clientOverviewSubHeading}
      pageBreak={clientOverview.pageBreak}
      enabled={clientOverview.enabled}
      expanded={clientOverview.expanded}
      onEnabled={(enabled) => setValue('clientOverview.enabled', enabled)}
      onExpanded={(expanded) => setValue('clientOverview.expanded', expanded)}
    >
      <Stack spacing={2}>
        <LayoutGrid breakPoints={{ xs: 12, sm: 4 }} spacing={2}>
          <ContainedCheckbox
            label={'Primary borrower details'}
            control={control}
            name={'clientOverview.showPrimaryBorrowerDetails'}
            checked={clientOverview.showPrimaryBorrowerDetails}
          />

          <ContainedCheckbox
            label={'Show Customer Background'}
            control={control}
            name={'clientOverview.showBusinessBackground'}
            checked={clientOverview.showBusinessBackground}
          />

          <ContainedCheckbox
            label={'Show Business Strategy'}
            control={control}
            name={'clientOverview.showBusinessStrategy'}
            checked={clientOverview.showBusinessStrategy || false}
          />

          <ContainedCheckbox
            label={'Show Management Experience'}
            control={control}
            name={'clientOverview.showManagementExperience'}
            checked={clientOverview.showManagementExperience}
          />
        </LayoutGrid>

        {clientOverview.showBusinessBackground && (
          <FieldWrapper
            fieldId={'clientOverview.businessBackground'}
            label={'Customer Background'}
            renderField={() => (
              <Controller
                control={control}
                name={'clientOverview.businessBackground'}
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
        )}

        {clientOverview.showBusinessStrategy && (
          <FieldWrapper
            fieldId={'clientOverview.businessStrategy'}
            label={'Business Strategy'}
            renderField={() => (
              <Controller
                control={control}
                name={'clientOverview.businessStrategy'}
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
        )}

        {clientOverview.showManagementExperience && (
          <FieldWrapper
            fieldId={'clientOverview.managementExperience'}
            label={'Management Experience'}
            renderField={() => (
              <Controller
                control={control}
                name={'clientOverview.managementExperience'}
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
        )}

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Page break after content'}
          data-testid={'purpose.pageBreak'}
          control={<CheckboxField control={control} name={'clientOverview.pageBreak'} />}
        />
      </Stack>
    </ContentSection>
  );
};
