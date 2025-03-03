import {
  CheckboxField,
  ContainedCheckbox,
  CreditPaperContentSection,
  FieldWrapper,
  LayoutGrid,
  TextEditorField,
} from '@/components';
import { CreditPaperContentSchemaType } from '@/schemas';
import { FormControlLabel, Stack } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

export const ClientOverviewForm = () => {
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const clientOverview = watch('clientOverview');

  const clientOverviewSubHeading = [
    clientOverview.showPrimaryBorrowerDetails && 'Primary borrower details',
    clientOverview.showBusinessBackground && 'Business background',
    clientOverview.showBusinessStrategy && 'Business strategy',
    clientOverview.showManagementExperience && 'Management experience',
  ]
    .filter(Boolean)
    .join(' • ');

  return (
    <CreditPaperContentSection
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
            label={'Show Business Background'}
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
            label={'Business Background'}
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
    </CreditPaperContentSection>
  );
};
