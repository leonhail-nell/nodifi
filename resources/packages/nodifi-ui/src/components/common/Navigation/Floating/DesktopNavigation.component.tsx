import ChevronRightIcon from '@mui/icons-material/ChevronRight';
import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import { Box, IconButton, Stack, styled, Typography, useMediaQuery, useTheme } from '@mui/material';
import {
  NavigationProps,
  StyledSidebarNavigationIconButtonProps,
  StyledSidebarNavigationItemProps,
  StyledSidebarNavigationProps,
} from '@nodifi/types';
import { getThemeLogo } from '@nodifi/utils';
import { useMemo, useState } from 'react';
import { Link } from 'react-router';
import { EasingValue } from '../../../../constants';
import { useRouteMatch } from '../../../../hooks/useRouteMatch';
import { Motion } from '../../Motion';

const StyledIconButton = styled(IconButton, {
  shouldForwardProp: (prop) => prop !== 'isLargeOrLarger',
})<StyledSidebarNavigationIconButtonProps>(({ theme, isLargeOrLarger }) => ({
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

const StyledFloatingNavigation = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'pattern' && prop !== 'width' && prop !== 'gradient',
})<StyledSidebarNavigationProps>(({ theme, pattern, width, gradient }) => ({
  background: `url(${pattern})`,
  ...(!gradient && {
    backgroundColor: theme.palette.sidebar.main,
  }),
  position: 'relative',
  width: width,
  transition: 'width 0.1s ease-in-out',
  boxShadow: theme.shadows[10],
  height: '100%',
  '&::before': {
    content: '""',
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    bottom: 0,
    ...(gradient && {
      background: `linear-gradient(to bottom, ${gradient.to}, ${gradient.from})`,
    }),
    borderRadius: 'inherit',
    zIndex: -1,
  },
}));

const StyledFloatingNavigationItem = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'currentPage' && prop !== 'route',
})<StyledSidebarNavigationItemProps>(({ theme, currentPage, route }) => ({
  backgroundColor: currentPage && currentPage === route ? theme.palette.sidebar.contrast : 'transparent',
  color: currentPage && currentPage === route ? theme.palette.sidebar.main : theme.palette.sidebar.contrastText,
  alignItems: 'center',
  justifyContent: 'start',
  transition: 'all 0.1s ease-in-out',
  '&:hover': {
    backgroundColor: theme.palette.sidebar.contrast,
    color: theme.palette.sidebar.main,
  },
}));

export const DesktopNavigation = ({ logos, pattern, items, onLogout, gradient }: NavigationProps) => {
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));
  const [isOpen, setIsOpen] = useState(isLargeOrLarger ? true : false);
  const { routeMatch: currentPage } = useRouteMatch(items.map((item) => item.route));
  const theme = useTheme();

  const LARGE_WIDTH = 340;
  const LARGE_SIDEBAR_WIDTH = 78;
  const LARGE_PADDING_X = 5;
  const LARGE_PADDING_Y = 8;
  const LARGE_FONT_SIZE = 16;
  const SMALL_WIDTH = 230;
  const SMALL_SIDEBAR_WIDTH = 43;
  const SMALL_PADDING_X = 2;
  const SMALL_PADDING_Y = 4.5;
  const SMALL_FONT_SIZE = 14;
  const OFFSET = 340 + 45;

  const navigationWidth = useMemo(() => (isLargeOrLarger ? LARGE_WIDTH : SMALL_WIDTH), [isLargeOrLarger]);
  const navigationSlideAnimation = useMemo(() => (isOpen ? OFFSET : 0), [isOpen, OFFSET]);
  const navigationPaddingX = useMemo(() => (isLargeOrLarger ? LARGE_PADDING_X : SMALL_PADDING_X), [isLargeOrLarger]);
  const navigationPaddingY = useMemo(() => (isLargeOrLarger ? LARGE_PADDING_Y : SMALL_PADDING_Y), [isLargeOrLarger]);
  const sidebarWidth = useMemo(() => (isLargeOrLarger ? LARGE_SIDEBAR_WIDTH : SMALL_SIDEBAR_WIDTH), [isLargeOrLarger]);
  const navigationBuffer = useMemo(() => (isLargeOrLarger ? '-440px' : '-425px'), [isLargeOrLarger]);
  const sidebarStretchAnimationValue = useMemo(() => (isLargeOrLarger ? 380 : 43), [isLargeOrLarger]);
  const sidebarAppIcon = useMemo(() => (isLargeOrLarger ? 46 : 32), [isLargeOrLarger]);
  const defaultLogo = `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`;
  const smallLogo = useMemo(
    () => getThemeLogo({ logos, size: 'small', preference: theme.palette.sidebar.logoPreference }) ?? defaultLogo,
    [logos, theme.palette.sidebar.logoPreference, defaultLogo]
  );
  const largeLogo = useMemo(
    () => getThemeLogo({ logos, size: 'large', preference: theme.palette.sidebar.logoPreference }) ?? defaultLogo,
    [logos, theme.palette.sidebar.logoPreference, defaultLogo]
  );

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
              backgroundColor: theme.palette.tertiary.main,
              alignItems: 'center',
              justifyContent: 'start',
            })}
            spacing={isLargeOrLarger ? 4 : 2}
          >
            <Stack width={'100%'} height={sidebarAppIcon} justifyContent={'center'}>
              {smallLogo ? (
                <Box
                  borderRadius={2}
                  component="img"
                  src={smallLogo}
                  alt={'sidebar-logo'}
                  height={'auto'}
                  width={'100%'}
                  sx={{
                    opacity: isOpen ? 0 : 1,
                    transition: 'all 0.1s ease-in-out',
                  }}
                />
              ) : (
                <Box
                  sx={{
                    width: sidebarAppIcon,
                    height: sidebarAppIcon,
                  }}
                />
              )}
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
              <StyledFloatingNavigation
                px={navigationPaddingX}
                py={navigationPaddingY}
                gradient={gradient}
                spacing={isLargeOrLarger ? 8 : 4}
                borderRadius={2}
                width={navigationWidth}
                pattern={pattern}
              >
                <Stack height={isLargeOrLarger ? '64px' : '42px'} alignItems={'center'} justifyContent={'center'}>
                  {largeLogo && (
                    <Box
                      component="img"
                      src={largeLogo}
                      alt={'sidebar-logo'}
                      height={'auto'}
                      maxHeight={'100%'}
                      maxWidth={'80%'}
                      alignSelf={'flex-start'}
                      ml={2}
                    />
                  )}
                </Stack>

                <Stack spacing={1.5} flexGrow={1} sx={{ overflowY: 'auto' }}>
                  {items?.map((item) => {
                    const content = (
                      <StyledFloatingNavigationItem
                        direction={'row'}
                        spacing={2}
                        p={2}
                        borderRadius={1}
                        currentPage={currentPage}
                        route={item.route}
                      >
                        <item.icon />
                        <Typography
                          variant={'h6'}
                          sx={{ fontSize: isLargeOrLarger ? LARGE_FONT_SIZE : SMALL_FONT_SIZE }}
                        >
                          {item.label}
                        </Typography>
                      </StyledFloatingNavigationItem>
                    );

                    if (item.externalHref) {
                      return (
                        <Box
                          key={item.label}
                          component={'a'}
                          href={item.externalHref}
                          target="_blank"
                          rel="noopener noreferrer"
                          onClick={() => !isLargeOrLarger && setIsOpen(false)}
                          sx={{ textDecoration: 'none' }}
                        >
                          {content}
                        </Box>
                      );
                    }

                    return (
                      <Link key={item.label} to={item.route} onClick={() => !isLargeOrLarger && setIsOpen(false)}>
                        {content}
                      </Link>
                    );
                  })}

                  {onLogout && (
                    <Stack
                      component={'div'}
                      direction={'row'}
                      onClick={onLogout}
                      borderRadius={2}
                      spacing={2}
                      sx={{
                        p: 2,
                        marginTop: 'auto',
                        alignItems: 'center',
                        justifyContent: 'start',
                        cursor: 'pointer',
                        color: theme.palette.sidebar.contrastText,
                        '&:hover': {
                          backgroundColor: theme.palette.sidebar.contrast,
                          color: theme.palette.sidebar.main,
                        },
                      }}
                    >
                      <LogoutOutlinedIcon />
                      <Typography
                        variant={'h6'}
                        color={'#ffffff'}
                        sx={{
                          fontSize: isLargeOrLarger ? LARGE_FONT_SIZE : SMALL_FONT_SIZE,
                          lineHeight: 0,
                          color: 'inherit',
                        }}
                      >
                        Sign Out
                      </Typography>
                    </Stack>
                  )}
                </Stack>
              </StyledFloatingNavigation>
            </Stack>
          </Motion>
        </Stack>
      </Motion>
    </>
  );
};
