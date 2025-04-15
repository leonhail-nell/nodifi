import { Button, FormControlLabel, Stack } from '@mui/material';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContainedCheckbox } from '../../Forms/ContainedCheckBox.component';
import { ContentSection } from '../ContentSection.component';

export const ConsolidatedGroupForm = () => {
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const consolidatedGroup = watch('consolidatedGroup');

  const consolidatedGroupSubHeading = [
    consolidatedGroup.financialScorecard && 'Financial Scorecard',
    consolidatedGroup.profitability && 'Profitability',
    consolidatedGroup.cashFlow && 'Cash Flow',
    consolidatedGroup.fundingAndDebtServicing && 'Funding & Debt Servicing',
    consolidatedGroup.businessValue && 'Business Value',
    consolidatedGroup.industryAnalysis && 'Industry Analysis',
    consolidatedGroup.observations && 'Observations',
  ]
    .filter(Boolean)
    .join(' • ');

  const optionsSelected =
    consolidatedGroup.financialScorecard ||
    consolidatedGroup.profitability ||
    consolidatedGroup.cashFlow ||
    consolidatedGroup.fundingAndDebtServicing ||
    consolidatedGroup.businessValue ||
    consolidatedGroup.industryAnalysis ||
    consolidatedGroup.observations;

  const handleToggleSelectAll = useCallback(() => {
    setValue('consolidatedGroup.financialScorecard', !optionsSelected);
    setValue('consolidatedGroup.profitability', !optionsSelected);
    setValue('consolidatedGroup.cashFlow', !optionsSelected);
    setValue('consolidatedGroup.fundingAndDebtServicing', !optionsSelected);
    setValue('consolidatedGroup.businessValue', !optionsSelected);
    setValue('consolidatedGroup.industryAnalysis', !optionsSelected);
    setValue('consolidatedGroup.observations', !optionsSelected);
  }, [setValue, optionsSelected]);

  return (
    <ContentSection
      heading={'Consolidated Group'}
      subHeading={consolidatedGroupSubHeading}
      pageBreak={consolidatedGroup.pageBreak}
      enabled={consolidatedGroup.enabled}
      expanded={consolidatedGroup.expanded}
      onEnabled={(enabled) => setValue('consolidatedGroup.enabled', enabled)}
      onExpanded={(expanded) => setValue('consolidatedGroup.expanded', expanded)}
    >
      <Stack spacing={2} alignItems={'flex-start'}>
        <Button variant={'light'} color={'secondary'} onClick={handleToggleSelectAll}>
          {optionsSelected ? 'Deselect All' : 'Select All'}
        </Button>

        <LayoutGrid breakPoints={{ xs: 12, md: 6, lg: 4 }} spacing={2}>
          <ContainedCheckbox
            label={'Financial Scorecard'}
            control={control}
            name={'consolidatedGroup.financialScorecard'}
            checked={consolidatedGroup.financialScorecard}
          />

          <ContainedCheckbox
            label={'Profitability'}
            control={control}
            name={'consolidatedGroup.profitability'}
            checked={consolidatedGroup.profitability}
          />

          <ContainedCheckbox
            label={'Cash Flow'}
            control={control}
            name={'consolidatedGroup.cashFlow'}
            checked={consolidatedGroup.cashFlow}
          />

          <ContainedCheckbox
            label={'Funding and Debt Servicing'}
            control={control}
            name={'consolidatedGroup.fundingAndDebtServicing'}
            checked={consolidatedGroup.fundingAndDebtServicing}
          />

          <ContainedCheckbox
            label={'Business Value'}
            control={control}
            name={'consolidatedGroup.businessValue'}
            checked={consolidatedGroup.businessValue}
          />

          <ContainedCheckbox
            label={'Industry Analysis'}
            control={control}
            name={'consolidatedGroup.industryAnalysis'}
            checked={consolidatedGroup.industryAnalysis}
          />

          <ContainedCheckbox
            label={'Observations'}
            control={control}
            name={'consolidatedGroup.observations'}
            checked={consolidatedGroup.observations}
          />
        </LayoutGrid>

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Page break after content'}
          data-testid={'consolidatedGroup.pageBreak'}
          control={<CheckboxField control={control} name={'consolidatedGroup.pageBreak'} />}
        />
      </Stack>
    </ContentSection>
  );
};
