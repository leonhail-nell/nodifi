import { Button, FormControlLabel, Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useFieldArray, useFormContext, useWatch } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContentSection } from '../ContentSection.component';

export const BusinessDetailsForm = ({ isPrimaryBorrowerBusiness = true }: { isPrimaryBorrowerBusiness?: boolean }) => {
  const { control, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const { fields: businesses } = useFieldArray({
    control,
    name: 'businessDetails.businesses',
  });

  const { fields: people } = useFieldArray({
    control,
    name: 'businessDetails.people',
  });

  const businessDetails = useWatch({ control, name: 'businessDetails' });

  const businessDetailsSubHeading = useMemo(
    () =>
      businessDetails?.businesses
        ?.concat(businessDetails?.people || [])
        ?.filter((business) => business.details || business.financialAnalysis || business.financialScorecard)
        .map((business) => business.name)
        .join(' • '),
    [businessDetails?.businesses, businessDetails?.people]
  );

  const optionsSelected = useMemo(
    () =>
      businessDetails?.businesses?.some(
        (business) => business.details || business.financialScorecard || business.financialAnalysis
      ) ||
      businessDetails?.people?.some(
        (person) => person.details || person.financialScorecard || person.financialAnalysis
      ),
    [businessDetails?.businesses, businessDetails?.people]
  );

  const handleToggleSelectAllBusinesses = useCallback(() => {
    businesses?.map((_, index) => {
      setValue(`businessDetails.businesses.${index}.details`, !optionsSelected);
      setValue(`businessDetails.businesses.${index}.financialScorecard`, !optionsSelected);
      setValue(`businessDetails.businesses.${index}.financialAnalysis`, !optionsSelected);
    });
    people?.map((_, index) => {
      setValue(`businessDetails.people.${index}.details`, !optionsSelected);
      setValue(`businessDetails.people.${index}.financialScorecard`, !optionsSelected);
      setValue(`businessDetails.people.${index}.financialAnalysis`, !optionsSelected);
    });
  }, [businesses, people, setValue, optionsSelected]);

  return (
    <ContentSection
      heading={'Details'}
      subHeading={businessDetailsSubHeading}
      pageBreak={businessDetails.pageBreak}
      enabled={businessDetails.enabled}
      expanded={businessDetails.expanded}
      onEnabled={(enabled) => setValue('businessDetails.enabled', enabled)}
      onExpanded={(expanded) => setValue('businessDetails.expanded', expanded)}
    >
      <Stack spacing={2} alignItems={'flex-start'} mb={2}>
        <Button variant={'light'} color={'secondary'} onClick={handleToggleSelectAllBusinesses}>
          {optionsSelected ? 'Deselect All' : 'Select All'}
        </Button>

        <Stack spacing={2} flexDirection={isPrimaryBorrowerBusiness ? 'column' : 'column-reverse'} width={'100%'}>
          {businesses?.length > 0 && (
            <Stack spacing={2}>
              <Typography variant={'h6'}>Organisations</Typography>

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
                        <CheckboxField
                          control={control}
                          name={`businessDetails.businesses.${index}.financialScorecard`}
                        />
                      }
                    />
                    <FormControlLabel
                      label={'Financial Analysis'}
                      data-testid={`businessDetails.businesses${index}`}
                      control={
                        <CheckboxField
                          control={control}
                          name={`businessDetails.businesses.${index}.financialAnalysis`}
                        />
                      }
                    />
                  </Stack>
                </Stack>
              ))}
            </Stack>
          )}

          {people?.length > 0 && (
            <Stack spacing={2}>
              <Typography variant={'h6'}>Individuals</Typography>

              {people.map((person, index) => (
                <Stack key={index} width={'100%'}>
                  <Typography variant="h6" gutterBottom>
                    {person.name}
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
                      data-testid={`businessDetails.people${index}`}
                      control={<CheckboxField control={control} name={`businessDetails.people.${index}.details`} />}
                    />
                    <FormControlLabel
                      label={'Financial Scorecard'}
                      data-testid={`businessDetails.people${index}`}
                      control={
                        <CheckboxField control={control} name={`businessDetails.people.${index}.financialScorecard`} />
                      }
                    />
                    <FormControlLabel
                      label={'Financial Analysis'}
                      data-testid={`businessDetails.people${index}`}
                      control={
                        <CheckboxField control={control} name={`businessDetails.people.${index}.financialAnalysis`} />
                      }
                    />
                  </Stack>
                </Stack>
              ))}
            </Stack>
          )}
        </Stack>
      </Stack>

      <FormControlLabel
        label={'Page break after content'}
        data-testid={'businessDetails.pageBreak'}
        control={<CheckboxField control={control} name={'businessDetails.pageBreak'} />}
      />
    </ContentSection>
  );
};
