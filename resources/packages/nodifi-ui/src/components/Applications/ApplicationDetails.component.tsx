import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { useParams } from 'react-router-dom';
import { useApplication } from '../../hooks';

export const ApplicationDetails = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);

  if (!applicationData?.applicationType) {
    return null;
  }

  return (
    <Stack spacing={0.8} direction={'row'} alignItems={'center'} flexWrap={'wrap'}>
      <Typography variant="h6" sx={{ color: (theme) => theme.palette.text.secondary }}>
        {t(`${applicationData?.applicationType}.type`, { ns: 'enablementApplicationType' })}
      </Typography>
      <Typography
        variant="h6"
        fontWeight={400}
        sx={{ color: (theme) => theme.palette.text.secondary, lineHeight: 0.5 }}
      >
        {applicationData?.isCoPilot
          ? t('headerDescription', { ns: 'enablementCoPilot' })
          : t(`${applicationData?.applicationType}.description`, { ns: 'enablementApplicationType' })}
      </Typography>
    </Stack>
  );
};
