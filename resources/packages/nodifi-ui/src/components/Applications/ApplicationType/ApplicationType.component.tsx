import { TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';
import { Stack, Typography } from '@mui/material';
import { t } from 'i18next';

export interface ApplicationTypeProps {
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null;
}

export const ApplicationType = ({ applicationType }: ApplicationTypeProps) => {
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
        {t(`${applicationType}.description`, { ns: 'enablementApplicationType' })}
      </Typography>
    </Stack>
  );
};
