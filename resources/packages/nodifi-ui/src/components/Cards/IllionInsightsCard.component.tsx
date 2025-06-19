import InsightsIcon from '@mui/icons-material/Insights';
import { Button, Stack } from '@mui/material';
import { useParams } from 'react-router-dom';
import { BankStatementLogos, Modal } from '../../constants';
import { useApplicationType, useGetBankStatementInsights, useModal } from '../../hooks';
import { IllionThemeProvider } from '../../themes';
import { Logo } from '../common/Logo.component';

export const IllionInsightsCard = () => {
  const { application } = useParams();
  const [open] = useModal(Modal.IllionInsightsDrawer);
  const { isCommercial } = useApplicationType();
  const { data: insightsData, isLoading, isSuccess } = useGetBankStatementInsights(application, !!application);

  if (isCommercial || isLoading || (isSuccess && insightsData.length === 0)) return;

  return (
    <IllionThemeProvider>
      <Stack
        spacing={2}
        alignItems={'center'}
        justifyContent={'space-between'}
        flexDirection={'row'}
        sx={(theme) => ({
          border: theme.palette.primary.main,
          borderWidth: 1,
          flexGrow: 1,
          borderStyle: 'solid',
          padding: 2,
          borderRadius: 1,
        })}
      >
        <Logo
          src={BankStatementLogos.illion ?? `${import.meta.env.VITE_S3_URL}/img/no-image.png`}
          alt={'Illion Insights'}
          flexGrow={1}
          maxWidth={136}
          maxHeight={32}
        />

        <Stack flexDirection={'row'} alignItems={'center'} spacing={2}>
          <Button
            variant="light"
            color="primary"
            startIcon={<InsightsIcon />}
            onClick={open}
            sx={{ whiteSpace: 'nowrap' }}
          >
            Illion Insights
          </Button>
        </Stack>
      </Stack>
    </IllionThemeProvider>
  );
};
