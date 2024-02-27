import { NavBarNodeProps } from '@/components';
import { ChevronLeft } from '@mui/icons-material';
import { Box, Stack, Typography, styled } from '@mui/material';
import { useCallback } from 'react';

const StyledStack = styled(Stack)(({ theme }) => ({
  maxWidth: '100%',
  border: theme.palette.primary.main,
  borderRadius: 4,
  borderStyle: 'solid',
  borderWidth: 2,
  backgroundColor: 'white',
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  '&:hover': {
    borderColor: theme.palette.primary.main,
    '& .corporateNodeFooter': {
      backgroundColor: theme.palette.primary.main,
    },
  },
}));

export const NavBarNode = ({
  title,
  abn,
  acn,
  mobileNumber,
  email,
  kind,
  partKindName,
  heading = false,
  ...rest
}: NavBarNodeProps) => {
  const kindName = useCallback((kind?: App.Data.KindData) => {
    if (kind?.id === '5-2') return kind.name;
    if (kind?.id === '5-3') return kind.name;
    if (kind?.id === '5-4') return kind.name;
    return undefined;
  }, []);

  return (
    <Stack
      direction={'row'}
      sx={(theme) => ({
        bgcolor: theme.palette.grey[800],
        borderRadius: 1,
      })}
      {...rest}
    >
      <Stack justifyContent={'center'} alignItems={'center'} width={40}>
        <ChevronLeft sx={{ color: 'white' }} />
      </Stack>

      <StyledStack flex={1} direction={'column'}>
        <Stack spacing={0.75} padding={1.5}>
          <Typography variant="body2" noWrap>
            {title}
          </Typography>

          {!heading && kindName(kind) && (
            <Typography fontSize={10.5} fontWeight={600} color={'#4C4C4C'} noWrap>
              {kindName(kind)}
            </Typography>
          )}

          {!heading && (
            <Stack direction={'row'} justifyContent={'space-between'} maxWidth={'100%'}>
              <Box maxWidth={'100%'}>
                {abn && (
                  <Typography fontSize={10.5} noWrap color={'#4C4C4C'}>
                    ABN: {abn}
                  </Typography>
                )}
                {acn && (
                  <Typography fontSize={10.5} noWrap color={'#4C4C4C'}>
                    ACN: {acn}
                  </Typography>
                )}
                {mobileNumber && (
                  <Typography fontSize={10.5} noWrap color={'#4C4C4C'}>
                    {mobileNumber}
                  </Typography>
                )}
                {email && (
                  <Typography fontSize={10.5} noWrap color={'#4C4C4C'}>
                    {email}
                  </Typography>
                )}
              </Box>
            </Stack>
          )}
        </Stack>

        {!heading && (
          <Stack
            className="corporateNodeFooter"
            alignItems={'center'}
            sx={(theme) => ({
              transitionDuration: `${theme.transitions.duration.short}ms`,
              transitionTimingFunction: theme.transitions.easing.easeInOut,
              paddingY: 0.5,
              backgroundColor: theme.palette.primary.main,
            })}
          >
            <Typography
              fontSize={10.5}
              fontWeight={700}
              sx={(theme) => ({
                color: theme.palette.primary.contrastText,
              })}
            >
              {partKindName}
            </Typography>
          </Stack>
        )}
      </StyledStack>
    </Stack>
  );
};
