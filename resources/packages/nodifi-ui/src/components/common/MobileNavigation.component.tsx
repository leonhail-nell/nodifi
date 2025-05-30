import { Close } from '@mui/icons-material';
import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import Menu from '@mui/icons-material/Menu';
import { Box, IconButton, Stack, Typography } from '@mui/material';
import { useState } from 'react';
import { Link } from 'react-router-dom';
import { EasingValue } from '../../constants';
import { useRouteMatch } from '../../hooks/useRouteMatch';
import { MainNavigationProps } from './MainNavigation.component';
import { Motion } from './Motion';

export const MobileNavigation = ({ logos, pattern, items, onLogout }: MainNavigationProps) => {
  const [isOpen, setIsOpen] = useState(false);
  const { routeMatch: currentPage } = useRouteMatch(items.map((item) => item.route));

  return (
    <Stack width={'100%'}>
      <Stack
        direction={'row'}
        justifyContent={'space-between'}
        alignItems={'center'}
        paddingY={1}
        paddingX={1.5}
        position={'fixed'}
        width={'100%'}
        bgcolor={(theme) => theme.palette.common.white}
      >
        <IconButton onClick={() => setIsOpen((prev) => !prev)}>
          <Menu fontSize={'medium'} color={'primary'} />
        </IconButton>

        <Box component="img" src={logos.large.dark} alt={'sidebar-logo'} maxHeight={'32px'} />
      </Stack>

      <Motion
        key={'sidebar-grow'}
        type={'grow'}
        value={'100vh'}
        ease={EasingValue.Linear}
        animate={isOpen}
        initial={{
          height: '0px',
          width: '100%',
          overflow: 'hidden',
          position: 'fixed',
          top: 0,
          left: 0,
          zIndex: 1050,
        }}
      >
        <Stack
          height={'100vh'}
          width={'100%'}
          sx={{
            background: `url(${pattern})`,
            position: 'relative',
            '&::before': {
              content: '""',
              position: 'absolute',
              top: 0,
              left: 0,
              right: 0,
              bottom: 0,
              background: 'linear-gradient(to bottom, #041817, #073433)',
              borderRadius: 'inherit',
              zIndex: -1,
            },
          }}
        >
          <Stack direction={'row'} alignItems={'center'} paddingY={4} paddingX={1.5}>
            <IconButton onClick={() => setIsOpen((prev) => !prev)}>
              <Close fontSize={'large'} sx={{ color: 'mistyrose' }} />
            </IconButton>

            <Stack width={'100%'} alignItems={'center'} marginLeft={'-36px'}>
              <Box
                component={'img'}
                justifySelf={'center'}
                src={logos.large.light}
                alt={'sidebar-logo'}
                maxHeight={'40px'}
                maxWidth={'125px'}
              />
            </Stack>
          </Stack>

          <Stack sx={{ paddingX: 4, paddingBottom: 3, overflowY: 'auto' }} flexGrow={1}>
            <Stack spacing={2} flexGrow={1}>
              {items?.map((item) => (
                <Link key={item.label} to={item.route} onClick={() => setIsOpen(false)}>
                  <Stack
                    direction={'row'}
                    spacing={2}
                    sx={(theme) => ({
                      p: 2,
                      borderRadius: 1,
                      backgroundColor: currentPage === item.route ? theme.palette.primary.main : 'transparent',
                      color: currentPage === item.route ? theme.palette.primary.contrastText : '#ffffff',
                      alignItems: 'center',
                      justifyContent: 'start',
                      transition: 'all 0.1s ease-in-out',
                      '&:hover': {
                        backgroundColor: theme.palette.primary.main,
                        color: theme.palette.primary.contrastText,
                      },
                    })}
                  >
                    <item.icon />

                    <Typography variant={'h6'} sx={{ lineHeight: 0 }}>
                      {item.label}
                    </Typography>
                  </Stack>
                </Link>
              ))}
            </Stack>

            {onLogout && (
              <Link to={''} onClick={onLogout}>
                <Stack
                  component={'div'}
                  spacing={2}
                  padding={2}
                  direction={'row'}
                  sx={(theme) => ({
                    p: 2,
                    borderRadius: 1,
                    backgroundColor: 'transparent',
                    color: '#ffffff',
                    alignItems: 'center',
                    justifyContent: 'start',
                    transition: 'all 0.1s ease-in-out',
                    '&:hover': {
                      backgroundColor: theme.palette.primary.main,
                      color: theme.palette.primary.contrastText,
                    },
                  })}
                  onClick={onLogout}
                >
                  <LogoutOutlinedIcon />

                  <Typography variant={'h6'} color={'#ffffff'}>
                    Sign Out
                  </Typography>
                </Stack>
              </Link>
            )}
          </Stack>
        </Stack>
      </Motion>
    </Stack>
  );
};
