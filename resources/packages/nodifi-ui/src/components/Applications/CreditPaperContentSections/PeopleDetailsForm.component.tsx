import { Button, FormControlLabel, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContentSection } from '../ContentSection.component';

export const PeopleDetailsForm = () => {
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const { fields: people } = useFieldArray({
    control,
    name: 'peopleDetails.people',
  });

  const peopleDetails = watch('peopleDetails');

  const peopleDetailsSubHeading = peopleDetails?.people
    ?.filter(
      (person) =>
        person.personalDetails ||
        person.idInformation ||
        person.creditInformation ||
        person.addressHistory ||
        person.assetsAndLiabilities ||
        person.incomes ||
        person.generalExpenses
    )
    .map((person) => person.name)
    .join(' • ');

  const optionsSelected = peopleDetails?.people?.some(
    (person) =>
      person.personalDetails ||
      person.idInformation ||
      person.creditInformation ||
      person.addressHistory ||
      person.assetsAndLiabilities ||
      person.incomes ||
      person.generalExpenses
  );

  const handleToggleSelectAll = useCallback(() => {
    people?.map((_, index) => {
      setValue(`peopleDetails.people.${index}.personalDetails`, !optionsSelected);
      setValue(`peopleDetails.people.${index}.idInformation`, !optionsSelected);
      setValue(`peopleDetails.people.${index}.creditInformation`, !optionsSelected);
      setValue(`peopleDetails.people.${index}.addressHistory`, !optionsSelected);
      setValue(`peopleDetails.people.${index}.assetsAndLiabilities`, !optionsSelected);
      setValue(`peopleDetails.people.${index}.incomes`, !optionsSelected);
      setValue(`peopleDetails.people.${index}.generalExpenses`, !optionsSelected);
    });
  }, [setValue, optionsSelected, people]);

  return (
    <ContentSection
      heading={'People Details'}
      subHeading={peopleDetailsSubHeading}
      pageBreak={peopleDetails.pageBreak}
      enabled={peopleDetails.enabled}
      expanded={peopleDetails.expanded}
      onEnabled={(enabled) => setValue('peopleDetails.enabled', enabled)}
      onExpanded={(expanded) => setValue('peopleDetails.expanded', expanded)}
    >
      <Stack spacing={2} alignItems={'flex-start'} mb={2}>
        <Button variant={'light'} color={'secondary'} onClick={handleToggleSelectAll}>
          {optionsSelected ? 'Deselect All' : 'Select All'}
        </Button>

        {people.map((person, index) => (
          <Stack key={index} width={'100%'}>
            <Typography variant="h6" gutterBottom>
              {person.name}
            </Typography>
            <Stack
              direction={'row'}
              spacing={0.5}
              alignItems={'flex-start'}
              flexWrap={'wrap'}
              width={'100%'}
              sx={(theme) => ({
                backgroundColor: theme.palette.grey[50],
                px: 2,
                borderRadius: 1,
              })}
            >
              <FormControlLabel
                label={'Personal Details'}
                data-testid={`peopleDetails.people${index}`}
                control={<CheckboxField control={control} name={`peopleDetails.people.${index}.personalDetails`} />}
              />
              <FormControlLabel
                label={'ID Information'}
                data-testid={`peopleDetails.people${index}`}
                control={<CheckboxField control={control} name={`peopleDetails.people.${index}.idInformation`} />}
              />
              <FormControlLabel
                label={'Credit Information'}
                data-testid={`peopleDetails.people${index}`}
                control={<CheckboxField control={control} name={`peopleDetails.people.${index}.creditInformation`} />}
              />
              <FormControlLabel
                label={'Address History'}
                data-testid={`peopleDetails.people${index}`}
                control={<CheckboxField control={control} name={`peopleDetails.people.${index}.addressHistory`} />}
              />
              <FormControlLabel
                label={'Asset and Liabilities'}
                data-testid={`peopleDetails.people${index}`}
                control={
                  <CheckboxField control={control} name={`peopleDetails.people.${index}.assetsAndLiabilities`} />
                }
              />
              <FormControlLabel
                label={'Incomes'}
                data-testid={`peopleDetails.people${index}`}
                control={<CheckboxField control={control} name={`peopleDetails.people.${index}.incomes`} />}
              />
              <FormControlLabel
                label={'General Expenses'}
                data-testid={`peopleDetails.people${index}`}
                control={<CheckboxField control={control} name={`peopleDetails.people.${index}.generalExpenses`} />}
              />
            </Stack>
          </Stack>
        ))}
      </Stack>

      <FormControlLabel
        label={'Page break after content'}
        data-testid={'businessDetails.pageBreak'}
        control={<CheckboxField control={control} name={'peopleDetails.pageBreak'} />}
      />
    </ContentSection>
  );
};
