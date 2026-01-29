import FilterListOffIcon from '@mui/icons-material/FilterListOff';
import { IconButton, Stack, Tooltip, Typography, useMediaQuery } from '@mui/material';
import { useLayoutEffect } from 'react';
import { useBlocker } from 'react-router';
import { EasingValue } from '../../../constants';
import { Motion } from '../Motion';

interface FilterSidebarProps {
  isOpen: boolean;
  onOpenChange: (open: boolean) => void;
  title: string;
  onClearFilters: () => void;
  children: React.ReactNode;
}

const FILTER_SIDEBAR_WIDTH = 380;

export const FilterSidebar = ({ isOpen, onOpenChange, title, onClearFilters, children }: FilterSidebarProps) => {
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));

  useBlocker(({ currentLocation, nextLocation }) => {
    if (!isLargeOrLarger && currentLocation.pathname !== nextLocation.pathname) {
      onOpenChange(false);
    }

    return false;
  });

  useLayoutEffect(() => {
    if (isLargeOrLarger) {
      onOpenChange(true);
    }
  }, [isLargeOrLarger, onOpenChange]);

  return (
    <>
      {!isLargeOrLarger && (
        <Motion
          type={'fade'}
          value={1}
          animate={isOpen}
          initial={{ opacity: 0 }}
          style={{ position: 'fixed', zIndex: 4 }}
        >
          <Stack
            component={'div'}
            sx={{
              position: 'fixed',
              width: '100%',
              height: '100%',
              backgroundColor: 'rgba(0,0,0,0.5)',
              pointerEvents: isOpen ? 'auto' : 'none',
              zIndex: 1,
            }}
            onClick={() => onOpenChange(false)}
          />
        </Motion>
      )}

      <Motion
        key={'filter-sidebar-stretch'}
        type={'stretch'}
        value={FILTER_SIDEBAR_WIDTH}
        ease={EasingValue.Default}
        animate={isOpen}
        initial={{ width: 0 }}
        style={{
          position: isLargeOrLarger ? 'relative' : 'fixed',
          zIndex: 5,
          minWidth: isOpen ? FILTER_SIDEBAR_WIDTH : 0,
        }}
      >
        <Stack
          direction={'row'}
          sx={{
            height: '100%',
            position: 'fixed',
            right: 0,
            width: 0,
            background: '#fff',
            transition: 'width 0.1s ease-in-out',
          }}
        >
          <Motion
            key={'filter-sidebar-slide'}
            type={'slide'}
            value={isOpen ? FILTER_SIDEBAR_WIDTH : 0}
            direction={'left'}
            ease={EasingValue.Default}
            animate={isOpen}
            initial={{ x: '0px' }}
          >
            <Stack
              direction={'column'}
              sx={(theme) => ({
                marginLeft: isLargeOrLarger ? 0 : 'auto',
                position: 'relative',
                height: '100%',
                width: '100%',
                minWidth: FILTER_SIDEBAR_WIDTH,
                backgroundColor: theme.palette.background.paper,
                borderLeft: '1px solid',
                borderColor: theme.palette.grey[300],
              })}
            >
              <Stack
                direction={'row'}
                alignItems={'center'}
                justifyContent={'space-between'}
                paddingTop={2}
                paddingX={2}
              >
                <Typography variant={'h2'}>{title}</Typography>

                <Tooltip title="Clear Filters" placement="top">
                  <IconButton onClick={onClearFilters}>
                    <FilterListOffIcon />
                  </IconButton>
                </Tooltip>
              </Stack>

              <Stack p={2} spacing={1} flexGrow={1} overflow={'auto'}>
                {children}
              </Stack>
            </Stack>
          </Motion>
        </Stack>
      </Motion>
    </>
  );
};
