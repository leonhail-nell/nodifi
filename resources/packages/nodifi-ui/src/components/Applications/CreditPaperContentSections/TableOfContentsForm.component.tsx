import { FormControlLabel } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { ContentSection } from '../ContentSection.component';

export const TableOfContentsForm = () => {
  const { control, watch, setValue } = useFormContext<CreditPaperContentSchemaType>();

  const tableOfContents = watch('tableOfContents');

  return (
    <ContentSection
      heading={'Table of Contents'}
      pageBreak={tableOfContents.pageBreak}
      enabled={tableOfContents.enabled}
      expanded={tableOfContents.expanded}
      onEnabled={(enabled) => setValue('tableOfContents.enabled', enabled)}
      onExpanded={(expanded) => setValue('tableOfContents.expanded', expanded)}
    >
      <FormControlLabel
        sx={{ marginRight: 3, marginLeft: 0 }}
        label={'Page break after content'}
        data-testid={'tableOfContents.pageBreak'}
        control={<CheckboxField control={control} name={'tableOfContents.pageBreak'} />}
      />
    </ContentSection>
  );
};
