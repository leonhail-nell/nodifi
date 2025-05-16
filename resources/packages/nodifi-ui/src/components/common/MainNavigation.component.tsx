import ChevronRightIcon from '@mui/icons-material/ChevronRight';
import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import { Box, IconButton, Stack, styled, SvgIcon, Typography, useMediaQuery } from '@mui/material';
import { useState } from 'react';
import { Link } from 'react-router-dom';
import { EasingValue } from '../../constants';
import { useRouteMatch } from '../../hooks';
import { Motion } from './Motion';

const StyledIconButton = styled(IconButton)(({ theme }) => ({
  p: 0,
  minWidth: '0',
  width: '46px',
  height: '46px',
  alignItems: 'center',
  zIndex: 100,
  justifyContent: 'center',
  borderRadius: '50%',
  color: theme.palette.primary.main,
  backgroundColor: theme.palette.grey[50],
  '&:hover': {
    backgroundColor: theme.palette.grey[50],
  },
}));

interface MainNavigationProps {
  logos: {
    small: string;
    large: string;
  };
  items: {
    route: string;
    label: string;
    icon: typeof SvgIcon;
  }[];
  onLogout?: () => void;
}

export const MainNavigation = ({ logos, items, onLogout }: MainNavigationProps) => {
  const [isOpen, setIsOpen] = useState(false);
  const { routeMatch: currentPage } = useRouteMatch(items.map((page) => page.route));
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  console.log('isMobile', isMobile);

  return (
    <>
      <Motion type="fade" value={isOpen ? 1 : 0} animate={isOpen && !isLargeOrLarger} initial={{ opacity: 0 }}>
        <Stack
          component={'div'}
          sx={{
            position: 'fixed',
            width: '100%',
            height: '100%',
            backgroundColor: `rgba(0,0,0,0.5)`,
            pointerEvents: isOpen ? 'click' : 'none',
          }}
          onClick={() => setIsOpen(false)}
        />
      </Motion>

      <Motion
        key={'sidebar-stretch'}
        type={'stretch'}
        value={isOpen ? 380 : 0}
        ease={EasingValue.Spring}
        animate={isOpen && isLargeOrLarger}
        initial={{ width: 78 }}
      >
        <Stack direction={'row'} sx={{ height: '100vh', position: 'fixed', width: '78px' }}>
          <Stack
            flexGrow={1}
            sx={(theme) => ({
              p: 2,
              backgroundColor: theme.palette.primary.main,
              alignItems: 'center',
              justifyContent: 'start',
            })}
            spacing={4}
          >
            <Stack width={'100%'}>
              <Box
                component="img"
                src={logos.small}
                alt={'sidebar-logo'}
                width={'100%'}
                sx={{ opacity: isOpen ? 0 : 1, transition: 'all 0.1s ease-in-out' }}
              />
            </Stack>

            <StyledIconButton onClick={() => setIsOpen((prev) => !prev)}>
              <Motion
                key={'sidebar-button'}
                type={'rotate'}
                animate={isOpen}
                style={{ display: 'flex', justifyContent: 'center' }}
              >
                <ChevronRightIcon sx={{ alignSelf: 'auto', justifySelf: 'center' }} />
              </Motion>
            </StyledIconButton>
          </Stack>
          <Motion
            key={'sidebar-slide'}
            type={'slide'}
            value={isOpen ? 385 : 0}
            direction={'right'}
            ease={EasingValue.Spring}
            animate={isOpen}
            initial={{ x: '0px' }}
          >
            <Stack sx={{ p: 2, marginLeft: '-440px', height: '100%' }}>
              <Stack
                sx={{
                  background: 'linear-gradient(to bottom, #041817, #073433)',
                  width: '340px',
                  height: '100%',
                  borderRadius: 2,
                  p: 6,
                  py: 8,
                }}
                spacing={8}
              >
                <Box component="img" src={logos.large} alt={'sidebar-logo'} maxWidth={'180px'} />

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
                    <Stack component={'div'} spacing={2} direction={'row'} sx={{ color: '#ffffff' }} onClick={onLogout}>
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
      </Motion>
    </>
  );
};
