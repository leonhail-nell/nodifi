import FilterList from '@mui/icons-material/FilterList';
import { Button, Popover, Stack, Typography } from '@mui/material';
import { MouseEvent, ReactElement, ReactNode, useCallback, useMemo, useRef, useState } from 'react';
import { FiltersType } from '../../utils/buildPathWithFilterParameters';

type FiltersPopupProps<T extends FiltersType> = {
  filter: T;
  onClear?: () => void;
  children: ReactNode;
};

export const FiltersPopup = ({ children, filter, onClear }: FiltersPopupProps<FiltersType>): ReactElement => {
  const showFilterPopover = useRef(false);
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const handleShowFilterPopover = useCallback((event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
    showFilterPopover.current = true;
  }, []);

  const handleHideFilterPopover = useCallback(() => {
    setAnchorEl(null);
    showFilterPopover.current = false;
  }, []);

  const activeFiltersCount = useMemo(
    () => Object.values(filter).filter((property) => property.active).length,
    [filter]
  );

  return (
    <Stack id={'ActiveFilter'}>
      <Button variant={'text'} color={'inherit'} onClick={handleShowFilterPopover}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <FilterList fontSize={'small'} />
          <Typography variant={'small'}>{activeFiltersCount} Active Filters</Typography>
        </Stack>
      </Button>

      <Popover
        id={'hidden-popover'}
        anchorEl={anchorEl}
        open={showFilterPopover.current}
        onClose={handleHideFilterPopover}
        anchorOrigin={{
          vertical: 'bottom',
          horizontal: 'left',
        }}
        sx={{
          p: 4,
          '& > .MuiPaper-root': {
            borderRadius: '8px',
          },
        }}
      >
        <Stack sx={{ p: 4, width: 340 }}>
          {children}
          {onClear && (
            <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'} spacing={1}>
              <Button variant={'contained'} onClick={onClear}>
                Clear Filters
              </Button>
            </Stack>
          )}
        </Stack>
      </Popover>
    </Stack>
  );
};
