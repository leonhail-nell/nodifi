import { Box, Button, Checkbox, Menu, MenuItem, Stack, Typography } from '@mui/material';
import { MouseEvent, useCallback, useState } from 'react';
import { palette } from '../../../themes/palette';
import { DataGroupFilterType } from '../../Tables/DataGroup.component';

export const LenderKnowledgeComparisonFilter = ({ ...rest }: DataGroupFilterType) => {
  const [checked, setChecked] = useState(false);
  const { showQuotedLenders, updatedCallback, hiddenItems, groupData = [] } = rest;

  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const toggleOptionsOpen = Boolean(anchorEl);

  const handleToggleOptions = useCallback((event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
  }, []);

  const handleCloseOptions = useCallback(() => {
    setAnchorEl(null);
  }, []);

  const handleClick = useCallback(() => {
    setChecked((prev) => !prev);
    if (showQuotedLenders) {
      showQuotedLenders(!checked);
    }
  }, [setChecked, showQuotedLenders, checked]);

  return (
    <Stack direction="column" sx={{ width: '100%' }}>
      <Button
        variant={'outlined'}
        startIcon={<Checkbox sx={{ padding: 0, paddingRight: 1.5 }} checked={checked} />}
        sx={(theme) => ({
          justifyContent: 'flex-start',
          paddingY: 1.5,
          paddingX: 1.5,
          borderColor: checked ? theme.palette.primary.main : theme.palette.grey[300],
          color: palette.light.text.primary,
          '& .MuiButton-startIcon': { flexShrink: 0, marginX: 0 },
        })}
        onClick={handleClick}
      >
        <Stack justifyContent={'center'}>
          <Typography variant="label" lineHeight={1.2} textAlign={'left'} textTransform={'capitalize'}>
            Show quoted lenders only
          </Typography>
        </Stack>
      </Button>
      <Stack direction="row" alignItems="center" justifyContent="space-between" sx={{ height: '47px', pt: 2 }}>
        <Box>
          <Typography variant="body1">{groupData?.length} Lenders</Typography>
        </Box>
        <Box>
          {hiddenItems && hiddenItems.length > 0 && (
            <Button
              id="toggle-hidden"
              aria-controls={toggleOptionsOpen ? 'resources-hidden-menu' : undefined}
              aria-haspopup="true"
              aria-expanded={toggleOptionsOpen ? 'true' : undefined}
              onClick={handleToggleOptions}
              color="error"
              variant="contained"
              size="small"
            >
              {hiddenItems.length} Hidden
            </Button>
          )}
          <Menu
            id="resources-hidden-menu"
            anchorEl={anchorEl}
            open={toggleOptionsOpen}
            onClose={handleCloseOptions}
            slotProps={{
              list: {
                'aria-labelledby': 'toggle-hidden',
              },
            }}
          >
            {hiddenItems?.map((item) => (
              <MenuItem key={item.name} onClick={() => updatedCallback(item)}>
                {item.name}
              </MenuItem>
            ))}
          </Menu>
        </Box>
      </Stack>
    </Stack>
  );
};
