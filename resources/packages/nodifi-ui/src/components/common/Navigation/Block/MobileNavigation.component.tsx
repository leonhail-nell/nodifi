import Close from '@mui/icons-material/Close';
import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import Menu from '@mui/icons-material/Menu';
import { Box, IconButton, Stack, styled, Typography } from '@mui/material';
import { NavigationProps } from '@nodifi/types';
import { useState } from 'react';
import { Link } from 'react-router-dom';
import { EasingValue } from '../../../../constants';
import { useRouteMatch } from '../../../../hooks/useRouteMatch';
import { Motion } from '../../Motion';

interface StyledMobileNavigationProps {
  pattern?: string;
}

interface IStyledMobileNavigationItem {
  currentPage?: string;
  route?: string;
}

const StyledMobileNavigation = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'pattern',
})<StyledMobileNavigationProps>(({ theme, pattern }) => ({
  background: `url(${pattern})`,
  position: 'relative',
  '&::before': {
    content: '""',
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    bottom: 0,
    borderColor: theme.palette.grey[300],
    background: '#ffffff',
    borderRadius: 'inherit',
    zIndex: -1,
  },
}));

const StyledMobileNavigationItem = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'currentPage' && prop !== 'route',
})<IStyledMobileNavigationItem>(({ theme, currentPage, route }) => ({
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

export const MobileNavigation = ({ logos, pattern, items, onLogout, footer }: NavigationProps) => {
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
        {(logos.large.dark || logos.crmLogo) && (
          <Box
            component="img"
            src={logos.large.dark ?? logos.crmLogo}
            alt={'sidebar-logo'}
            height={'auto'}
            maxHeight={'100%'}
          />
        )}
      </Stack>

      <Motion
        key={'mobile-navigation-grow'}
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
        <StyledMobileNavigation height={'100vh'} width={'100%'} pattern={pattern}>
          <Stack direction={'row'} alignItems={'center'} paddingY={4} paddingX={1.5}>
            <IconButton onClick={() => setIsOpen((prev) => !prev)}>
              <Close fontSize={'medium'} sx={{ color: 'text.disabled' }} />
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
            <Stack spacing={0} flexGrow={1}>
              {items?.map((item) => (
                <Link key={item.label} to={item.route} onClick={() => setIsOpen(false)}>
                  <StyledMobileNavigationItem
                    direction={'row'}
                    spacing={2}
                    currentPage={currentPage}
                    route={item.route}
                    p={2}
                  >
                    <item.icon />

                    <Typography variant={'h6'} sx={{ lineHeight: 0 }}>
                      {item.label}
                    </Typography>
                  </StyledMobileNavigationItem>
                </Link>
              ))}

              {onLogout && (
                <StyledMobileNavigationItem
                  spacing={2}
                  padding={2}
                  direction={'row'}
                  onClick={onLogout}
                  style={{ marginTop: 'auto', cursor: 'pointer' }}
                >
                  <LogoutOutlinedIcon />

                  <Typography variant={'h6'} color={'text.primary'}>
                    Sign Out
                  </Typography>
                </StyledMobileNavigationItem>
              )}
            </Stack>

            {footer && <Stack sx={{ px: 2 }}>{footer}</Stack>}
          </Stack>
        </StyledMobileNavigation>
      </Motion>
    </Stack>
  );
};
