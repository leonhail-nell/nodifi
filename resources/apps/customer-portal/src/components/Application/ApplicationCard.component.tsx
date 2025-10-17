import { ProductTypeIcon } from '@/constants/application';
import { Box, Card, CardActionArea, Chip, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { TypeOfEnumsApplicationsProductType } from '@nodifi/types';

type ApplicationCardProps = {
  productType?: TypeOfEnumsApplicationsProductType | null;
  loanDescription?: string[];
  loanAmount?: string;
  status?: string;
  locked?: boolean;
};

export const ApplicationCard = ({ productType, loanDescription, loanAmount, status, locked }: ApplicationCardProps) => {
  return (
    <Card elevation={8} sx={{ maxWidth: { xs: '100%', md: '412px' }, width: '100%', height: '100%' }}>
      <CardActionArea sx={{ height: '100%' }}>
        <Stack sx={{ height: '100%' }}>
          <Stack
            direction={'row'}
            alignItems={'center'}
            justifyContent={'start'}
            spacing={1}
            sx={{
              borderTopLeftRadius: 2,
              borderTopRightRadius: 2,
              paddingY: 1.5,
              paddingLeft: 3,
              paddingRight: 3,
              backgroundColor: (theme) => theme.palette.tertiary.main,
            }}
          >
            {productType && (
              <>
                {ProductTypeIcon[productType]}
                <Typography variant={'body2'}>{t(productType, { ns: 'applicationProductTypes' })}</Typography>
              </>
            )}
          </Stack>

          <Stack
            sx={{
              padding: 3,
              height: '100%',
              justifyContent: 'flex-end',
            }}
          >
            <Stack textAlign={'left'} spacing={1} alignItems={'flex-start'}>
              <Box width={'100%'}>
                {loanDescription?.map((description, index) => (
                  <Typography
                    key={index}
                    sx={{
                      textOverflow: 'ellipsis',
                      width: '100%',
                      whiteSpace: 'nowrap',
                      overflow: 'hidden',
                    }}
                  >
                    {description}
                  </Typography>
                ))}
              </Box>

              <Typography
                variant={'h3'}
                sx={{
                  textOverflow: 'ellipsis',
                  width: '100%',
                  whiteSpace: 'nowrap',
                  overflow: 'hidden',
                }}
              >
                {loanAmount ?? '$0'}
              </Typography>

              <Chip variant={'light'} color={'info'} label={status} />
            </Stack>
          </Stack>

          <Stack
            sx={{
              borderBottomLeftRadius: 2,
              borderBottomRightRadius: 2,
              paddingY: 1.5,
              textAlign: 'center',
              backgroundColor: (theme) => theme.palette.grey[300],
            }}
          >
            <Typography variant={'buttonMedium'}>{locked ? 'View Application' : 'Continue Application'}</Typography>
          </Stack>
        </Stack>
      </CardActionArea>
    </Card>
  );
};
