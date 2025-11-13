import { Box, FormControlLabel, Stack, Typography } from '@mui/material';
import { EnablementDirectIntegrationsEnumsLenderSpecificForm } from '@nodifi/types';
import { marked } from 'marked';
import { useFormContext } from 'react-hook-form';
import { CheckboxField, FieldWrapper } from '../../../../../components';
import { useLenderSpecificForm } from '../../../../../hooks';
import { PepperConsumerSchemaType } from '../../../../../schemas';

export const DisclaimersSection = () => {
  const { control, watch } = useFormContext<PepperConsumerSchemaType>();

  const terms = watch('terms');
  const { getValidation } = useLenderSpecificForm(EnablementDirectIntegrationsEnumsLenderSpecificForm.PepperConsumer);

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
      <Stack spacing={2} maxWidth={230} width={'100%'}>
        <Typography variant="h3">Disclaimers</Typography>
      </Stack>
      <Stack direction={{ sm: 'column', md: 'row' }} flexGrow={1} spacing={3}>
        {terms && (
          <FieldWrapper
            label=""
            fieldId="hasAcceptedTerms"
            error={!!getValidation('Broker Declaration')}
            errorMessage={getValidation('Broker Declaration')}
            renderField={() => (
              <FormControlLabel
                label={
                  <Box
                    dangerouslySetInnerHTML={{ __html: marked.parse(terms) }}
                    sx={{
                      whiteSpace: 'break-spaces',
                      '& > p:first-of-type': {
                        marginTop: 0,
                      },
                    }}
                  />
                }
                data-testid={`hasAcceptedTerms`}
                control={<CheckboxField control={control} name={'hasAcceptedTerms'} sx={{ alignSelf: 'start' }} />}
              />
            )}
          />
        )}
      </Stack>
    </Stack>
  );
};
