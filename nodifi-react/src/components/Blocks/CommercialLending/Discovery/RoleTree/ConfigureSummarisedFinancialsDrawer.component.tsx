import { Checkbox, FormControlLabel, Radio, RadioGroup, Stack, Typography } from '@mui/material';

import { BaseDrawer } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';

export const ConfigureSummarisedFinancialsDrawer = () => {
  const [, close, isOpen] = useModal(Modal.ConfigureSummarisedFinancials);
  // TODO: Add hook to persist summarised financials config

  // TODO: Add hook to get all application business with the below data
  const businesses = [
    {
      name: 'Wine Brothers',
      kind: 'Partnership',
      hasScorecard: true,
    },
    {
      name: 'Wine Brothers Trust',
      kind: 'Trust',
      hasScorecard: false,
    },
    {
      name: 'Grapes Co.',
      kind: 'Company',
      hasScorecard: true,
    },
  ];

  return (
    <BaseDrawer
      title={'Configure Summarised Financials'}
      open={isOpen}
      onClose={close}
      primaryAction={{
        text: 'Save',
        onClick: () => console.log('save'),
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
    >
      <Stack spacing={3}>
        <Stack spacing={2}>
          <Typography id="method-radio-buttons" variant="h6">
            Method
          </Typography>

          <RadioGroup
            aria-labelledby="method-radio-buttons-label"
            defaultValue="auto-populate"
            name="method-radio-buttons-group"
          >
            <Stack spacing={2}>
              <FormControlLabel
                value="auto-populate"
                control={<Radio />}
                label={
                  <Stack>
                    <Typography variant="body2">Automatically Populate Data</Typography>
                    <Typography>
                      Select which businesses to use and automatically merge their financial scorecards. Financial data
                      is kept up to date when a business’ individual financial scorecard is updated.
                    </Typography>
                  </Stack>
                }
              />

              <FormControlLabel
                value="manual-entry"
                control={<Radio />}
                label={
                  <Stack>
                    <Typography variant="body2">Manually Input Data</Typography>
                    <Typography>Enter custom summarised financial data for the consolidated lending group.</Typography>
                  </Stack>
                }
              />
            </Stack>
          </RadioGroup>
        </Stack>

        <Stack spacing={2}>
          <Typography variant="h6">Select Businesses</Typography>

          <Stack spacing={1}>
            {businesses.map((business, index) => (
              <FormControlLabel
                key={`${business.name}-${index}`}
                control={<Checkbox />}
                label={
                  <Stack>
                    <Typography variant="body2">{business.name}</Typography>

                    <Typography>
                      {business.kind}{' '}
                      {!business.hasScorecard && (
                        <Typography component="span" sx={(theme) => ({ color: theme.palette.error.main })}>
                          (No Data)
                        </Typography>
                      )}
                    </Typography>
                  </Stack>
                }
              />
            ))}
          </Stack>
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
