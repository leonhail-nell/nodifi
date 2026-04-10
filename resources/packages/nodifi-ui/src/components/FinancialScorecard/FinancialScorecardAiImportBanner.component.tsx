import UploadFile from '@mui/icons-material/UploadFile';
import { Box, Button, Stack, Typography } from '@mui/material';
import { Panel } from '@nodifi/insights/src/components/AiChat/Panel.component';
import { InsightsThemeProvider } from '../../themes/insights/InsightsThemeProvider';

interface FinancialScorecardAiImportBannerProps {
  onClick: () => void;
}

export const FinancialScorecardAiImportBanner = ({ onClick }: FinancialScorecardAiImportBannerProps) => {
  return (
    <InsightsThemeProvider>
      <Panel sx={{ p: 1.5, mb: 2 }}>
        <Stack direction="row" alignItems="center" justifyContent="space-between">
          <Stack direction="row" alignItems="center" spacing={2}>
            <Box sx={{ width: '24px', height: '24px' }}>
              <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ width: '100%', height: '100%' }} />
            </Box>

            <Typography>
              <Typography component="span" variant="body2">
                Skip the manual data entry.
              </Typography>{' '}
              Upload company financials to auto-fill the financial scorecard.
            </Typography>
          </Stack>

          <Button variant="contained" startIcon={<UploadFile />} onClick={onClick}>
            Upload Financials
          </Button>
        </Stack>
      </Panel>
    </InsightsThemeProvider>
  );
};
