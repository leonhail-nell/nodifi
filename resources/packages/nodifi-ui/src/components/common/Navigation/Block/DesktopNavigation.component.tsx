import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import { Box, Stack, styled, Typography, useMediaQuery } from '@mui/material';
import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { EasingValue } from '../../../../constants';
import { useRouteMatch } from '../../../../hooks/useRouteMatch';
import { NavigationProps } from '../../../../types/navigation';
import { Motion } from '../../Motion';

interface StyledSidebarNavigationProps {
  pattern?: string;
  width: number;
}

interface StyledSidebarNavigationItemProps {
  currentPage?: string;
  route?: string;
}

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
  color: theme.palette.text.primary,
  alignItems: 'center',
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

  const LARGE_WIDTH = 256;
  const LARGE_PADDING = 4;
  const LARGE_FONT_SIZE = 16;
  const SMALL_WIDTH = 230;
  const SMALL_PADDING = 2;
  const SMALL_FONT_SIZE = 14;
  const SIDEBAR_WIDTH = 0;

  const navigationWidth = useMemo(() => (isLargeOrLarger ? LARGE_WIDTH : SMALL_WIDTH), [isLargeOrLarger]);
  const navigationSlideAnimation = useMemo(() => (open || isOpen ? LARGE_WIDTH : 0), [open, isOpen]);
  const navigationPadding = useMemo(() => (isLargeOrLarger ? LARGE_PADDING : SMALL_PADDING), [isLargeOrLarger]);
  const sidebarStretchAnimationValue = useMemo(() => (isLargeOrLarger ? LARGE_WIDTH : SMALL_WIDTH), [isLargeOrLarger]);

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
          <StyledSidebarNavigation pattern={pattern} width={navigationWidth} spacing={4} py={navigationPadding}>
            <Box
              component="img"
              src={logos.large.light}
              alt={'sidebar-logo'}
              maxWidth={isLargeOrLarger ? 198 : 155}
              alignSelf={'center'}
              px={navigationPadding}
            />

            <Stack spacing={0} flexGrow={1} sx={{ overflowY: 'auto' }}>
              {items?.map((item) => (
                <Link key={item.label} to={item.route} onClick={() => !isLargeOrLarger && setIsOpen(false)}>
                  <StyledSidebarNavigationItem
                    direction={'row'}
                    spacing={2}
                    py={2}
                    px={navigationPadding}
                    currentPage={currentPage}
                    route={item.route}
                  >
                    <item.icon />
                    <Typography variant={'h6'} sx={{ fontSize: SMALL_FONT_SIZE, lineHeight: 0 }}>
                      {item.label}
                    </Typography>
                  </StyledSidebarNavigationItem>
                </Link>
              ))}

              {onLogout && (
                <Link to={''} onClick={onLogout} style={{ marginTop: 'auto' }}>
                  <Stack
                    component={'div'}
                    direction={'row'}
                    onClick={onLogout}
                    spacing={2}
                    sx={{
                      p: 2,
                      px: navigationPadding,
                      alignItems: 'center',
                      justifyContent: 'start',
                      color: 'text.disabled',
                    }}
                  >
                    <LogoutOutlinedIcon />
                    <Typography
                      variant={'h6'}
                      color={'text.primary'}
                      sx={{ fontSize: isLargeOrLarger ? LARGE_FONT_SIZE : SMALL_FONT_SIZE, lineHeight: 0 }}
                    >
                      Sign Out
                    </Typography>
                  </Stack>
                </Link>
              )}
            </Stack>

            {footer && <Stack sx={{ px: navigationPadding }}>{footer}</Stack>}
          </StyledSidebarNavigation>
        </Motion>
      </Stack>
    </Motion>
  );
};
