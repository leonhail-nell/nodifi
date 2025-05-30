import ChevronRightIcon from '@mui/icons-material/ChevronRight';
import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import { Box, IconButton, Stack, styled, Typography, useMediaQuery } from '@mui/material';
import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { EasingValue } from '../../constants';
import { useRouteMatch } from '../../hooks/useRouteMatch';
import { MainNavigationProps } from './MainNavigation.component';
import { Motion } from './Motion';

interface StyledIconButtonProps {
  isLargeOrLarger?: boolean;
}

const StyledIconButton = styled(IconButton, {
  shouldForwardProp: (prop) => prop !== 'isLargeOrLarger',
})<StyledIconButtonProps>(({ theme, isLargeOrLarger }) => ({
  p: 0,
  minWidth: '0',
  width: isLargeOrLarger ? '46px' : '34px',
  height: isLargeOrLarger ? '46px' : '34px',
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

export const DesktopNavigation = ({ logos, pattern, items, onLogout }: MainNavigationProps) => {
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));
  const [isOpen, setIsOpen] = useState(isLargeOrLarger ? true : false);
  const { routeMatch: currentPage } = useRouteMatch(items.map((item) => item.route));

  const navigationWidth = useMemo(() => (isLargeOrLarger ? 340 : 230), [isLargeOrLarger]);
  const navigationSlideAnimation = useMemo(() => (isOpen ? 385 : 0), [isOpen]);
  const navigationPadding = useMemo(() => (isLargeOrLarger ? { x: 5, y: 8 } : { x: 2, y: 4.5 }), [isLargeOrLarger]);
  const sidebarWidth = useMemo(() => (isLargeOrLarger ? 78 : 43), [isLargeOrLarger]);
  const navigationBuffer = useMemo(() => (isLargeOrLarger ? '-440px' : '-425px'), [isLargeOrLarger]);
  const sidebarStretchAnimationValue = useMemo(() => (isLargeOrLarger ? 380 : 43), [isLargeOrLarger]);

  return (
    <>
      {!isLargeOrLarger && (
        <Motion type="fade" value={1} animate={isOpen} initial={{ opacity: 0 }}>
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
      )}

      <Motion
        key={'sidebar-stretch'}
        type={'stretch'}
        value={sidebarStretchAnimationValue}
        ease={EasingValue.Spring}
        animate={isOpen}
        initial={{ width: sidebarWidth }}
      >
        <Stack
          direction={'row'}
          sx={{ height: '100vh', position: 'fixed', width: sidebarWidth, transition: 'width 0.1s ease-in-out' }}
        >
          <Stack
            flexGrow={1}
            sx={(theme) => ({
              p: isLargeOrLarger ? 2 : 1,
              backgroundColor: theme.palette.primary.main,
              alignItems: 'center',
              justifyContent: 'start',
            })}
            spacing={isLargeOrLarger ? 4 : 2}
          >
            <Stack width={'100%'}>
              <Box
                component="img"
                src={logos.small.dark}
                alt={'sidebar-logo'}
                width={'100%'}
                sx={{ opacity: isOpen ? 0 : 1, transition: 'all 0.1s ease-in-out' }}
              />
            </Stack>

            <StyledIconButton onClick={() => setIsOpen((prev) => !prev)} isLargeOrLarger={isLargeOrLarger}>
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
            key={'navigation-slide'}
            type={'slide'}
            value={navigationSlideAnimation}
            direction={'right'}
            ease={EasingValue.Spring}
            animate={isOpen}
            initial={{ x: '0px' }}
          >
            <Stack sx={{ p: 2, marginLeft: navigationBuffer, height: '100%' }}>
              <Stack
                sx={{
                  background: `url(${pattern})`,
                  position: 'relative',
                  width: navigationWidth,
                  transition: 'width 0.1s ease-in-out',
                  height: '100%',
                  borderRadius: 2,
                  px: navigationPadding.x,
                  py: navigationPadding.y,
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
                spacing={isLargeOrLarger ? 8 : 4}
              >
                <Box
                  component="img"
                  src={logos.large.light}
                  alt={'sidebar-logo'}
                  maxWidth={isLargeOrLarger ? 198 : 155}
                  alignSelf={'flex-start'}
                  ml={2}
                />

                <Stack spacing={1.5} flexGrow={1} sx={{ overflowY: 'auto' }}>
                  {items?.map((item) => (
                    <Link key={item.label} to={item.route} onClick={() => !isLargeOrLarger && setIsOpen(false)}>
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
                        <Typography variant={'h6'} sx={{ fontSize: isLargeOrLarger ? 16 : 14, lineHeight: 0 }}>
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
                      direction={'row'}
                      onClick={onLogout}
                      spacing={2}
                      sx={{
                        p: 2,
                        alignItems: 'center',
                        justifyContent: 'start',
                        color: '#ffffff',
                      }}
                    >
                      <LogoutOutlinedIcon />
                      <Typography
                        variant={'h6'}
                        color={'#ffffff'}
                        sx={{ fontSize: isLargeOrLarger ? 16 : 14, lineHeight: 0 }}
                      >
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
