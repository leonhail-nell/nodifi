import ChevronLeft from '@mui/icons-material/ChevronLeft';
import Close from '@mui/icons-material/Close';
import LogoutOutlinedIcon from '@mui/icons-material/LogoutOutlined';
import Menu from '@mui/icons-material/Menu';
import { Box, Button, IconButton, Stack, styled, Typography } from '@mui/material';
import { NavigationProps } from '@nodifi/types';
import { useState } from 'react';
import { Link } from 'react-router';
import { EasingValue } from '../../../../constants';
import { useRouteMatch } from '../../../../hooks/useRouteMatch';
import { useNavigation } from '../../../../providers';
import { Motion } from '../../Motion';

interface StyledMobileNavigationProps {
  pattern?: string;
  gradient?: {
    to: string;
    from: string;
  };
}

interface IStyledMobileNavigationItem {
  currentPage?: string;
  route?: string;
}

const StyledMobileNavigation = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'pattern' && prop !== 'gradient',
})<StyledMobileNavigationProps>(({ theme, pattern, gradient }) => ({
  background: `url(${pattern})`,
  backgroundColor: theme.palette.sidebar.main,
  position: 'relative',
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

const StyledMobileNavigationItem = styled(Stack, {
  shouldForwardProp: (prop) => prop !== 'currentPage' && prop !== 'route',
})<IStyledMobileNavigationItem>(({ theme, currentPage, route }) => ({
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

export const MobileNavigation = ({ logos, pattern, items, onLogout, gradient }: NavigationProps) => {
  const [isOpen, setIsOpen] = useState(false);
  const { routeMatch: currentPage } = useRouteMatch(items.map((item) => item.route));
  const { showMenuIcon, onBackNavigation, backNavigationLabel } = useNavigation();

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
        {showMenuIcon ? (
          <IconButton onClick={() => setIsOpen((prev) => !prev)}>
            <Menu fontSize={'medium'} color={'primary'} />
          </IconButton>
        ) : (
          <Button variant={'text'} startIcon={<ChevronLeft />} onClick={onBackNavigation}>
            {backNavigationLabel}
          </Button>
        )}

        <Stack height={'32px'}>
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
      </Stack>

      <Motion
        key={'sidebar-grow'}
        type={'grow'}
        value={'100dvh'}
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
        <StyledMobileNavigation height={'100dvh'} width={'100%'} pattern={pattern} gradient={gradient}>
          <Stack direction={'row'} alignItems={'center'} paddingY={4} paddingX={1.5}>
            <IconButton onClick={() => setIsOpen((prev) => !prev)}>
              <Close
                fontSize={'large'}
                sx={(theme) => ({
                  color: theme.palette.sidebar.contrast,
                })}
              />
            </IconButton>

            <Stack width={'100%'} alignItems={'center'} justifyContent={'center'} marginLeft={'-36px'} height={'64px'}>
              {logos.large.light && (
                <Box
                  component={'img'}
                  justifySelf={'center'}
                  src={logos.large.light}
                  alt={'sidebar-logo'}
                  height={'auto'}
                  maxHeight={'100%'}
                  maxWidth={'125px'}
                />
              )}
            </Stack>
          </Stack>

          <Stack sx={{ paddingX: 4, paddingBottom: 6, overflowY: 'auto' }} flexGrow={1}>
            <Stack spacing={2} flexGrow={1}>
              {items?.map((item) => {
                const content = (
                  <StyledMobileNavigationItem
                    direction={'row'}
                    spacing={2}
                    p={2}
                    borderRadius={2}
                    currentPage={currentPage}
                    route={item.route}
                  >
                    <item.icon />

                    <Typography variant={'h6'} sx={{ lineHeight: 0 }}>
                      {item.label}
                    </Typography>
                  </StyledMobileNavigationItem>
                );

                if (item.externalHref) {
                  return (
                    <Box
                      key={item.label}
                      component={'a'}
                      href={item.externalHref}
                      target="_blank"
                      rel="noopener noreferrer"
                      onClick={() => setIsOpen(false)}
                      sx={{ textDecoration: 'none' }}
                    >
                      {content}
                    </Box>
                  );
                }

                return (
                  <Link key={item.label} to={item.route} onClick={() => setIsOpen(false)}>
                    {content}
                  </Link>
                );
              })}

              {onLogout && (
                <StyledMobileNavigationItem
                  borderRadius={2}
                  spacing={2}
                  padding={2}
                  direction={'row'}
                  onClick={onLogout}
                  style={{ marginTop: 'auto', cursor: 'pointer' }}
                >
                  <LogoutOutlinedIcon />

                  <Typography variant={'h6'}>Sign Out</Typography>
                </StyledMobileNavigationItem>
              )}
            </Stack>
          </Stack>
        </StyledMobileNavigation>
      </Motion>
    </Stack>
  );
};
