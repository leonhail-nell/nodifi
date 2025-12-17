import { Button, FormControlLabel, Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useFieldArray, useFormContext, useWatch } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContainedCheckbox } from '../../Forms/ContainedCheckBox.component';
import { ContentSection } from '../ContentSection.component';

export const BusinessStructureTreeForm = ({
  isPrimaryBorrowerBusiness = true,
}: {
  isPrimaryBorrowerBusiness?: boolean;
}) => {
  const { control, setValue, getValues } = useFormContext<CreditPaperContentSchemaType>();

  const { fields: structures } = useFieldArray({
    control,
    name: 'businessStructureTree.structures',
  });

  const { fields: personStructures } = useFieldArray({
    control,
    name: 'businessStructureTree.personStructures',
  });

  const businessStructureTree = useWatch({
    control,
    name: 'businessStructureTree',
  });

  const businessStructureTreeSubHeading = useMemo(
    () =>
      (businessStructureTree?.structures ?? [])
        ?.concat(businessStructureTree?.personStructures ?? [])
        ?.map((structure) => (structure.enabled ? structure.name : false))
        .filter(Boolean)
        .join(' • '),
    [businessStructureTree?.structures, businessStructureTree?.personStructures]
  );

  const optionsSelected = useMemo(
    () =>
      businessStructureTree?.structures?.some((structure) => structure.enabled) ||
      businessStructureTree?.personStructures?.some((structure) => structure.enabled),
    [businessStructureTree?.structures, businessStructureTree?.personStructures]
  );

  const handleToggleSelectAll = useCallback(() => {
    structures?.map((_, index) => {
      setValue(`businessStructureTree.structures.${index}.enabled`, !optionsSelected);
    });
    personStructures?.map((_, index) => {
      setValue(`businessStructureTree.personStructures.${index}.enabled`, !optionsSelected);
    });
  }, [structures, personStructures, setValue, optionsSelected]);

  return (
    <ContentSection
      heading={'Structure Trees'}
      subHeading={businessStructureTreeSubHeading}
      pageBreak={businessStructureTree?.pageBreak}
      enabled={businessStructureTree?.enabled}
      expanded={businessStructureTree?.expanded}
      onEnabled={(enabled) => {
        setValue('businessStructureTree.enabled', enabled);
      }}
      onExpanded={(expanded) => {
        setValue('businessStructureTree.expanded', expanded);
      }}
    >
      <Stack spacing={2} alignItems={'flex-start'}>
        <Button variant={'light'} color={'secondary'} onClick={handleToggleSelectAll}>
          {optionsSelected ? 'Deselect All' : 'Select All'}
        </Button>

        <Stack spacing={2} width={'100%'} flexDirection={isPrimaryBorrowerBusiness ? 'column' : 'column-reverse'}>
          {structures?.length > 0 && (
            <Stack spacing={2}>
              <Typography variant={'h6'}>Organisations</Typography>

              {structures?.map((structure, index) => (
                <ContainedCheckbox
                  key={index}
                  label={structure.name}
                  control={control}
                  name={`businessStructureTree.structures.${index}.enabled`}
                  checked={getValues(`businessStructureTree.structures.${index}.enabled`)}
                />
              ))}
            </Stack>
          )}

          {personStructures?.length > 0 && (
            <Stack spacing={2}>
              <Typography variant={'h6'}>Individuals</Typography>

              {personStructures?.map((structure, index) => (
                <ContainedCheckbox
                  key={index}
                  label={structure.name}
                  control={control}
                  name={`businessStructureTree.personStructures.${index}.enabled`}
                  checked={getValues(`businessStructureTree.personStructures.${index}.enabled`)}
                />
              ))}
            </Stack>
          )}
        </Stack>

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Page break after content'}
          data-testid={'businessStructureTree.pageBreak'}
          control={<CheckboxField control={control} name={'businessStructureTree.pageBreak'} />}
        />
      </Stack>
    </ContentSection>
  );
};
