import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import { Box, Stack, styled, Typography, useMediaQuery, useTheme } from '@mui/material';
import { NavigationProps, StyledSidebarNavigationItemProps, StyledSidebarNavigationProps } from '@nodifi/types';
import { getThemeLogo } from '@nodifi/utils';
import { useLayoutEffect, useMemo } from 'react';
import { Link } from 'react-router-dom';
import { EasingValue } from '../../../../constants';
import { useRouteMatch } from '../../../../hooks';
import { useLayoutProvider } from '../../../../providers';
import { Motion } from '../../Motion';

const StyledSidebarNavigation = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'pattern' && prop !== 'width',
})<StyledSidebarNavigationProps>(({ theme, pattern, width }) => ({
  marginLeft: '-256px',
  height: '100%',
  background: `url(${pattern})`,
  backgroundColor: theme.palette.background.paper,
  borderRight: `1px solid ${theme.palette.grey[300]}`,
  position: 'relative',
  width: width,
  transition: 'width 0.1s ease-in-out',
}));

const StyledSidebarNavigationItem = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'currentPage' && prop !== 'route',
})<StyledSidebarNavigationItemProps>(({ theme, currentPage, route }) => ({
  backgroundColor: currentPage && currentPage === route ? theme.palette.grey[300] : 'transparent',
  borderRadius: '4px',
  color: theme.palette.text.primary,
  alignItems: 'center',
  height: '44px',
  justifyContent: 'start',
  transition: 'all 0.1s ease-in-out',
  '&:hover': {
    backgroundColor: theme.palette.grey[300],
    color: theme.palette.text.secondary,
  },
}));

export const Navigation = ({ logos, pattern, items, footer, onLogout }: NavigationProps) => {
  const {
    navigationControl: { isNavigationOpen, handleOpenNavigation },
  } = useLayoutProvider();
  const { routeMatch: currentPage } = useRouteMatch(items.map((item) => item.route));

  const theme = useTheme();
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));

  const LARGE_WIDTH = 256;
  const LARGE_PADDING = 2;
  const LARGE_FONT_SIZE = 14;
  const SMALL_WIDTH = 230;
  const SMALL_PADDING = 2;
  const SMALL_FONT_SIZE = 12;
  const SIDEBAR_WIDTH = 0;

  const defaultFontSize = useMemo(() => (isLargeOrLarger ? LARGE_FONT_SIZE : SMALL_FONT_SIZE), [isLargeOrLarger]);
  const navigationWidth = useMemo(() => (isLargeOrLarger ? LARGE_WIDTH : SMALL_WIDTH), [isLargeOrLarger]);
  const navigationSlideAnimation = useMemo(() => (isNavigationOpen ? LARGE_WIDTH : 0), [isNavigationOpen]);
  const navigationPadding = useMemo(() => (isLargeOrLarger ? LARGE_PADDING : SMALL_PADDING), [isLargeOrLarger]);
  const sidebarStretchAnimationValue = useMemo(() => (isLargeOrLarger ? LARGE_WIDTH : SMALL_WIDTH), [isLargeOrLarger]);
  const defaultLogo = `${import.meta.env.VITE_S3_URL}/img/nodifi-logo.svg`;
  const largeLogo = useMemo(
    () => getThemeLogo({ logos, size: 'large', preference: 'dark' }) ?? defaultLogo,
    [logos, defaultLogo]
  );

  useLayoutEffect(() => {
    if (isLargeOrLarger) {
      handleOpenNavigation(true);
    }
  }, [isLargeOrLarger, handleOpenNavigation]);

  return (
    <>
      {!isLargeOrLarger && (
        <Motion type={'fade'} value={1} animate={isNavigationOpen} initial={{ opacity: 0 }}>
          <Stack
            component={'div'}
            sx={{
              position: 'fixed',
              width: '100%',
              height: '100%',
              backgroundColor: 'rgba(0, 0, 0, 0.5)',
              pointerEvents: isNavigationOpen ? 'click' : 'none',
              zIndex: 1,
            }}
            onClick={() => handleOpenNavigation(false)}
          />
        </Motion>
      )}

      <Motion
        key={'sidebar-stretch'}
        type={'stretch'}
        value={sidebarStretchAnimationValue}
        ease={EasingValue.Default}
        animate={isNavigationOpen}
        initial={{ width: SIDEBAR_WIDTH }}
        style={{ position: isLargeOrLarger ? 'relative' : 'fixed', zIndex: 2 }}
      >
        <Stack
          direction={'row'}
          sx={{
            height: '100vh',
            position: 'fixed',
            width: SIDEBAR_WIDTH,
            background: '#fff',
            transition: 'width 0.1s ease-in-out',
          }}
        >
          <Motion
            key={'navigation-slide'}
            type={'slide'}
            value={navigationSlideAnimation}
            direction={'right'}
            ease={EasingValue.Default}
            animate={isNavigationOpen}
            initial={{ x: `0px` }}
          >
            <StyledSidebarNavigation pattern={pattern} width={navigationWidth} px={navigationPadding}>
              <Stack p={1.5} maxHeight={'64px'} height={'64px'} justifyContent={'flex-start'} width={'100%'}>
                <Box
                  component="img"
                  src={largeLogo}
                  alt={'sidebar-logo'}
                  height={'auto'}
                  maxHeight={'100%'}
                  maxWidth={'80%'}
                  alignSelf={'flex-start'}
                />
              </Stack>

              <Stack spacing={0} flexGrow={1} sx={{ overflowY: 'auto' }}>
                {items?.map((item) => {
                  const content = (
                    <StyledSidebarNavigationItem
                      direction={'row'}
                      spacing={1.5}
                      p={1.5}
                      my={0.25}
                      currentPage={currentPage}
                      route={item.route}
                    >
                      <item.icon sx={{ height: '20px', color: theme.palette.grey[600] }} />
                      <Typography variant={'h6'} sx={{ fontSize: defaultFontSize, lineHeight: 0 }}>
                        {item.label}
                      </Typography>
                    </StyledSidebarNavigationItem>
                  );

                  if (item.externalHref) {
                    return (
                      <Box
                        key={item.label}
                        component={'a'}
                        href={item.externalHref}
                        target="_blank"
                        rel="noopener noreferrer"
                        onClick={() => !isLargeOrLarger && handleOpenNavigation(false)}
                        sx={{ textDecoration: 'none' }}
                      >
                        {content}
                      </Box>
                    );
                  }

                  return (
                    <Link
                      key={item.label}
                      to={item.route}
                      onClick={() => !isLargeOrLarger && handleOpenNavigation(false)}
                      style={{ textDecoration: 'none' }}
                    >
                      {content}
                    </Link>
                  );
                })}

                {onLogout && (
                  <StyledSidebarNavigationItem
                    direction={'row'}
                    spacing={1.5}
                    p={1.5}
                    my={0.25}
                    onClick={onLogout}
                    style={{ marginTop: 'auto', cursor: 'pointer' }}
                  >
                    <LogoutOutlinedIcon sx={{ height: '20px', color: theme.palette.grey[600] }} />
                    <Typography variant={'h6'} sx={{ fontSize: defaultFontSize, lineHeight: 0 }}>
                      Sign Out
                    </Typography>
                  </StyledSidebarNavigationItem>
                )}
              </Stack>

              {footer && (
                <Stack p={1.5} pb={2.5} alignItems={'center'} justifyContent={'flex-start'} width={'100%'}>
                  {footer}
                </Stack>
              )}
            </StyledSidebarNavigation>
          </Motion>
        </Stack>
      </Motion>
    </>
  );
};
