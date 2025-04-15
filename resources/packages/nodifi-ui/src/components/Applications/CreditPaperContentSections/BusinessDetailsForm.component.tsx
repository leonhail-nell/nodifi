import { Button, FormControlLabel, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContentSection } from '../ContentSection.component';

export const BusinessDetailsForm = () => {
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const { fields: businesses } = useFieldArray({
    control,
    name: 'businessDetails.businesses',
  });

  const businessDetails = watch('businessDetails');

  const businessDetailsSubHeading = businessDetails?.businesses
    ?.filter((business) => business.details || business.financialAnalysis || business.financialScorecard)
    .map((business) => business.name)
    .join(' • ');

  const optionsSelected = businessDetails?.businesses?.some(
    (business) => business.details || business.financialScorecard || business.financialAnalysis
  );

  const handleToggleSelectAll = useCallback(() => {
    businesses?.map((_, index) => {
      setValue(`businessDetails.businesses.${index}.details`, !optionsSelected);
      setValue(`businessDetails.businesses.${index}.financialScorecard`, !optionsSelected);
      setValue(`businessDetails.businesses.${index}.financialAnalysis`, !optionsSelected);
    });
  }, [setValue, optionsSelected, businesses]);

  return (
    <ContentSection
      heading={'Business Details'}
      subHeading={businessDetailsSubHeading}
      pageBreak={businessDetails.pageBreak}
      enabled={businessDetails.enabled}
      expanded={businessDetails.expanded}
      onEnabled={(enabled) => setValue('businessDetails.enabled', enabled)}
      onExpanded={(expanded) => setValue('businessDetails.expanded', expanded)}
    >
      <Stack spacing={2} alignItems={'flex-start'} mb={2}>
        <Button variant={'light'} color={'secondary'} onClick={handleToggleSelectAll}>
          {optionsSelected ? 'Deselect All' : 'Select All'}
        </Button>

        {businesses.map((business, index) => (
          <Stack key={index} width={'100%'}>
            <Typography variant="h6" gutterBottom>
              {business.name}
            </Typography>
            <Stack
              direction={'row'}
              spacing={2}
              alignItems={'flex-start'}
              width={'100%'}
              sx={(theme) => ({
                backgroundColor: theme.palette.grey[50],
                px: 2,
                borderRadius: 1,
              })}
            >
              <FormControlLabel
                label={'Details'}
                data-testid={`businessDetails.businesses${index}`}
                control={<CheckboxField control={control} name={`businessDetails.businesses.${index}.details`} />}
              />
              <FormControlLabel
                label={'Financial Scorecard'}
                data-testid={`businessDetails.businesses${index}`}
                control={
                  <CheckboxField control={control} name={`businessDetails.businesses.${index}.financialScorecard`} />
                }
              />
              <FormControlLabel
                label={'Financial Analysis'}
                data-testid={`businessDetails.businesses${index}`}
                control={
                  <CheckboxField control={control} name={`businessDetails.businesses.${index}.financialAnalysis`} />
                }
              />
            </Stack>
          </Stack>
        ))}
      </Stack>

      <FormControlLabel
        label={'Page break after content'}
        data-testid={'businessDetails.pageBreak'}
        control={<CheckboxField control={control} name={'businessDetails.pageBreak'} />}
      />
    </ContentSection>
  );
};
