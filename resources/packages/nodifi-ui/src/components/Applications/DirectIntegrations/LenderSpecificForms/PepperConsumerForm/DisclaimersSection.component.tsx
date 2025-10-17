import { Box, FormControlLabel, Stack, Typography } from '@mui/material';
import { marked } from 'marked';
import { useFormContext } from 'react-hook-form';
import { CheckboxField } from '../../../../../components';
import { PepperConsumerSchemaType } from '../../../../../schemas/LenderSpecificData.schema';

export const DisclaimersSection = () => {
  const { control, watch } = useFormContext<PepperConsumerSchemaType>();

  const terms = watch('terms');

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
      <Stack spacing={2} maxWidth={230} width={'100%'}>
        <Typography variant="h3">Disclaimers</Typography>
      </Stack>
      <Stack direction={{ sm: 'column', md: 'row' }} flexGrow={1} spacing={3}>
        {terms && (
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
      </Stack>
    </Stack>
  );
};
