import Sync from '@mui/icons-material/Sync';
import { Box, IconButton, Stack, Typography } from '@mui/material';
import { useSimpleKYCContext } from '../../providers/SimpleKYCProvider';
import { Motion } from '../common/Motion';

export const SimpleKYCLoadingScreen = () => {
  const { selectedEntity } = useSimpleKYCContext();

  return (
    <Stack sx={{ height: 'calc(100vh - 40px)' }} justifyContent="center" alignContent={'center'} textAlign={'center'}>
      <Stack maxWidth={628} spacing={2} paddingBottom={4.5} alignSelf={'center'} textAlign={'left'}>
        <Typography variant="h2" sx={{ fontWeight: 700 }}>
          Running Simple KYC Report
        </Typography>
        <Typography variant="h3" sx={{ color: (theme) => theme.palette.text.disabled }}>
          {selectedEntity?.entity}
        </Typography>

        <Stack direction="row" spacing={2}>
          <IconButton size="xlarge" sx={{ display: 'flex', alignItems: 'center' }}>
            <Motion type="spin" animate={true}>
              <Sync sx={{ display: 'block' }} fontSize="inherit" />
            </Motion>
          </IconButton>
          <Stack spacing={2}>
            <Box mb={1}>
              <Typography variant="body1">
                Fetching data from multiple sources, this might take a couple of minutes for larger business structures.
              </Typography>
            </Box>
            <Box>
              <Typography variant="body1">
                You can leave this screen and come back once the report has finished running.
              </Typography>
            </Box>
          </Stack>
        </Stack>
      </Stack>
    </Stack>
  );
};
