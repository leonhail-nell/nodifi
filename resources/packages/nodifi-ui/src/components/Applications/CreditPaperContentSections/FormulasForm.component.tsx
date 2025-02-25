import { CreditPaperContentSection } from '@/components';
import { CreditPaperContentSchemaType } from '@/schemas';
import { Box, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const FormulasForm = () => {
  const { watch, setValue } = useFormContext<CreditPaperContentSchemaType>();
  const formulas = watch('formulas');

  return (
    <CreditPaperContentSection
      heading={'Formulas'}
      enabled={formulas.enabled}
      expanded={formulas.expanded}
      onEnabled={(enabled) => setValue('formulas.enabled', enabled)}
      onExpanded={(expanded) => setValue('formulas.expanded', expanded)}
      data-testid={'credit-paper-content-section-formulas'}
    >
      <Box sx={{ mb: 2 }}>
        <Typography color={'textSecondary'}>No configuration options.</Typography>
      </Box>
    </CreditPaperContentSection>
  );
};
