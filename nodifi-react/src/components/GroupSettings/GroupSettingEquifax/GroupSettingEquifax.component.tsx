import { LoadingButton } from '@mui/lab';
import { Box, Chip, Stack, Typography } from '@mui/material';

export const GroupSettingEquifax = ({
  enabled,
  saving,
  onEnable,
  onDisable,
}: {
  enabled: boolean;
  saving: boolean;
  onEnable: () => void;
  onDisable: () => void;
}) => {
  return (
    <Stack spacing={3}>
      <Stack spacing={2}>
        <Box>
          <Chip
            size="small"
            sx={(theme) => ({
              backgroundColor: enabled ? theme.palette.success.lighter : theme.palette.error.lighter,
              color: enabled ? theme.palette.success.main : theme.palette.error.main,
            })}
            label={enabled ? 'Enabled' : 'Disabled'}
          />
        </Box>
        <Typography>
          Gain access to a variety of Equifax tools within your portal such as Score Seeker, Equifax Apply and Equifax
          Commercial Apply to speed up your daily workflow. These tools allow you to get details on an individuals
          credit scores and credit information for both consumer and commercial applications.
        </Typography>
        <Stack>
          <Typography variant={'body2'}>Pricing</Typography>
          <Typography>
            By enabling the Equifax report integration you agree to being charged for each report run and the individual
            report pricing.
          </Typography>
        </Stack>
      </Stack>
      <Stack direction={'row'} justifyContent={'flex-end'}>
        {enabled ? (
          <LoadingButton variant={'contained'} loading={saving} color={'error'} onClick={onDisable}>
            Disable Equifax Reports
          </LoadingButton>
        ) : (
          <LoadingButton
            variant={'contained'}
            loading={saving}
            color={'success'}
            sx={(theme) => ({ color: theme.palette.grey[0] })}
            onClick={onEnable}
          >
            Enable Equifax Reports
          </LoadingButton>
        )}
      </Stack>
    </Stack>
  );
};
