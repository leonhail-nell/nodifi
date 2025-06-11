import ChevronRightIcon from '@mui/icons-material/ChevronRight';
import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import { Box, IconButton, Stack, styled, Typography, useMediaQuery } from '@mui/material';
import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { EasingValue } from '../../../../constants';
import { useRouteMatch } from '../../../../hooks/useRouteMatch';
import { NavigationProps } from '../../../../types/navigation';
import { Motion } from '../../Motion';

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

interface StyledFloatingNavigationProps {
  pattern?: string;
  width?: number;
}

const StyledFloatingNavigation = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'pattern' && prop !== 'width',
})<StyledFloatingNavigationProps>(({ pattern, width }) => ({
  background: `url(${pattern})`,
  position: 'relative',
  width: width,
  transition: 'width 0.1s ease-in-out',
  height: '100%',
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
}));

interface StyledFloatingNavigationItem {
  currentPage?: string;
  route?: string;
}

const StyledFloatingNavigationItem = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'currentPage' && prop !== 'route',
})<StyledFloatingNavigationItem>(({ theme, currentPage, route }) => ({
  backgroundColor: currentPage && currentPage === route ? theme.palette.primary.main : 'transparent',
  color: currentPage && currentPage === route ? theme.palette.primary.contrastText : '#ffffff',
  alignItems: 'center',
  justifyContent: 'start',
  transition: 'all 0.1s ease-in-out',
  '&:hover': {
    backgroundColor: theme.palette.primary.main,
    color: theme.palette.primary.contrastText,
  },
}));

export const DesktopNavigation = ({ logos, pattern, items, onLogout }: NavigationProps) => {
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));
  const [isOpen, setIsOpen] = useState(isLargeOrLarger ? true : false);
  const { routeMatch: currentPage } = useRouteMatch(items.map((item) => item.route));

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
              <StyledFloatingNavigation
                px={navigationPaddingX}
                py={navigationPaddingY}
                spacing={isLargeOrLarger ? 8 : 4}
                borderRadius={2}
                width={navigationWidth}
                pattern={pattern}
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
                          sx={{ fontSize: isLargeOrLarger ? LARGE_FONT_SIZE : SMALL_FONT_SIZE, lineHeight: 0 }}
                        >
                          {item.label}
                        </Typography>
                      </StyledFloatingNavigationItem>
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
                        sx={{ fontSize: isLargeOrLarger ? LARGE_FONT_SIZE : SMALL_FONT_SIZE, lineHeight: 0 }}
                      >
                        Sign Out
                      </Typography>
                    </Stack>
                  </Link>
                )}
              </StyledFloatingNavigation>
            </Stack>
          </Motion>
        </Stack>
      </Motion>
    </>
  );
};
