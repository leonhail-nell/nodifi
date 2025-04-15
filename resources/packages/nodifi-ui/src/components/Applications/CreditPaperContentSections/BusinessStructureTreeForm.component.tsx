import { Button, FormControlLabel, Stack } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContainedCheckbox } from '../../Forms/ContainedCheckBox.component';
import { ContentSection } from '../ContentSection.component';

export const BusinessStructureTreeForm = () => {
  const { control, watch, setValue, getValues } = useFormContext<CreditPaperContentSchemaType>();

  const { fields: structures } = useFieldArray({
    control,
    name: 'businessStructureTree.structures',
  });

  const businessStructureTree = watch('businessStructureTree');

  const businessStructureTreeSubHeading = businessStructureTree.structures
    ?.map((structure) => (structure.enabled ? structure.name : false))
    .filter(Boolean)
    .join(' • ');

  const optionsSelected = businessStructureTree?.structures?.some((structure) => structure.enabled);

  const handleToggleSelectAll = useCallback(() => {
    structures?.map((_, index) => {
      setValue(`businessStructureTree.structures.${index}.enabled`, !optionsSelected);
    });
  }, [setValue, optionsSelected, structures]);

  return (
    <ContentSection
      heading={'Business Structure Tree'}
      subHeading={businessStructureTreeSubHeading}
      pageBreak={businessStructureTree.pageBreak}
      enabled={businessStructureTree.enabled}
      expanded={businessStructureTree.expanded}
      onEnabled={(enabled) => setValue('businessStructureTree.enabled', enabled)}
      onExpanded={(expanded) => setValue('businessStructureTree.expanded', expanded)}
    >
      <Stack spacing={2} alignItems={'flex-start'}>
        <Button variant={'light'} color={'secondary'} onClick={handleToggleSelectAll}>
          {optionsSelected ? 'Deselect All' : 'Select All'}
        </Button>

        <Stack spacing={2} width={'100%'}>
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
