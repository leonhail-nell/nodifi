import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { TypeOfNodifiEnumValuesApplicationType } from '@nodifi/types';

export interface ApplicationTypeProps {
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null;
  isCoPilot?: boolean;
}

export const ApplicationType = ({ applicationType, isCoPilot = false }: ApplicationTypeProps) => {
  if (!applicationType) {
    return <></>;
  }

  return (
    <Stack
      mt={{
        xs: 2,
        md: 0,
      }}
      spacing={1}
      direction={'row'}
      alignItems={'center'}
      flexWrap={'wrap'}
    >
      <Typography variant="h3" sx={{ color: (theme) => theme.palette.text.secondary }}>
        {t(`${applicationType}.type`, { ns: 'enablementApplicationType' })}
      </Typography>
      <Typography variant="h4" fontWeight={400} sx={{ color: (theme) => theme.palette.text.secondary }}>
        {isCoPilot
          ? t('headerDescription', { ns: 'enablementCoPilot' })
          : t(`${applicationType}.description`, { ns: 'enablementApplicationType' })}
      </Typography>
    </Stack>
  );
};
