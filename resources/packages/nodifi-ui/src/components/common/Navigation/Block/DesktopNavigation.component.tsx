import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import { Box, Stack, styled, Typography, useMediaQuery, useTheme } from '@mui/material';
import { NavigationProps, StyledSidebarNavigationItemProps, StyledSidebarNavigationProps } from '@nodifi/types';
import { getThemeLogo } from '@nodifi/utils';
import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { EasingValue } from '../../../../constants';
import { useRouteMatch } from '../../../../hooks/useRouteMatch';
import { Motion } from '../../Motion';

const StyledSidebarNavigation = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'pattern' && prop !== 'width',
})<StyledSidebarNavigationProps>(({ theme, pattern, width }) => ({
  marginLeft: '-256px',
  height: '100%',
  background: `url(${pattern})`,
  position: 'relative',
  width: width,
  transition: 'width 0.1s ease-in-out',
  '&::before': {
    content: '""',
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    bottom: 0,
    borderLeft: 0,
    borderTop: 0,
    borderBottom: 0,
    borderRight: 1,
    borderStyle: 'solid',
    borderColor: theme.palette.grey[300],
    borderRadius: 'inherit',
    zIndex: -1,
  },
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

export const DesktopNavigation = ({ logos, pattern, items, onLogout, open, footer }: NavigationProps) => {
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));
  const [isOpen, setIsOpen] = useState(isLargeOrLarger ? true : false);
  const { routeMatch: currentPage } = useRouteMatch(items.map((item) => item.route));
  const theme = useTheme();

  const LARGE_WIDTH = 256;
  const LARGE_PADDING = 2;
  const LARGE_FONT_SIZE = 14;

  const SMALL_WIDTH = 230;
  const SMALL_PADDING = 2;
  const SMALL_FONT_SIZE = 12;

  const SIDEBAR_WIDTH = 0;
  const defaultFontSize = useMemo(() => (isLargeOrLarger ? LARGE_FONT_SIZE : SMALL_FONT_SIZE), [isLargeOrLarger]);
  const navigationWidth = useMemo(() => (isLargeOrLarger ? LARGE_WIDTH : SMALL_WIDTH), [isLargeOrLarger]);
  const navigationSlideAnimation = useMemo(() => (open || isOpen ? LARGE_WIDTH : 0), [open, isOpen]);
  const navigationPadding = useMemo(() => (isLargeOrLarger ? LARGE_PADDING : SMALL_PADDING), [isLargeOrLarger]);
  const sidebarStretchAnimationValue = useMemo(() => (isLargeOrLarger ? LARGE_WIDTH : SMALL_WIDTH), [isLargeOrLarger]);
  const largeLogo = useMemo(
    () => getThemeLogo({ logos, size: 'large', preference: theme.palette.sidebar.logoPreference }),
    [logos, theme.palette.sidebar.logoPreference]
  );

  return (
    <Motion
      key={'sidebar-stretch'}
      type={'stretch'}
      value={sidebarStretchAnimationValue}
      ease={EasingValue.Spring}
      animate={open ?? isOpen}
      initial={{ width: SIDEBAR_WIDTH }}
    >
      <Stack
        direction={'row'}
        sx={{ height: '100vh', position: 'fixed', width: SIDEBAR_WIDTH, transition: 'width 0.1s ease-in-out' }}
      >
        <Motion
          key={'navigation-slide'}
          type={'slide'}
          value={navigationSlideAnimation}
          direction={'right'}
          ease={EasingValue.Spring}
          animate={open ?? isOpen}
          initial={{ x: `${SIDEBAR_WIDTH}px` }}
        >
          <StyledSidebarNavigation pattern={pattern} width={navigationWidth} px={navigationPadding}>
            <Stack
              p={1.5}
              maxHeight={'64px'}
              height={isLargeOrLarger ? '64px' : '42px'}
              justifyContent={'flex-start'}
              width={'100%'}
            >
              {largeLogo && (
                <Box
                  component="img"
                  src={largeLogo}
                  alt={'sidebar-logo'}
                  height={'auto'}
                  maxHeight={'100%'}
                  maxWidth={'80%'}
                  alignSelf={'flex-start'}
                />
              )}
            </Stack>

            <Stack spacing={0} flexGrow={1} sx={{ overflowY: 'auto' }}>
              {items?.map((item) => (
                <Link key={item.label} to={item.route} onClick={() => !isLargeOrLarger && setIsOpen(false)}>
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
                </Link>
              ))}

              {onLogout && (
                <Link to={''} onClick={onLogout} style={{ marginTop: 'auto' }}>
                  <StyledSidebarNavigationItem direction={'row'} spacing={1.5} p={1.5} my={0.25}>
                    <LogoutOutlinedIcon sx={{ height: '20px', color: theme.palette.grey[600] }} />
                    <Typography variant={'h6'} sx={{ fontSize: defaultFontSize, lineHeight: 0 }}>
                      Sign Out
                    </Typography>
                  </StyledSidebarNavigationItem>
                </Link>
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
  );
};
